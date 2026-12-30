<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (
            ! Schema::hasTable('savings_schemes')
            || ! Schema::hasTable('scheme_periods')
            || ! Schema::hasTable('scheme_installments')
        ) {
            return;
        }

        $now = now();

        $schemes = DB::table('savings_schemes')
            ->select(['id', 'status', 'current_period'])
            ->get();

        foreach ($schemes as $scheme) {
            $periods = DB::table('scheme_periods')
                ->where('savings_scheme_id', $scheme->id)
                ->orderBy('period_number')
                ->get();

            // Find periods prematurely marked 'completed' upon recipient assignment before collection/payout settled
            $prematurePeriod = null;

            foreach ($periods as $period) {
                if (
                    $period->status !== 'completed'
                    || (bool) $period->is_validated
                    || $period->payout_status === 'paid'
                    || $period->winning_seat_id === null
                ) {
                    continue;
                }

                // Do not revert a round if a subsequent round already has a declared recipient or collected installments
                $laterPeriodIds = $periods
                    ->filter(fn (object $p): bool => (int) $p->period_number > (int) $period->period_number)
                    ->pluck('id')
                    ->all();

                $hasLaterWinner = $periods->contains(
                    fn (object $p): bool => (int) $p->period_number > (int) $period->period_number
                        && $p->winning_seat_id !== null
                );

                if ($hasLaterWinner) {
                    continue;
                }

                if (! empty($laterPeriodIds)) {
                    $hasLaterCollection = DB::table('scheme_installments')
                        ->whereIn('scheme_period_id', $laterPeriodIds)
                        ->where(function ($query): void {
                            $query->whereIn('status', ['paid', 'partial'])
                                ->orWhere('paid_amount', '>', 0);
                        })
                        ->exists();

                    if ($hasLaterCollection) {
                        continue;
                    }
                }

                // Confirm this period still has unpaid required member installments
                $unpaidQuery = DB::table('scheme_installments')
                    ->where('scheme_period_id', $period->id)
                    ->whereNotIn('status', ['paid', 'auto_settled_winner']);

                if ($period->winner_user_id !== null) {
                    $unpaidQuery->where('user_id', '!=', $period->winner_user_id);
                }

                if (! $unpaidQuery->exists()) {
                    continue;
                }

                $prematurePeriod = $period;
                break;
            }

            if ($prematurePeriod === null) {
                continue;
            }

            // Revert prematurely completed round back to in_progress
            DB::table('scheme_periods')
                ->where('id', $prematurePeriod->id)
                ->update([
                    'status' => 'in_progress',
                    'updated_at' => $now,
                ]);

            // Revert prematurely started next round(s) back to upcoming
            DB::table('scheme_periods')
                ->where('savings_scheme_id', $scheme->id)
                ->where('period_number', '>', $prematurePeriod->period_number)
                ->where('status', 'in_progress')
                ->whereNull('winning_seat_id')
                ->update([
                    'status' => 'upcoming',
                    'updated_at' => $now,
                ]);

            // Restore scheme's current_period (and active status if scheme was prematurely marked completed)
            $schemeUpdates = [
                'current_period' => (int) $prematurePeriod->period_number,
                'updated_at' => $now,
            ];

            if ($scheme->status === 'completed') {
                $schemeUpdates['status'] = 'active';
            }

            DB::table('savings_schemes')
                ->where('id', $scheme->id)
                ->update($schemeUpdates);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Data repair migration is intentionally non-reversible.
    }
};
