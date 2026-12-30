<x-filament-widgets::widget>
    <div id="my-disbursed-rounds-section" class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- My Disbursed Rounds & Payouts --}}
        <x-filament::section>
            <x-slot name="heading">
                My Disbursed Rounds &amp; Payouts
            </x-slot>

            @if ($winnings->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300/80 p-6 text-center text-sm text-slate-500 dark:border-white/10 dark:text-slate-400">
                    You have not received a round disbursement in your ongoing schemes yet.
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($winnings as $period)
                        <div class="sp-glass-surface p-4 sm:p-5 transition hover:border-amber-500/35">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="sp-display-title text-lg text-slate-900 dark:text-white truncate">
                                        {{ $period->scheme?->title }}
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                        Period #{{ $period->period_number }}
                                        &middot; Seat #{{ $period->winningSeat?->seat_number ?? '-' }}
                                        &middot; {{ $period->formatted_due_date_bs }}
                                    </p>
                                </div>
                                <span @class([
                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium border shrink-0',
                                    'bg-emerald-500/12 text-emerald-700 dark:text-emerald-300 border-emerald-500/25' => $period->payout_status === 'paid',
                                    'bg-amber-500/12 text-amber-700 dark:text-amber-300 border-amber-500/25' => $period->payout_status === 'partial',
                                    'bg-slate-500/10 text-slate-600 dark:text-slate-300 border-slate-500/20' => ! in_array($period->payout_status, ['paid', 'partial'], true),
                                ])>
                                    {{ ucfirst($period->payout_status ?? 'pending') }}
                                </span>
                            </div>

                            <div class="mt-3.5 grid grid-cols-1 sm:grid-cols-3 gap-3 border-t border-slate-200/70 pt-3.5 text-xs dark:border-white/10">
                                <div class="min-w-0">
                                    <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Net Disbursement</span>
                                    <p class="mt-0.5 sp-amount-thin text-lg text-slate-900 dark:text-white">
                                        <span class="sp-currency">Rs.</span>{{ number_format((float) $period->net_payout_amount, 2) }}
                                    </p>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Received</span>
                                    <p class="mt-0.5 sp-amount-thin text-lg text-emerald-600 dark:text-emerald-400">
                                        <span class="sp-currency">Rs.</span>{{ number_format((float) $period->paid_amount, 2) }}
                                    </p>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Balance</span>
                                    <p class="mt-0.5 sp-amount-thin text-lg text-amber-600 dark:text-amber-400">
                                        <span class="sp-currency">Rs.</span>{{ number_format((float) $period->winner_balance_remaining, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-filament::section>

        {{-- My Period Reservations --}}
        <x-filament::section>
            <x-slot name="heading">
                My Period Reservations
            </x-slot>

            @if ($reservations->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300/80 p-6 text-center text-sm text-slate-500 dark:border-white/10 dark:text-slate-400">
                    No period reservation requests found for your ongoing schemes.
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($reservations as $reservation)
                        <div class="sp-glass-surface p-4 sm:p-5 transition hover:border-amber-500/35">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="sp-display-title text-lg text-slate-900 dark:text-white truncate">
                                        {{ $reservation->scheme?->title }}
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                        Requested Period #{{ $reservation->period?->period_number ?? '-' }}
                                        @if ($reservation->seat)
                                            &middot; Seat #{{ $reservation->seat->seat_number }}
                                        @endif
                                        @if ($reservation->period)
                                            &middot; {{ $reservation->period->formatted_due_date_bs }}
                                        @endif
                                    </p>
                                </div>
                                <span @class([
                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium border shrink-0',
                                    'bg-emerald-500/12 text-emerald-700 dark:text-emerald-300 border-emerald-500/25' => $reservation->status === 'approved',
                                    'bg-amber-500/12 text-amber-700 dark:text-amber-300 border-amber-500/25' => $reservation->status === 'pending',
                                    'bg-rose-500/12 text-rose-700 dark:text-rose-300 border-rose-500/25' => $reservation->status === 'rejected',
                                    'bg-slate-500/10 text-slate-600 dark:text-slate-400 border-slate-500/20' => $reservation->status === 'cancelled',
                                ])>
                                    {{ ucfirst($reservation->status ?? 'pending') }}
                                </span>
                            </div>

                            @if (filled($reservation->reason))
                                <p class="mt-2.5 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                                    {{ $reservation->reason }}
                                </p>
                            @endif

                            @if (filled($reservation->admin_notes))
                                <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                                    Note: {{ $reservation->admin_notes }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </x-filament::section>
    </div>
</x-filament-widgets::widget>
