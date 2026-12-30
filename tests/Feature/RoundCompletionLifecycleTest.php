<?php

namespace Tests\Feature;

use App\Filament\Resources\SavingsSchemes\Pages\ManageSavingsScheme;
use App\Models\SavingsScheme;
use App\Models\SchemeInstallment;
use App\Models\User;
use App\Services\SavingsSchemeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoundCompletionLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected SavingsSchemeService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(SavingsSchemeService::class);
    }

    /**
     * @return array{organizer: User, members: array<int, User>, scheme: SavingsScheme}
     */
    protected function makeThreeSeatScheme(): array
    {
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);

        $organizer = User::create([
            'name' => 'Organizer User',
            'username' => 'organizer_lc',
            'primary_contact_number' => '9805550001',
            'password' => 'secret123',
        ]);
        $organizer->assignRole($superAdminRole);

        $member2 = User::create([
            'name' => 'Member Two',
            'username' => 'member2_lc',
            'primary_contact_number' => '9805550002',
            'password' => 'secret123',
        ]);

        $member3 = User::create([
            'name' => 'Member Three',
            'username' => 'member3_lc',
            'primary_contact_number' => '9805550003',
            'password' => 'secret123',
        ]);

        $scheme = SavingsScheme::create([
            'title' => 'Round Lifecycle Scheme',
            'organizer_id' => $organizer->id,
            'total_seats' => 3,
            'total_periods' => 3,
            'installment_amount' => 5000,
            'interest_amount' => 500,
            'khaja_kharcha' => 2000,
            'frequency' => 'monthly',
            'start_date' => '2026-07-31',
            'start_date_bs' => '2083-04-15',
            'status' => 'active',
        ]);

        $this->service->initializeScheme($scheme);
        $this->service->assignSeat($scheme, 2, $member2);
        $this->service->assignSeat($scheme, 3, $member3);

        return [
            'organizer' => $organizer,
            'members' => [2 => $member2, 3 => $member3],
            'scheme' => $scheme->fresh(),
        ];
    }

    public function test_assigning_recipient_keeps_round_in_progress_and_next_round_upcoming_until_installments_settle(): void
    {
        ['organizer' => $organizer, 'members' => $members, 'scheme' => $scheme] = $this->makeThreeSeatScheme();

        // Complete Round #1 via full payout so Round #2 is active
        $period1 = $scheme->periods()->where('period_number', 1)->firstOrFail();
        $seat1 = $scheme->seats()->where('seat_number', 1)->firstOrFail();
        $this->service->declareWinner($scheme, $period1, $seat1, paidAmount: 10000.0);

        $scheme->refresh();
        $period2 = $scheme->periods()->where('period_number', 2)->firstOrFail();
        $period3 = $scheme->periods()->where('period_number', 3)->firstOrFail();
        $seat2 = $scheme->seats()->where('seat_number', 2)->firstOrFail();

        $this->assertEquals(2, $scheme->current_period);
        $this->assertEquals('in_progress', $period2->status);
        $this->assertEquals('upcoming', $period3->status);

        // Assign recipient for Round #2 without collecting member installments yet
        $this->service->declareWinner($scheme, $period2, $seat2);

        $scheme->refresh();
        $period2->refresh();
        $period3->refresh();

        // Round #2 MUST remain in_progress and Round #3 MUST remain upcoming!
        $this->assertEquals('in_progress', $period2->status);
        $this->assertEquals('pending', $period2->payout_status);
        $this->assertEquals(0.00, (float) $period2->paid_amount);
        $this->assertEquals($seat2->id, $period2->winning_seat_id);
        $this->assertEquals(2, $scheme->current_period);
        $this->assertEquals('upcoming', $period3->status);

        // Pay only Organizer's installment (Member Three still pending) -> Round #2 stays in_progress
        $this->service->settleUserPeriodInstallments($scheme, $period2, $organizer->id, 5000.0, 'Cash');
        $this->assertEquals('in_progress', $period2->fresh()->status);
        $this->assertEquals('upcoming', $period3->fresh()->status);
        $this->assertEquals(2, $scheme->fresh()->current_period);

        // Pay Member Three's final installment -> Round #2 completes, payout clears, Round #3 starts
        $this->service->settleUserPeriodInstallments($scheme, $period2, $members[3]->id, 5000.0, 'Cash');

        $scheme->refresh();
        $period2->refresh();
        $period3->refresh();

        $this->assertEquals('completed', $period2->status);
        $this->assertEquals('paid', $period2->payout_status);
        $this->assertEquals((float) $period2->net_payout_amount, (float) $period2->paid_amount);
        $this->assertEquals(3, $scheme->current_period);
        $this->assertEquals('in_progress', $period3->status);
    }

    public function test_settling_full_payout_manually_completes_declared_in_progress_round_and_advances(): void
    {
        ['scheme' => $scheme] = $this->makeThreeSeatScheme();

        $period1 = $scheme->periods()->where('period_number', 1)->firstOrFail();
        $period2 = $scheme->periods()->where('period_number', 2)->firstOrFail();
        $seat1 = $scheme->seats()->where('seat_number', 1)->firstOrFail();

        $this->service->declareWinner($scheme, $period1, $seat1);

        $this->assertEquals('in_progress', $period1->fresh()->status);
        $this->assertEquals('upcoming', $period2->fresh()->status);
        $this->assertEquals(1, $scheme->fresh()->current_period);

        // Partial payout keeps Round #1 in_progress
        $this->service->settleWinnerPayout($period1->fresh(), 4000.0, 'eSewa');
        $this->assertEquals('in_progress', $period1->fresh()->status);
        $this->assertEquals('partial', $period1->fresh()->payout_status);
        $this->assertEquals(1, $scheme->fresh()->current_period);

        // Remaining payout completes Round #1 and starts Round #2
        $this->service->settleWinnerPayout($period1->fresh(), 6000.0, 'eSewa');
        $this->assertEquals('completed', $period1->fresh()->status);
        $this->assertEquals('paid', $period1->fresh()->payout_status);
        $this->assertEquals(2, $scheme->fresh()->current_period);
        $this->assertEquals('in_progress', $period2->fresh()->status);
    }

    public function test_round_summary_modal_shows_choose_recipient_and_hides_it_once_assigned(): void
    {
        ['organizer' => $organizer, 'scheme' => $scheme] = $this->makeThreeSeatScheme();

        $period1 = $scheme->periods()->where('period_number', 1)->firstOrFail();
        $seat1 = $scheme->seats()->where('seat_number', 1)->firstOrFail();

        $this->actingAs($organizer);

        // Before recipient is assigned: shows "Choose Recipient", not "Choose Winner"
        Livewire::test(ManageSavingsScheme::class, ['record' => $scheme])
            ->call('openPeriodDetails', $period1->id)
            ->assertSee('Choose Recipient')
            ->assertDontSee('Choose Winner');

        // Assign recipient: Round #1 stays in_progress, hides Choose Recipient, allows Settle Recipient Disbursement
        $this->service->declareWinner($scheme, $period1, $seat1);

        Livewire::test(ManageSavingsScheme::class, ['record' => $scheme->fresh()])
            ->assertActionHidden('declare_winner')
            ->assertActionVisible('settle_winner_payout')
            ->call('openPeriodDetails', $period1->id)
            ->assertDontSee('Choose Recipient')
            ->assertSee('In Progress')
            ->assertSee('Net Payout');
    }

    public function test_repair_migration_reverts_prematurely_completed_round_and_preserves_validated_rounds(): void
    {
        ['scheme' => $scheme] = $this->makeThreeSeatScheme();

        $period1 = $scheme->periods()->where('period_number', 1)->firstOrFail();
        $period2 = $scheme->periods()->where('period_number', 2)->firstOrFail();
        $period3 = $scheme->periods()->where('period_number', 3)->firstOrFail();
        $seat1 = $scheme->seats()->where('seat_number', 1)->firstOrFail();
        $seat2 = $scheme->seats()->where('seat_number', 2)->firstOrFail();

        // Round #1: validated and completed, even with a partial catch-up balance remaining
        $this->service->declareWinner($scheme, $period1, $seat1, paidAmount: 10000.0);
        $period1->update([
            'is_validated' => true,
            'validated_at' => now(),
            'payout_status' => 'partial',
            'paid_amount' => 5000.0,
        ]);

        // Simulate legacy buggy state on Round #2 (completed with 0 collected / pending payout) & Round #3 (in_progress)
        $this->service->declareWinner($scheme, $period2, $seat2);
        $period2->update(['status' => 'completed']);
        $period3->update(['status' => 'in_progress']);
        $this->service->generatePeriodInstallments($scheme, $period3);
        $scheme->update(['current_period' => 3]);

        // Sanity check pending installments exist on Round #2
        $this->assertTrue(
            SchemeInstallment::query()
                ->where('scheme_period_id', $period2->id)
                ->whereNotIn('status', ['paid', 'auto_settled_winner'])
                ->exists()
        );

        // Execute the data repair migration
        $migration = require database_path('migrations/2026_12_30_071804_repair_prematurely_completed_scheme_periods.php');
        $migration->up();

        $scheme->refresh();
        $period1->refresh();
        $period2->refresh();
        $period3->refresh();

        // Validated Round #1 stays completed
        $this->assertEquals('completed', $period1->status);
        // Prematurely completed Round #2 reverts to in_progress
        $this->assertEquals('in_progress', $period2->status);
        // Unstarted Round #3 reverts to upcoming
        $this->assertEquals('upcoming', $period3->status);
        // Scheme current_period restored to 2
        $this->assertEquals(2, $scheme->current_period);
    }
}
