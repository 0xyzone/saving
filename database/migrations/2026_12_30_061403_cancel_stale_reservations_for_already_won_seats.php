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
            ! Schema::hasTable('scheme_period_reservations')
            || ! Schema::hasTable('scheme_seats')
            || ! Schema::hasTable('scheme_periods')
        ) {
            return;
        }

        $now = now();

        // 1. Cancel pending/approved reservations for seats that have already won in a different round
        $staleSeatReservations = DB::table('scheme_period_reservations as r')
            ->join('scheme_seats as s', 's.id', '=', 'r.scheme_seat_id')
            ->join('scheme_periods as p', 'p.id', '=', 'r.scheme_period_id')
            ->whereIn('r.status', ['pending', 'approved'])
            ->whereNotNull('s.won_at_period')
            ->whereColumn('p.period_number', '!=', 's.won_at_period')
            ->select(['r.id', 's.seat_number', 's.won_at_period'])
            ->get();

        foreach ($staleSeatReservations as $row) {
            DB::table('scheme_period_reservations')
                ->where('id', $row->id)
                ->update([
                    'status' => 'cancelled',
                    'admin_notes' => "Automatically cancelled because Seat #{$row->seat_number} was declared recipient in Round #{$row->won_at_period}.",
                    'reviewed_at' => $now,
                    'updated_at' => $now,
                ]);
        }

        // 2. Cancel unfulfilled pending/approved reservations on already-completed rounds awarded to another seat
        $stalePeriodReservations = DB::table('scheme_period_reservations as r')
            ->join('scheme_periods as p', 'p.id', '=', 'r.scheme_period_id')
            ->leftJoin('scheme_seats as ws', 'ws.id', '=', 'p.winning_seat_id')
            ->whereIn('r.status', ['pending', 'approved'])
            ->where('p.status', 'completed')
            ->whereNotNull('p.winning_seat_id')
            ->where(function ($query): void {
                $query->where('r.status', 'pending')
                    ->orWhere(function ($inner): void {
                        $inner->whereNotNull('r.scheme_seat_id')
                            ->whereColumn('r.scheme_seat_id', '!=', 'p.winning_seat_id');
                    })
                    ->orWhere(function ($inner): void {
                        $inner->whereNull('r.scheme_seat_id')
                            ->whereColumn('r.user_id', '!=', 'p.winner_user_id');
                    });
            })
            ->select(['r.id', 'p.period_number', 'ws.seat_number as winning_seat_number'])
            ->get();

        foreach ($stalePeriodReservations as $row) {
            $seatLabel = $row->winning_seat_number ? "Seat #{$row->winning_seat_number}" : 'another seat';

            DB::table('scheme_period_reservations')
                ->where('id', $row->id)
                ->update([
                    'status' => 'cancelled',
                    'admin_notes' => "Automatically cancelled because Round #{$row->period_number} was awarded to {$seatLabel}.",
                    'reviewed_at' => $now,
                    'updated_at' => $now,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Data cleanup migration is intentionally non-reversible.
    }
};
