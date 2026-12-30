<?php

namespace Tests\Feature;

use App\Console\Commands\DeployMaintenanceCommand;
use App\Events\DeployMaintenanceUpdated;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class DeployMaintenanceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->removeFlagFile();
    }

    protected function tearDown(): void
    {
        $this->removeFlagFile();

        parent::tearDown();
    }

    private function removeFlagFile(): void
    {
        $flagPath = DeployMaintenanceCommand::flagPath();

        if (file_exists($flagPath)) {
            @unlink($flagPath);
        }
    }

    public function test_default_status_endpoint_returns_off_state_with_no_store_headers(): void
    {
        $response = $this->getJson('/deploy-maintenance-status');

        $response->assertOk()
            ->assertJson([
                'phase' => 'off',
                'active' => false,
                'remaining_seconds' => 0,
                'remaining_ms' => 0,
            ]);

        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_countdown_on_and_off_commands_update_state_and_broadcast_events(): void
    {
        Event::fake([DeployMaintenanceUpdated::class]);

        $this->artisan('deploy:maintenance', [
            'state' => 'countdown',
            '--seconds' => 15,
            '--message' => 'Please save your work.',
        ])->assertSuccessful();

        $countdownStatus = DeployMaintenanceCommand::currentStatus();
        $this->assertSame('countdown', $countdownStatus['phase']);
        $this->assertFalse($countdownStatus['active']);
        $this->assertSame('Please save your work.', $countdownStatus['message']);
        $this->assertSame(15, $countdownStatus['countdown_seconds']);
        $this->assertGreaterThan(0, $countdownStatus['remaining_ms']);

        $this->getJson('/deploy-maintenance-status')
            ->assertOk()
            ->assertJsonPath('phase', 'countdown')
            ->assertJsonPath('active', false)
            ->assertJsonPath('message', 'Please save your work.');

        Event::assertDispatched(DeployMaintenanceUpdated::class, function (DeployMaintenanceUpdated $event): bool {
            return $event->phase === 'countdown'
                && $event->active === false
                && $event->countdownSeconds === 15
                && $event->broadcastAs() === 'DeployMaintenanceUpdated'
                && $event->broadcastOn()[0]->name === 'system.maintenance';
        });

        $this->artisan('deploy:maintenance', [
            'state' => 'on',
            '--message' => 'Updating Saving Portal...',
        ])->assertSuccessful();

        $this->getJson('/deploy-maintenance-status')
            ->assertOk()
            ->assertJsonPath('phase', 'maintenance')
            ->assertJsonPath('active', true)
            ->assertJsonPath('message', 'Updating Saving Portal...');

        Event::assertDispatched(DeployMaintenanceUpdated::class, function (DeployMaintenanceUpdated $event): bool {
            return $event->phase === 'maintenance'
                && $event->active === true
                && $event->message === 'Updating Saving Portal...';
        });

        $this->artisan('deploy:maintenance', ['state' => 'off'])
            ->assertSuccessful();

        $this->assertFileDoesNotExist(DeployMaintenanceCommand::flagPath());

        $this->getJson('/deploy-maintenance-status')
            ->assertOk()
            ->assertJsonPath('phase', 'off')
            ->assertJsonPath('active', false);

        Event::assertDispatched(DeployMaintenanceUpdated::class, function (DeployMaintenanceUpdated $event): bool {
            return $event->phase === 'off' && $event->active === false;
        });
    }

    public function test_invalid_state_returns_failure_exit_code(): void
    {
        $this->artisan('deploy:maintenance', ['state' => 'invalid'])
            ->assertFailed();
    }

    public function test_filament_panel_renders_maintenance_wall_and_echo_bootstrap(): void
    {
        $response = $this->get('/login');

        $response->assertOk()
            ->assertSee('saving-deploy-countdown-pill', false)
            ->assertSee('saving-deploy-maintenance-wall', false)
            ->assertSee('window.EchoFactory', false)
            ->assertSee('window.savingWsStatus', false)
            ->assertSee('[Saving WS]', false);
    }
}
