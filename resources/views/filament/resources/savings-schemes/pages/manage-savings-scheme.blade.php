<x-filament-panels::page>
    {{-- Header Metric Cards (Glassmorphism + Gigantic Thin Typography) --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="sp-glass-panel sp-glass-panel-hover p-5 overflow-hidden">
            <div class="text-[11px] font-semibold uppercase tracking-[0.09em] text-slate-500 dark:text-slate-400">Installment Per Seat</div>
            <div class="mt-2 sp-kpi-gigantic text-slate-900 dark:text-white">
                <span class="sp-currency">Rs.</span>{{ number_format((float) $record->installment_amount) }}
            </div>
            <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Base contribution each round</div>
        </div>

        <div class="sp-glass-panel sp-glass-panel-hover p-5 overflow-hidden">
            <div class="text-[11px] font-semibold uppercase tracking-[0.09em] text-amber-600 dark:text-amber-400">Past Winner Interest</div>
            <div class="mt-2 sp-kpi-gigantic text-amber-600 dark:text-amber-400">
                <span class="sp-currency">+Rs.</span>{{ number_format((float) $record->interest_amount) }}
            </div>
            <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Added to past winners' dues</div>
        </div>

        <div class="sp-glass-panel sp-glass-panel-hover p-5 overflow-hidden">
            <div class="text-[11px] font-semibold uppercase tracking-[0.09em] text-rose-600 dark:text-rose-400">Maslanda Deposit</div>
            <div class="mt-2 sp-kpi-gigantic text-rose-600 dark:text-rose-400">
                <span class="sp-currency">-Rs.</span>{{ number_format((float) $record->khaja_kharcha) }}
            </div>
            <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">Deducted from winner (Period 2+)</div>
        </div>

        <div class="sp-glass-panel sp-glass-panel-hover p-5 overflow-hidden">
            <div class="text-[11px] font-semibold uppercase tracking-[0.09em] text-emerald-600 dark:text-emerald-400">Current Progress</div>
            <div class="mt-2 sp-kpi-gigantic text-emerald-600 dark:text-emerald-400">
                <span class="sp-currency">Period</span>{{ $record->current_period }}<span class="sp-currency"> / {{ $record->total_periods }}</span>
            </div>
            <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ $record->formatted_start_date_bs }} start</div>
        </div>
    </div>

    {{-- Main Tabbed Content --}}
    <div x-data="{ activeTab: 'periods' }" class="space-y-4">
        {{-- Glass Segmented Tab Bar --}}
        <div class="sp-glass-surface p-1.5 inline-flex flex-wrap items-center gap-1 max-w-full">
            <button type="button" @click="activeTab = 'periods'"
                :class="activeTab === 'periods' ? 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/30 shadow-sm font-semibold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white border border-transparent'"
                class="px-3.5 py-2 text-xs sm:text-sm rounded-xl transition cursor-pointer">
                Periods &amp; Disbursements ({{ $record->periods->count() }})
            </button>
            <button type="button" @click="activeTab = 'seats'"
                :class="activeTab === 'seats' ? 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/30 shadow-sm font-semibold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white border border-transparent'"
                class="px-3.5 py-2 text-xs sm:text-sm rounded-xl transition cursor-pointer">
                Seats Roster ({{ $record->seats->count() }})
            </button>
            <button type="button" @click="activeTab = 'installments'"
                :class="activeTab === 'installments' ? 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/30 shadow-sm font-semibold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white border border-transparent'"
                class="px-3.5 py-2 text-xs sm:text-sm rounded-xl transition cursor-pointer">
                Installment Collections
            </button>
            @php
                $pendingSettlementRequestsCount = $record->settlementRequests()->where('status', \App\Models\InstallmentSettlementRequest::STATUS_PENDING)->count();
            @endphp
            <button type="button" @click="activeTab = 'settlement_requests'"
                :class="activeTab === 'settlement_requests' ? 'bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/30 shadow-sm font-semibold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white border border-transparent'"
                class="px-3.5 py-2 text-xs sm:text-sm rounded-xl transition inline-flex items-center gap-1.5 cursor-pointer">
                <span>Settlement Requests</span>
                @if ($pendingSettlementRequestsCount > 0)
                    <span class="px-1.5 py-0.5 text-[11px] font-bold rounded-full bg-amber-500/20 text-amber-700 dark:text-amber-300">
                        {{ $pendingSettlementRequestsCount }}
                    </span>
                @endif
            </button>
        </div>

        {{-- TAB 1: Periods & Winners --}}
        <div x-show="activeTab === 'periods'" class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-1">
                <div class="text-xs text-slate-500 dark:text-slate-400">
                    Track rounds, declared winners, reservations, and member settlements.
                </div>
                <button type="button" wire:click="refreshPeriodInstallments" wire:loading.attr="disabled"
                    class="sp-glass-surface inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:border-amber-500/40 transition cursor-pointer"
                    title="Scan all rounds and generate any missing installment records">
                    <svg wire:loading.remove wire:target="refreshPeriodInstallments" class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <svg wire:loading wire:target="refreshPeriodInstallments" class="w-3.5 h-3.5 animate-spin" aria-hidden="true" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                    <span>Refresh Installments</span>
                </button>
            </div>
            {{-- Mobile Card View --}}
            <div class="sp-mobile-only space-y-3">
                @foreach ($record->periods as $period)
                    <div wire:click="openPeriodDetails({{ $period->id }})"
                        class="sp-glass-panel sp-glass-panel-hover p-4 space-y-3 cursor-pointer {{ $period->period_number === $record->current_period ? 'ring-1 ring-amber-500/40' : '' }}">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="sp-display-title text-lg text-slate-900 dark:text-white flex items-center gap-2">
                                    <span>Round #{{ $period->period_number }}</span>
                                    @if ($period->period_number === 1)
                                        <span class="font-sans text-[10px] px-2 py-0.5 rounded-full bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/25 font-semibold">Organizer</span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                    {{ $period->formatted_due_date_bs }}
                                    @if ($period->due_date)
                                        ({{ $period->due_date->format('M d, Y') }})
                                    @endif
                                </div>
                            </div>
                            <span @class([
                                'px-2.5 py-0.5 rounded-full text-[10px] font-semibold shrink-0 border',
                                'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border-emerald-500/25' => $period->status === 'completed',
                                'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/25' => $period->status === 'in_progress',
                                'bg-slate-500/10 text-slate-600 dark:text-slate-400 border-slate-500/20' => ! in_array($period->status, ['completed', 'in_progress'], true),
                            ])>
                                {{ ucwords(str_replace('_', ' ', $period->status)) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs pt-2.5 border-t border-slate-200/60 dark:border-white/10">
                            <div class="min-w-0">
                                <span class="text-slate-400">Recipient</span>
                                <div class="font-medium text-slate-800 dark:text-slate-200 truncate mt-0.5">
                                    @if ($period->winnerUser)
                                        {{ $period->winnerUser->name }} (Seat #{{ $period->winningSeat?->seat_number }})
                                    @elseif ($period->period_number === 1)
                                        {{ $record->organizer?->name ?? 'Organizer' }} (Seat #1)
                                    @else
                                        Not assigned yet
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-slate-400">Net Payout</span>
                                <div class="sp-amount-thin text-base text-emerald-600 dark:text-emerald-400 mt-0.5">
                                    @if ($period->winning_seat_id)
                                        <span class="sp-currency">Rs.</span>{{ number_format((float) $period->net_payout_amount, 2) }}
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2.5 border-t border-slate-200/60 dark:border-white/10" @click.stop>
                            <button type="button" wire:click="openPeriodDetails({{ $period->id }})"
                                class="px-3 py-1.5 text-xs font-medium rounded-xl bg-slate-500/10 hover:bg-slate-500/20 text-slate-700 dark:text-slate-200 border border-slate-500/20 transition cursor-pointer">
                                View
                            </button>
                            @if ($period->status !== 'completed' && ! $period->winning_seat_id && $period->period_number !== 1 && \App\Filament\Resources\SavingsSchemes\SavingsSchemeResource::canShield('ManageSeats'))
                                <button type="button" wire:click="openReserveModal({{ $period->id }})"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-xl bg-violet-500/12 hover:bg-violet-500/20 text-violet-700 dark:text-violet-300 border border-violet-500/25 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                    <span>Reserve</span>
                                </button>
                            @endif
                            <button type="button" wire:click="openValidateRound({{ $period->id }})"
                                class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-xl border transition cursor-pointer {{ $period->is_validated ? 'bg-emerald-500/12 border-emerald-500/30 text-emerald-700 dark:text-emerald-300' : 'bg-sky-500/12 border-sky-500/25 text-sky-700 dark:text-sky-300' }}">
                                @if ($period->is_validated)
                                    <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    <span>Validated</span>
                                @else
                                    <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                                    <span>Validate</span>
                                @endif
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Desktop Table View --}}
            <div class="sp-desktop-only sp-glass-panel overflow-hidden">
                <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-900/[0.03] dark:bg-white/[0.03] text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200/70 dark:border-white/10">
                        <tr>
                            <th class="pl-4 pr-3 py-3.5 whitespace-nowrap">Round</th>
                            <th class="px-3 py-3.5 whitespace-nowrap">Due Date (BS)</th>
                            <th class="px-3 py-3.5 whitespace-nowrap">Reservation / Recipient</th>
                            <th class="px-3 py-3.5 text-right whitespace-nowrap">Gross Pool</th>
                            <th class="px-3 py-3.5 text-right whitespace-nowrap">Maslanda</th>
                            <th class="px-3 py-3.5 text-right whitespace-nowrap text-slate-900 dark:text-white">Net Payout</th>
                            <th class="px-3 py-3.5 text-right whitespace-nowrap">Paid / Bal</th>
                            <th class="px-3 py-3.5 text-center whitespace-nowrap">Status</th>
                            <th class="pl-3 pr-4 py-3.5 text-center whitespace-nowrap">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/60 dark:divide-white/[0.06]">
                        @foreach ($record->periods as $period)
                            <tr wire:click="openPeriodDetails({{ $period->id }})"
                                class="cursor-pointer hover:bg-amber-500/[0.04] dark:hover:bg-white/[0.035] transition group {{ $period->period_number === $record->current_period ? 'bg-amber-500/[0.05]' : '' }}">
                                <td class="pl-4 pr-3 py-3.5 font-semibold text-slate-900 dark:text-white whitespace-nowrap">
                                    Round #{{ $period->period_number }}
                                    @if ($period->period_number === 1)
                                        <span class="ml-1 text-[10px] px-1.5 py-0.5 rounded-full bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/25 font-medium">Organizer</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3.5 whitespace-nowrap">
                                    <div class="font-medium text-slate-900 dark:text-white">
                                        {{ $period->formatted_due_date_bs }}
                                    </div>
                                    <div class="text-[11px] text-slate-400">
                                        {{ $period->due_date ? $period->due_date->format('M d, Y') . ' AD' : '-' }}
                                    </div>
                                </td>
                                <td class="px-3 py-3.5 font-medium whitespace-nowrap">
                                    @php
                                        $approvedRes = $period->reservations->firstWhere('status', 'approved');
                                        $pendingResCount = $period->reservations->where('status', 'pending')->count();
                                    @endphp

                                    @if ($period->winnerUser)
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-amber-500 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>
                                            <span class="text-slate-900 dark:text-white">{{ $period->winnerUser->name }}</span>
                                            <span class="text-xs text-slate-400">(Seat #{{ $period->winningSeat?->seat_number }})</span>
                                        </div>
                                    @elseif ($period->period_number === 1)
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-amber-500 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>
                                            <span class="text-slate-900 dark:text-white">{{ $record->organizer?->name ?? 'Organizer' }}</span>
                                            <span class="text-xs text-amber-600 dark:text-amber-400 font-medium">(Seat #1)</span>
                                        </div>
                                    @elseif ($approvedRes)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-violet-500/12 text-violet-700 dark:text-violet-300 border border-violet-500/25 whitespace-nowrap">
                                            <svg class="w-3.5 h-3.5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                            <span>Reserved · Seat #{{ $approvedRes->seat?->seat_number ?? '?' }}: {{ $approvedRes->user?->name }}</span>
                                        </span>
                                    @elseif ($pendingResCount > 0)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-500/12 text-amber-700 dark:text-amber-300 border border-amber-500/25 whitespace-nowrap">
                                            <svg class="w-3.5 h-3.5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span>{{ $pendingResCount }} Pending Reservation</span>
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Open</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3.5 text-right sp-amount-thin text-[15px] text-slate-800 dark:text-slate-200">
                                    @if ($period->winning_seat_id)
                                        <span class="sp-currency">Rs.</span>{{ number_format((float) $period->gross_pool_amount, 2) }}
                                    @elseif ($period->period_number === 1)
                                        <span class="text-slate-500"><span class="sp-currency">Rs.</span>{{ number_format((float) ($record->total_seats * $record->installment_amount), 2) }}</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3.5 text-right sp-amount-thin text-[15px] text-rose-500 dark:text-rose-400">
                                    @if ($period->winning_seat_id)
                                        <span class="sp-currency">-Rs.</span>{{ number_format((float) $period->khaja_kharcha_deducted, 2) }}
                                    @elseif ($period->period_number === 1)
                                        <span class="text-slate-400"><span class="sp-currency">Rs.</span>0.00</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3.5 text-right sp-amount-medium text-[16px] text-emerald-600 dark:text-emerald-400">
                                    @if ($period->winning_seat_id)
                                        <span class="sp-currency">Rs.</span>{{ number_format((float) $period->net_payout_amount, 2) }}
                                    @elseif ($period->period_number === 1)
                                        <span class="text-emerald-600/80 dark:text-emerald-400/80"><span class="sp-currency">Rs.</span>{{ number_format((float) (($record->total_seats - 1) * $record->installment_amount), 2) }}</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3.5 text-right whitespace-nowrap">
                                    @if ($period->winning_seat_id)
                                        <div class="sp-amount-medium text-sm text-emerald-600 dark:text-emerald-400">
                                            <span class="sp-currency">Rs.</span>{{ number_format((float) $period->paid_amount, 2) }}
                                        </div>
                                        @if ($period->payout_method)
                                            <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded-md text-[10px] bg-slate-500/10 text-slate-600 dark:text-slate-300 border border-slate-500/15">
                                                {{ $period->payout_method }}
                                            </span>
                                        @endif
                                        @if ($period->winner_balance_remaining > 0)
                                            <div class="text-[11px] text-rose-500 dark:text-rose-400 font-medium mt-0.5">
                                                Bal: Rs. {{ number_format($period->winner_balance_remaining, 2) }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3.5 text-center whitespace-nowrap">
                                    <div class="flex flex-col items-center gap-1">
                                        @if ($period->is_validated)
                                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 inline-flex items-center gap-1">
                                                <svg class="w-3 h-3" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.25" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                <span>Validated</span>
                                            </span>
                                        @endif
                                        @if ($period->status === 'completed')
                                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">Completed</span>
                                        @elseif ($period->status === 'in_progress')
                                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/25">In Progress</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-slate-500/10 text-slate-500 dark:text-slate-400 border border-slate-500/15">Upcoming</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="pl-3 pr-4 py-3.5 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-1.5" @click.stop>
                                        <button type="button" wire:click="openPeriodDetails({{ $period->id }})"
                                            class="px-2.5 py-1.5 text-xs font-medium rounded-lg bg-slate-500/10 hover:bg-slate-500/20 text-slate-700 dark:text-slate-200 border border-slate-500/15 transition cursor-pointer">
                                            View
                                        </button>
                                        @if ($period->period_number > 1 && $period->status !== 'completed' && ! $period->winning_seat_id)
                                            <button type="button" wire:click="openReserveModal({{ $period->id }})"
                                                class="px-2.5 py-1.5 text-xs font-medium rounded-lg bg-violet-500/12 hover:bg-violet-500/20 text-violet-700 dark:text-violet-300 border border-violet-500/25 transition inline-flex items-center gap-1 cursor-pointer"
                                                title="Reserve Round #{{ $period->period_number }}">
                                                <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                                <span>Reserve</span>
                                            </button>
                                        @endif
                                        <button type="button" wire:click="openValidateRound({{ $period->id }})"
                                            class="px-2.5 py-1.5 text-xs font-medium rounded-lg border transition inline-flex items-center gap-1 cursor-pointer {{ $period->is_validated ? 'bg-emerald-500/12 text-emerald-700 dark:text-emerald-300 border-emerald-500/30 hover:bg-emerald-500/20' : 'bg-sky-500/12 hover:bg-sky-500/20 text-sky-700 dark:text-sky-300 border-sky-500/25' }}"
                                            title="{{ $period->is_validated ? 'Round Validated - Click to review' : 'Validate Round' }}">
                                            @if ($period->is_validated)
                                                <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                <span>Validated</span>
                                            @else
                                                <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                                                <span>Validate</span>
                                            @endif
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        {{-- TAB 2: Seats Roster --}}
        <div x-show="activeTab === 'seats'" class="space-y-3">
            @php
                $rosterCards = collect();
                $assignedByUser = $record->seats->whereNotNull('user_id')->groupBy('user_id');
                foreach ($record->seats as $seat) {
                    if (! $seat->user_id) {
                        $rosterCards->push(collect([$seat]));
                    } elseif ($assignedByUser->has($seat->user_id)) {
                        $rosterCards->push($assignedByUser->pull($seat->user_id));
                    }
                }
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                @foreach ($rosterCards as $userSeats)
                    @php
                        $primarySeat = $userSeats->first();
                        $member = $primarySeat->user;
                        $seatCount = $userSeats->count();
                        $seatLabels = $userSeats->map(fn ($s) => '#' . $s->seat_number)->implode(', ');
                        $hasOrganizerSeat = $userSeats->contains(fn ($s) => $s->seat_number === 1);
                        $wonPeriods = $userSeats->pluck('won_at_period')->filter()->values();
                        $hasInterest = $userSeats->contains(fn ($s) => $s->seat_number !== 1 && $s->won_at_period !== null);
                        $futureDuesTotal = $userSeats->sum(function ($s) use ($record) {
                            if ($s->seat_number === 1) {
                                return (float) $record->installment_amount;
                            }

                            return $s->won_at_period
                                ? (float) ($record->installment_amount + $record->interest_amount)
                                : (float) $record->installment_amount;
                        });
                    @endphp
                    <div class="sp-glass-panel sp-glass-panel-hover p-4 flex flex-col justify-between">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-lg bg-slate-500/10 border border-slate-500/15 text-slate-700 dark:text-slate-300 truncate">
                                {{ $seatCount > 1 ? "Seats {$seatLabels}" : "Seat {$seatLabels}" }}
                            </span>
                            @if ($hasOrganizerSeat)
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/25 shrink-0">Organizer</span>
                            @elseif ($wonPeriods->isNotEmpty())
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/25 shrink-0">
                                    Won Rd #{{ $wonPeriods->implode(', #') }}
                                </span>
                            @elseif ($member)
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-sky-500/15 text-sky-700 dark:text-sky-300 border border-sky-500/25 shrink-0">
                                    {{ $seatCount > 1 ? "{$seatCount} Seats" : 'Assigned' }}
                                </span>
                            @else
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-slate-500/10 text-slate-400 border border-slate-500/15 shrink-0">Available</span>
                            @endif
                        </div>

                        <div class="mt-3.5">
                            <div class="font-semibold text-slate-900 dark:text-white truncate">
                                {{ $member ? $member->name : 'Unassigned' }}
                            </div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5">
                                @if ($member)
                                    {{ $member->username ? '@' . $member->username : 'Member' }}
                                @else
                                    Open for allocation
                                @endif
                            </div>
                        </div>

                        <div class="mt-3.5 pt-2.5 border-t border-slate-200/60 dark:border-white/[0.08] flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                            <span>Future dues</span>
                            @if ($hasInterest)
                                <span class="sp-amount-medium text-sm text-amber-600 dark:text-amber-400">+Int · <span class="sp-currency">Rs.</span>{{ number_format($futureDuesTotal) }}</span>
                            @else
                                <span class="sp-amount-medium text-sm text-slate-800 dark:text-slate-200"><span class="sp-currency">Rs.</span>{{ number_format($futureDuesTotal) }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- TAB 3: Installment Collections --}}
        <div x-show="activeTab === 'installments'" class="space-y-4">
            {{-- Period Picker Bar --}}
            <div class="sp-glass-surface flex flex-wrap items-center justify-between gap-2 p-2.5">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 px-2">Period:</span>
                    @foreach ($record->periods as $p)
                        <button type="button" wire:click="setSelectedPeriod({{ $p->id }})"
                            class="px-3 py-1.5 text-xs rounded-xl font-medium transition cursor-pointer {{ $selectedPeriodId === $p->id ? 'bg-amber-500 text-slate-950 font-semibold shadow-sm' : 'bg-slate-500/10 text-slate-700 dark:text-slate-300 hover:bg-slate-500/20' }}">
                            Period #{{ $p->period_number }} ({{ $p->formatted_due_date_bs }})
                        </button>
                    @endforeach
                </div>

                @if ($selectedPeriodId)
                    <button type="button" wire:click="refreshPeriodInstallments({{ $selectedPeriodId }})" wire:loading.attr="disabled"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-xl bg-slate-500/10 hover:bg-slate-500/20 text-slate-700 dark:text-slate-200 transition border border-slate-500/20 shrink-0 ml-auto cursor-pointer"
                        title="Reload missing installment records for this round">
                        <svg wire:loading.remove wire:target="refreshPeriodInstallments" class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <svg wire:loading wire:target="refreshPeriodInstallments" class="w-3.5 h-3.5 animate-spin" aria-hidden="true" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        <span>Refresh Records</span>
                    </button>
                @endif
            </div>

            {{-- Installments Table --}}
            @php
                $activePeriod = $record->periods->firstWhere('id', $selectedPeriodId) ?? $record->periods->first();
                $installments = $activePeriod ? $activePeriod->installments()->with(['seat.user', 'user'])->get() : collect();
                $groupedInstallments = $installments->groupBy('user_id');
                $activePeriodWinnerUserId = $activePeriod?->winner_user_id
                    ?? ($activePeriod?->period_number === 1 ? $record->organizer_id : null)
                    ?? $activePeriod?->reservations->firstWhere('status', 'approved')?->user_id;
            @endphp

            {{-- Card Grid View for Installments --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @forelse ($groupedInstallments as $userId => $userInstallments)
                    @php
                        $firstInst = $userInstallments->first();
                        $member = $firstInst?->user;
                        $isRoundWinner = $activePeriodWinnerUserId !== null && (int) $userId === (int) $activePeriodWinnerUserId;
                        $seatNumbers = $userInstallments->map(fn ($i) => '#' . ($i->seat?->seat_number ?? '?'))->implode(', ');
                        $hasOrgSeat = $userInstallments->contains(fn ($i) => $i->seat?->seat_number === 1);
                        $baseSum = (float) $userInstallments->sum('base_amount');
                        $interestSum = (float) $userInstallments->sum('interest_amount');
                        $totalDueSum = (float) $userInstallments->sum('total_due');
                        $paidSum = (float) $userInstallments->sum(fn ($i) => in_array($i->status, ['paid', 'auto_settled_winner'], true) ? ((float) $i->paid_amount > 0 ? (float) $i->paid_amount : (float) $i->total_due) : (float) $i->paid_amount);
                        $remainingSum = max(0.0, $totalDueSum - $paidSum);
                        $allAutoSettled = $userInstallments->every(fn ($i) => $i->status === 'auto_settled_winner');
                        $allPaid = $userInstallments->every(fn ($i) => $i->status === 'paid') || ($remainingSum <= 0 && ! $allAutoSettled);
                        $isPartial = ! $allPaid && ! $allAutoSettled && $paidSum > 0;
                        $methods = $userInstallments->pluck('payment_method')->filter()->unique()->implode(', ');
                    @endphp
                    <div class="sp-glass-panel sp-glass-panel-hover p-4 flex flex-col justify-between space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="text-xs font-semibold px-2 py-0.5 rounded-lg bg-slate-500/10 border border-slate-500/15 text-slate-700 dark:text-slate-300">
                                        Seat {{ $seatNumbers }}
                                    </span>
                                    @if ($hasOrgSeat)
                                        <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/25 font-semibold">Org</span>
                                    @endif
                                </div>
                                <div class="mt-2 font-semibold text-slate-900 dark:text-white truncate">{{ $member?->name }}</div>
                                <div class="text-xs text-slate-400 truncate">
                                    @if (\Illuminate\Support\Facades\Auth::id() === $record->organizer_id)
                                        {{ $member?->primary_contact_number ?: ($member?->username ? '@' . $member->username : '') }}
                                    @else
                                        {{ $member?->username ? '@' . $member->username : '' }}
                                    @endif
                                </div>
                            </div>

                            @if ($allPaid)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-500/12 text-emerald-700 dark:text-emerald-300 border border-emerald-500/25 shrink-0">Paid</span>
                            @elseif ($allAutoSettled)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-sky-500/12 text-sky-700 dark:text-sky-300 border border-sky-500/25 shrink-0">Auto-Settled</span>
                            @elseif ($isPartial)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-sky-500/12 text-sky-700 dark:text-sky-300 border border-sky-500/25 shrink-0">Partial</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-500/12 text-amber-700 dark:text-amber-300 border border-amber-500/25 shrink-0">Pending</span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs pt-2.5 border-t border-slate-200/60 dark:border-white/[0.08]">
                            <div>
                                <span class="text-slate-400">Base + Interest</span>
                                <div class="sp-amount-thin text-sm text-slate-700 dark:text-slate-300 mt-0.5">
                                    <span class="sp-currency">Rs.</span>{{ number_format($baseSum, 2) }}
                                    @if ($interestSum > 0)
                                        <span class="text-amber-600 dark:text-amber-400 text-xs">(+{{ number_format($interestSum) }})</span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-slate-400">Total Due</span>
                                <div class="sp-amount-thin text-lg text-slate-900 dark:text-white mt-0.5"><span class="sp-currency">Rs.</span>{{ number_format($totalDueSum, 2) }}</div>
                                @if ($isPartial)
                                    <div class="text-[11px] text-sky-600 dark:text-sky-400">
                                        Paid: Rs. {{ number_format($paidSum, 2) }} · Bal: Rs. {{ number_format($remainingSum, 2) }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-2.5 border-t border-slate-200/60 dark:border-white/[0.08] text-xs">
                            <div>
                                @if ($methods)
                                    <span class="px-2 py-0.5 rounded-lg bg-slate-500/10 border border-slate-500/15 text-slate-700 dark:text-slate-300 font-medium">
                                        {{ $methods }}
                                    </span>
                                @else
                                    <span class="text-slate-400">Unpaid</span>
                                @endif
                            </div>
                            <div>
                                @if ($isRoundWinner)
                                    <span class="text-xs text-sky-500 dark:text-sky-400 font-medium">Auto-Deducted</span>
                                @elseif ($remainingSum > 0 && ! $allAutoSettled && \App\Filament\Resources\SavingsSchemes\SavingsSchemeResource::canShield('ManageInstallments'))
                                    <button type="button" wire:click="promptUserInstallmentPayment({{ $userId }}, {{ $selectedPeriodId }})"
                                        class="px-3.5 py-1.5 text-xs font-semibold rounded-xl bg-emerald-600 text-white hover:bg-emerald-500 transition shadow-sm cursor-pointer">
                                        {{ $isPartial ? 'Add Settlement' : 'Record Payment' }}
                                    </button>
                                @elseif ($remainingSum > 0 && ! $allAutoSettled)
                                    <span class="text-xs text-amber-500 italic">{{ $isPartial ? 'Partial' : 'Pending' }}</span>
                                @else
                                    <span class="text-xs text-slate-400">Settled</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full p-6 rounded-xl border border-dashed border-slate-300 dark:border-slate-700 text-center text-sm text-slate-400">
                        No installments generated for this period yet.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- TAB 4: Member Settlement Requests --}}
        <div x-show="activeTab === 'settlement_requests'" class="space-y-3">
            @php
                $schemeSettlementRequests = $record->settlementRequests()
                    ->with(['user', 'seat', 'period', 'reviewer'])
                    ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
                    ->latest()
                    ->get();
                $canManageSettlementRequests = \App\Filament\Resources\SavingsSchemes\SavingsSchemeResource::canShield('ManageInstallments')
                    || \Illuminate\Support\Facades\Auth::user()?->hasRole('super_admin')
                    || (int) $record->organizer_id === (int) \Illuminate\Support\Facades\Auth::id();
            @endphp

            <div class="text-xs text-slate-500">
                Verify and approve or reject member-submitted installment settlement applications.
            </div>

            <div class="sp-glass-panel overflow-hidden">
                <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-500 dark:text-slate-400 bg-slate-900/[0.03] dark:bg-white/[0.03] border-b border-slate-200/70 dark:border-white/10">
                        <tr>
                            <th class="px-4 py-3.5">Member &amp; Seat</th>
                            <th class="px-4 py-3.5">Round</th>
                            <th class="px-4 py-3.5">Payment Date (BS)</th>
                            <th class="px-4 py-3.5">Amount</th>
                            <th class="px-4 py-3.5">Method &amp; Ref</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/60 dark:divide-white/[0.06]">
                        @forelse ($schemeSettlementRequests as $req)
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/30">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900 dark:text-white">{{ $req->user?->name ?? 'Member' }}</div>
                                    <div class="text-xs text-slate-500">Seat #{{ $req->seat?->seat_number ?? '?' }}</div>
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-800 dark:text-slate-200">
                                    Round #{{ $req->period?->period_number ?? '?' }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-800 dark:text-slate-200">{{ $req->formatted_payment_date_bs }}</div>
                                    <div class="text-xs text-slate-500">{{ $req->payment_date?->format('M d, Y') }} AD</div>
                                </td>
                                <td class="px-4 py-3 font-bold text-emerald-600 dark:text-emerald-400">
                                    Rs. {{ number_format((float) $req->amount, 2) }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-800 dark:text-slate-200">{{ $req->payment_method }}</div>
                                    @if ($req->reference_id || $req->notes)
                                        <div class="text-xs text-slate-500">
                                            {{ collect([$req->reference_id ? "Ref: {$req->reference_id}" : null, $req->notes])->filter()->implode(' • ') }}
                                        </div>
                                    @endif
                                    @if (! empty($req->proof_image_urls))
                                        <div
                                            x-data="{ proofOpen: false, activeIndex: 0, urls: @js($req->proof_image_urls) }"
                                            class="mt-1.5"
                                        >
                                            <button
                                                type="button"
                                                @click="proofOpen = true; activeIndex = 0"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-sky-500/30 bg-sky-500/10 px-2 py-1 text-xs font-semibold text-sky-600 transition hover:bg-sky-500/20 dark:text-sky-400"
                                            >
                                                <img src="{{ $req->proof_image_urls[0] }}" alt="Proof" class="h-5 w-5 rounded object-cover" />
                                                <span>View Proof ({{ count($req->proof_image_urls) }})</span>
                                            </button>

                                            <template x-teleport="body">
                                                <div
                                                    x-show="proofOpen"
                                                    x-cloak
                                                    @click="proofOpen = false"
                                                    @keydown.escape.window="proofOpen = false"
                                                    class="fixed inset-0 flex items-center justify-center p-4"
                                                    style="z-index: 99999; background-color: rgba(2, 6, 23, 0.8); backdrop-filter: blur(8px);"
                                                >
                                                    <div
                                                        @click.stop
                                                        class="sp-glass-modal w-full max-w-2xl space-y-4 rounded-3xl p-5 sm:p-6"
                                                        style="max-height: 90vh; overflow-y: auto;"
                                                    >
                                                        <div class="flex items-start justify-between gap-3">
                                                            <div class="min-w-0">
                                                                <h4 class="sp-display-title text-lg sm:text-xl text-slate-900 dark:text-white truncate">
                                                                    Payment Proof &mdash; {{ $req->user?->name ?? 'Member' }}
                                                                </h4>
                                                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                                                    Seat #{{ $req->seat?->seat_number ?? '?' }} &middot; Round #{{ $req->period?->period_number ?? '?' }} &middot; <span class="sp-amount-medium text-slate-700 dark:text-slate-200">Rs. {{ number_format((float) $req->amount, 2) }}</span>
                                                                </p>
                                                            </div>
                                                            <button
                                                                type="button"
                                                                @click="proofOpen = false"
                                                                aria-label="Close payment proof viewer"
                                                                class="rounded-xl p-1.5 text-slate-400 transition hover:bg-slate-500/10 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer shrink-0"
                                                            >
                                                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                            </button>
                                                        </div>

                                                        <div class="flex items-center justify-center rounded-xl border border-slate-100 bg-slate-950/90 p-3 dark:border-slate-800">
                                                            <img
                                                                :src="urls[activeIndex]"
                                                                alt="Settlement Proof"
                                                                style="max-height: 62vh; max-width: 100%; width: auto; height: auto; object-fit: contain;"
                                                                class="rounded-lg"
                                                            />
                                                        </div>

                                                        <template x-if="urls.length > 1">
                                                            <div class="flex flex-wrap items-center justify-center gap-2">
                                                                <template x-for="(url, idx) in urls" :key="idx">
                                                                    <button
                                                                        type="button"
                                                                        @click="activeIndex = idx"
                                                                        :class="activeIndex === idx ? 'ring-2 ring-amber-500 opacity-100' : 'opacity-60 hover:opacity-100'"
                                                                        class="overflow-hidden rounded-lg border border-slate-200 bg-white p-0.5 transition dark:border-slate-700 dark:bg-slate-800"
                                                                    >
                                                                        <img :src="url" alt="Proof thumbnail" class="h-14 w-14 rounded object-cover" />
                                                                    </button>
                                                                </template>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($req->status === 'pending')
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-amber-500/15 text-amber-600 dark:text-amber-400">Pending</span>
                                    @elseif ($req->status === 'approved')
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-400">Approved</span>
                                    @else
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-rose-500/15 text-rose-600 dark:text-rose-400">Rejected</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($req->status === 'pending' && $canManageSettlementRequests)
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button"
                                                wire:click="approveSettlementRequest({{ $req->id }})"
                                                wire:loading.attr="disabled"
                                                class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white transition">
                                                Approve
                                            </button>
                                            <button type="button"
                                                wire:click="rejectSettlementRequest({{ $req->id }})"
                                                wire:loading.attr="disabled"
                                                class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-rose-600 hover:bg-rose-500 text-white transition">
                                                Reject
                                            </button>
                                        </div>
                                    @elseif ($req->reviewer)
                                        <span class="text-xs text-slate-500">By {{ $req->reviewer->name }}</span>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-sm text-slate-400">
                                    No settlement requests submitted for this scheme yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL 1: Dedicated View Round Details Modal (Glassmorphism + Thin Display Typography) --}}
    @if ($viewPeriodId)
        @php
            $viewPeriod = $record->periods()->with(['installments.seat', 'installments.user', 'winningSeat.user', 'winnerUser', 'reservations.seat', 'reservations.user'])->find($viewPeriodId);
        @endphp
        @if ($viewPeriod)
            <div wire:click.self="closePeriodDetails" class="fixed inset-0 z-50 flex items-center justify-center p-2.5 sm:p-5 bg-slate-950/75 backdrop-blur-md">
                <div class="sp-glass-modal rounded-3xl max-w-6xl w-full max-h-[92dvh] flex flex-col overflow-hidden">
                    {{-- Modal Header (Pinned) --}}
                    <div class="sp-round-header sp-glass-modal-header shrink-0 flex items-center justify-between px-4 py-4 sm:px-6 sm:py-5 z-30">
                        <div class="flex items-start justify-between gap-3 w-full sm:w-auto min-w-0">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <h3 class="sp-display-title text-2xl sm:text-3xl text-slate-900 dark:text-white">
                                        Round #{{ $viewPeriod->period_number }} Summary
                                    </h3>
                                    @if ($viewPeriod->status === 'completed')
                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-emerald-500/12 text-emerald-700 dark:text-emerald-300 border border-emerald-500/25">Completed</span>
                                    @elseif ($viewPeriod->status === 'in_progress')
                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-amber-500/12 text-amber-700 dark:text-amber-300 border border-amber-500/25">In Progress</span>
                                    @else
                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-slate-500/10 text-slate-500 dark:text-slate-400 border border-slate-500/20">Upcoming</span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                    Due Date: <strong class="font-medium text-slate-800 dark:text-slate-200">{{ $viewPeriod->formatted_due_date_bs }}</strong>
                                    ({{ $viewPeriod->due_date ? $viewPeriod->due_date->format('M d, Y') . ' AD' : '-' }})
                                </div>
                            </div>
                            <button type="button" wire:click="closePeriodDetails" aria-label="Close round summary"
                                class="sp-mobile-only p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-xl hover:bg-slate-500/10 transition shrink-0 cursor-pointer">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="flex items-center flex-wrap gap-2">
                            <button type="button" wire:click="refreshPeriodInstallments({{ $viewPeriod->id }})" wire:loading.attr="disabled"
                                class="px-3.5 py-2 text-xs font-semibold rounded-xl bg-slate-500/10 hover:bg-slate-500/20 text-slate-700 dark:text-slate-200 transition inline-flex items-center gap-1.5 border border-slate-500/20 cursor-pointer"
                                title="Refresh and load any missing installment records for Round #{{ $viewPeriod->period_number }}">
                                <svg wire:loading.remove wire:target="refreshPeriodInstallments" class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                <svg wire:loading wire:target="refreshPeriodInstallments" class="w-3.5 h-3.5 animate-spin" aria-hidden="true" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                <span>Refresh</span>
                            </button>

                            @if (! $viewPeriod->winning_seat_id && $viewPeriod->status !== 'completed' && \App\Filament\Resources\SavingsSchemes\SavingsSchemeResource::canShield('DeclareWinner'))
                                <button type="button" wire:click="openDeclareWinnerModal({{ $viewPeriod->id }})"
                                    class="px-3.5 py-2 text-xs font-semibold rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 transition inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
                                    <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>
                                    <span>Choose Recipient</span>
                                </button>
                            @endif

                            @if ($viewPeriod->period_number > 1 && $viewPeriod->status !== 'completed' && ! $viewPeriod->winning_seat_id)
                                <button type="button" wire:click="openReserveModal({{ $viewPeriod->id }})"
                                    class="px-3.5 py-2 text-xs font-semibold rounded-xl bg-violet-500/15 hover:bg-violet-500/25 text-violet-700 dark:text-violet-300 border border-violet-500/30 transition inline-flex items-center gap-1.5 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                    <span>Reserve Round</span>
                                </button>
                            @endif

                            <button type="button" wire:click="openValidateRound({{ $viewPeriod->id }})"
                                class="px-3.5 py-2 text-xs font-semibold rounded-xl border transition inline-flex items-center gap-1.5 cursor-pointer {{ $viewPeriod->is_validated ? 'bg-emerald-500/15 hover:bg-emerald-500/25 text-emerald-700 dark:text-emerald-300 border-emerald-500/30' : 'bg-sky-500/15 hover:bg-sky-500/25 text-sky-700 dark:text-sky-300 border-sky-500/30' }}">
                                @if ($viewPeriod->is_validated)
                                    <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    <span>Validated</span>
                                @else
                                    <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                                    <span>Validate Round</span>
                                @endif
                            </button>

                            <button type="button" wire:click="closePeriodDetails" aria-label="Close round summary"
                                class="sp-desktop-only p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-xl hover:bg-slate-500/10 transition cursor-pointer">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>

                    {{-- Modal Content (Zero-padding scrollport so sticky table header locks flush at top: 0 with zero gap) --}}
                    <div class="flex-1 min-h-0 overflow-y-auto">
                        <div class="p-4 sm:p-6 space-y-5">
                        @if ($viewPeriod->is_validated)
                            <div class="sp-metric-emerald p-3.5 rounded-2xl flex items-center justify-between gap-3 text-xs text-emerald-800 dark:text-emerald-300">
                                <div class="flex items-start gap-2.5">
                                    <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-600 dark:text-emerald-300">
                                        <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.25" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    </span>
                                    <div>
                                        <div class="font-semibold text-sm">Round Officially Reconciled &amp; Validated</div>
                                        <div class="text-emerald-700/80 dark:text-emerald-300/80 mt-0.5">
                                            @if ($viewPeriod->validator)
                                                <span>Validated by <strong>{{ $viewPeriod->validator->name }}</strong></span>
                                            @endif
                                            @if ($viewPeriod->validated_at)
                                                <span> on {{ $viewPeriod->validated_at->format('M d, Y · h:i A') }}</span>
                                            @endif
                                        </div>
                                        @if ($viewPeriod->validation_notes)
                                            <div class="mt-1 text-slate-600 dark:text-slate-400 italic">"{{ $viewPeriod->validation_notes }}"</div>
                                        @endif
                                    </div>
                                </div>
                                <button type="button" wire:click="toggleRevokeValidation({{ $viewPeriod->id }})"
                                    class="px-2.5 py-1 text-[11px] font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-500/10 rounded-lg transition cursor-pointer shrink-0">
                                    Revoke
                                </button>
                            </div>
                        @endif
                        @php
                            $hasRecipientDeclared = (bool) $viewPeriod->winning_seat_id;
                            $grossPoolDisplay = $hasRecipientDeclared
                                ? (float) $viewPeriod->gross_pool_amount
                                : ((float) $viewPeriod->installments->sum('total_due') ?: (float) ($record->total_seats * $record->installment_amount));
                            $maslandaDeduction = (float) ($viewPeriod->period_number === 1 ? 0 : $record->khaja_kharcha);
                            
                            // Net Payout preview logic
                            if ($hasRecipientDeclared) {
                                $netPayoutDisplay = (float) $viewPeriod->net_payout_amount;
                                $pendingCollection = (float) $viewPeriod->collection_balance_remaining;
                            } else {
                                $reservedSeat = $viewPeriod->approvedReservation?->seat;
                                $candidateDues = $reservedSeat
                                    ? (float) $viewPeriod->installments->where('user_id', $reservedSeat->user_id)->sum('total_due')
                                    : (float) $record->installment_amount;
                                $netPayoutDisplay = max(0.0, $grossPoolDisplay - $maslandaDeduction - $candidateDues);
                                $targetPoolEst = max(0.0, $grossPoolDisplay - $candidateDues);
                                $pendingCollection = max(0.0, $targetPoolEst - (float) $viewPeriod->total_collected_amount);
                            }
                        @endphp
                        {{-- 4 Metric Cards (Glassmorphism + Single-Line Thin Display Typography) --}}
                        <div class="sp-round-summary-grid grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3.5">
                            <div class="sp-glass-surface p-3.5 sm:p-4 min-w-0">
                                <div class="text-[11px] font-medium tracking-wide text-slate-500 dark:text-slate-400 truncate">Gross Pool</div>
                                <div class="mt-1.5 sp-kpi-compact text-slate-900 dark:text-white">
                                    <span class="sp-currency">Rs.</span>{{ number_format($grossPoolDisplay, 2) }}
                                </div>
                            </div>

                            <div class="sp-metric-rose rounded-2xl p-3.5 sm:p-4 min-w-0">
                                <div class="text-[11px] font-medium tracking-wide text-rose-600 dark:text-rose-400 truncate">Maslanda Deposit</div>
                                <div class="mt-1.5 sp-kpi-compact text-rose-600 dark:text-rose-400">
                                    <span class="sp-currency">-Rs.</span>{{ number_format($maslandaDeduction, 2) }}
                                </div>
                            </div>

                            <div class="sp-metric-emerald rounded-2xl p-3.5 sm:p-4 min-w-0">
                                <div class="flex items-center justify-between gap-1.5">
                                    <div class="text-[11px] font-medium tracking-wide text-emerald-700 dark:text-emerald-400 truncate">
                                        {{ $hasRecipientDeclared ? 'Net Payout' : 'Est. Net Payout' }}
                                    </div>
                                    @if (! $hasRecipientDeclared)
                                        <span class="text-[10px] uppercase font-semibold tracking-wider px-1.5 py-0.5 rounded-md bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 shrink-0">Est.</span>
                                    @endif
                                </div>
                                <div class="mt-1.5 sp-kpi-compact text-emerald-600 dark:text-emerald-400">
                                    <span class="sp-currency">Rs.</span>{{ number_format($netPayoutDisplay, 2) }}
                                </div>
                            </div>

                            <div class="{{ ($pendingCollection > 0) ? 'sp-metric-amber' : 'sp-metric-emerald' }} rounded-2xl p-3.5 sm:p-4 min-w-0">
                                <div class="flex items-center justify-between gap-1.5">
                                    <div class="text-[11px] font-medium tracking-wide truncate {{ ($pendingCollection > 0) ? 'text-amber-700 dark:text-amber-400' : 'text-emerald-700 dark:text-emerald-400' }}">Pending Collection</div>
                                    @if (! $hasRecipientDeclared)
                                        <span class="text-[10px] uppercase font-semibold tracking-wider px-1.5 py-0.5 rounded-md bg-amber-500/20 text-amber-700 dark:text-amber-300 shrink-0">Est.</span>
                                    @endif
                                </div>
                                <div class="mt-1.5 sp-kpi-compact {{ ($pendingCollection > 0) ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                                    <span class="sp-currency">Rs.</span>{{ number_format((float) $pendingCollection, 2) }}
                                </div>
                            </div>
                        </div>

                        {{-- Recipient Settlement Card --}}
                        <div class="sp-glass-surface p-4 sm:p-5 space-y-3.5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-amber-500/15 border border-amber-500/25 text-amber-600 dark:text-amber-400">
                                        <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="sp-display-title text-lg sm:text-xl text-slate-900 dark:text-white truncate pr-1.5">
                                            @if ($viewPeriod->winnerUser)
                                                {{ $viewPeriod->winnerUser->name }}
                                                <span class="font-sans text-xs font-medium text-amber-600 dark:text-amber-400 ml-1">Seat #{{ $viewPeriod->winningSeat?->seat_number }}</span>
                                            @elseif ($viewPeriod->period_number === 1)
                                                {{ $record->organizer?->name ?? 'Organizer' }}
                                                <span class="font-sans text-xs font-medium text-amber-600 dark:text-amber-400 ml-1">Seat #1 · Reserved</span>
                                            @else
                                                <span class="text-slate-400 italic font-sans text-sm pr-1.5">Recipient Not Assigned Yet</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                            @if ($viewPeriod->winnerUser)
                                                @if (\Illuminate\Support\Facades\Auth::id() === $record->organizer_id && $viewPeriod->winnerUser->primary_contact_number)
                                                    Phone: <span class="font-mono">{{ $viewPeriod->winnerUser->primary_contact_number }}</span>
                                                @elseif ($viewPeriod->winnerUser->username)
                                                    {{ '@' . $viewPeriod->winnerUser->username }}
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="text-right shrink-0">
                                    <div class="text-[10px] uppercase tracking-wider text-slate-500 dark:text-slate-400">Settlement</div>
                                    @if ($viewPeriod->payout_status === 'paid')
                                        <span class="mt-1 inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full bg-emerald-500/12 text-emerald-700 dark:text-emerald-300 border border-emerald-500/25">Fully Paid</span>
                                    @elseif ($viewPeriod->paid_amount > 0)
                                        <span class="mt-1 inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full bg-amber-500/12 text-amber-700 dark:text-amber-300 border border-amber-500/25">Partial (Rs. {{ number_format((float) $viewPeriod->paid_amount, 2) }})</span>
                                    @else
                                        <span class="mt-1 inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full bg-slate-500/12 text-slate-600 dark:text-slate-300 border border-slate-500/20">Pending</span>
                                    @endif
                                </div>
                            </div>

                            @php
                                $recipientUser = $viewPeriod->winnerUser ?? ($viewPeriod->period_number === 1 ? $record->organizer : null);
                                $recipientPayment = $recipientUser?->paymentOptions
                                    ?->where('is_active', true)
                                    ->sortByDesc('is_preferred')
                                    ->first();
                            @endphp

                            @if ($recipientPayment)
                                <div class="pt-3 border-t border-slate-200 dark:border-slate-700/60 flex flex-wrap items-center justify-between gap-3 text-xs">
                                    <div class="space-y-0.5">
                                        <div class="flex items-center gap-1.5">
                                            <span class="font-semibold text-slate-700 dark:text-slate-200">
                                                {{ $recipientPayment->is_preferred ? 'Preferred Payment Method' : 'Active Payment Method' }}:
                                            </span>
                                            <span class="px-1.5 py-0.5 rounded bg-amber-500/15 text-amber-600 dark:text-amber-400 font-semibold uppercase text-[10px]">
                                                {{ $recipientPayment->type }}
                                            </span>
                                        </div>
                                        <div class="text-slate-600 dark:text-slate-300">
                                            <strong>{{ $recipientPayment->provider_name ?: ucfirst($recipientPayment->type) }}</strong>
                                            &mdash; <span class="font-mono">{{ $recipientPayment->account_number }}</span>
                                        </div>
                                    </div>

                                    @if (filled($recipientPayment->qr_code_image))
                                        @php
                                            $qrUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($recipientPayment->qr_code_image);
                                        @endphp
                                        <div x-data="{
                                            qrOpen: false,
                                            qrVisible: false,
                                            dx: 0,
                                            dy: 0,
                                            scale: 0.25,
                                            openQr(el) {
                                                const rect = el.getBoundingClientRect();
                                                this.dx = (rect.left + rect.width / 2) - (window.innerWidth / 2);
                                                this.dy = (rect.top + rect.height / 2) - (window.innerHeight / 2);
                                                this.scale = Math.max(0.15, Math.min(0.6, rect.width / 320));
                                                this.qrOpen = true;
                                                this.qrVisible = false;
                                                requestAnimationFrame(() => {
                                                    requestAnimationFrame(() => {
                                                        this.qrVisible = true;
                                                    });
                                                });
                                            },
                                            closeQr() {
                                                this.qrVisible = false;
                                                setTimeout(() => {
                                                    this.qrOpen = false;
                                                }, 300);
                                            }
                                        }" @keydown.escape.window="if (qrOpen) closeQr()">
                                            <button type="button"
                                                @click="openQr($el)"
                                                class="inline-flex items-center gap-2 p-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 hover:border-amber-500 transition cursor-pointer"
                                                title="Click to reveal QR code">
                                                <img src="{{ $qrUrl }}"
                                                    alt="Payment QR Code" class="h-14 w-14 rounded object-contain bg-white" />
                                                <span class="text-[11px] font-medium text-amber-600 dark:text-amber-400 pr-1">View QR</span>
                                            </button>

                                            <template x-teleport="body">
                                                <div x-show="qrOpen"
                                                    x-cloak
                                                    @click="closeQr()"
                                                    class="fixed inset-0 flex items-center justify-center p-4 transition-all duration-300"
                                                    :style="`z-index: 99999; ${qrVisible ? 'background-color: rgba(2, 6, 23, 0.8); backdrop-filter: blur(8px);' : 'background-color: rgba(2, 6, 23, 0); backdrop-filter: blur(0px);'}`">
                                                    <div @click.stop
                                                        class="sp-glass-modal rounded-3xl p-5 sm:p-6 w-full space-y-4"
                                                        :style="`max-width: 24rem; max-height: 90vh; overflow-y: auto; ${qrVisible
                                                            ? 'transform: translate3d(0px, 0px, 0) scale(1); opacity: 1; transition: transform 320ms cubic-bezier(0.22, 1, 0.36, 1), opacity 260ms ease;'
                                                            : `transform: translate3d(${dx}px, ${dy}px, 0) scale(${scale}); opacity: 0; transition: transform 280ms cubic-bezier(0.4, 0, 0.2, 1), opacity 220ms ease;`}`">
                                                        <div class="flex items-start justify-between gap-3">
                                                            <div class="min-w-0">
                                                                <h4 class="sp-display-title text-lg text-slate-900 dark:text-white truncate">
                                                                    {{ $recipientPayment->provider_name ?: ucfirst($recipientPayment->type) }} QR
                                                                </h4>
                                                                <p class="text-xs text-slate-500 dark:text-slate-400 font-mono mt-0.5">
                                                                    {{ $recipientPayment->account_number }}
                                                                </p>
                                                            </div>
                                                            <button type="button" @click="closeQr()" aria-label="Close QR preview"
                                                                class="p-1.5 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-500/10 transition cursor-pointer shrink-0">
                                                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                            </button>
                                                        </div>

                                                        <div class="rounded-2xl bg-white p-3.5 flex items-center justify-center border border-slate-200/80 shadow-inner">
                                                            <img src="{{ $qrUrl }}" alt="Payment QR Code"
                                                                style="max-height: 60vh; max-width: 100%; width: auto; height: auto; object-fit: contain;"
                                                                class="rounded-xl" />
                                                        </div>

                                                        <div class="flex items-center justify-end">
                                                            <button type="button" @click="closeQr()"
                                                                class="px-4 py-2 text-xs font-semibold rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 transition cursor-pointer">
                                                                Close
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if ($viewPeriod->payout_method || $viewPeriod->payout_reference || $viewPeriod->paid_at)
                                <div class="pt-2 border-t border-slate-200 dark:border-slate-700/60 grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                                    <div><span class="text-slate-500">Payout Method:</span> <strong class="text-slate-800 dark:text-slate-200">{{ $viewPeriod->payout_method ?? 'Cash' }}</strong></div>
                                    <div><span class="text-slate-500">Reference / ID:</span> <strong class="text-slate-800 dark:text-slate-200">{{ $viewPeriod->payout_reference ?? 'None' }}</strong></div>
                                    <div><span class="text-slate-500">Paid Date:</span> <strong class="text-slate-800 dark:text-slate-200">{{ $viewPeriod->paid_at ? \App\Services\NepaliDateService::formatBs($viewPeriod->paid_at) . ' (' . $viewPeriod->paid_at->format('M d, Y') . ')' : '-' }}</strong></div>
                                </div>
                            @endif
                        </div>

                        {{-- Installments Table for this Period --}}
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                <h4 class="sp-display-title text-lg sm:text-xl text-slate-900 dark:text-white">
                                    Round #{{ $viewPeriod->period_number }} Member Installments Ledger
                                </h4>
                                <span class="text-xs text-slate-500 dark:text-slate-400">
                                    Collected: <strong class="sp-amount-medium text-sm text-emerald-600 dark:text-emerald-400 ml-1">Rs. {{ number_format($viewPeriod->total_collected_amount, 2) }}</strong>
                                </span>
                            </div>

                            @php
                                $viewGroupedInstallments = $viewPeriod->installments->groupBy('user_id');
                                $viewPeriodWinnerUserId = $viewPeriod->winner_user_id
                                    ?? ($viewPeriod->period_number === 1 ? $record->organizer_id : null)
                                    ?? $viewPeriod->reservations->firstWhere('status', 'approved')?->user_id;
                            @endphp

                            {{-- Mobile Card View inside Modal 1 --}}
                            <div class="sp-mobile-only space-y-2.5">
                                @forelse ($viewGroupedInstallments as $userId => $userInsts)
                                    @php
                                        $firstInst = $userInsts->first();
                                        $member = $firstInst?->user;
                                        $isViewWinner = $viewPeriodWinnerUserId !== null && (int) $userId === (int) $viewPeriodWinnerUserId;
                                        $seatNumbers = $userInsts->map(fn ($i) => '#' . ($i->seat?->seat_number ?? '?'))->implode(', ');
                                        $interestSum = (float) $userInsts->sum('interest_amount');
                                        $totalDueSum = (float) $userInsts->sum('total_due');
                                        $paidSum = (float) $userInsts->sum(fn ($i) => in_array($i->status, ['paid', 'auto_settled_winner'], true) ? ((float) $i->paid_amount > 0 ? (float) $i->paid_amount : (float) $i->total_due) : (float) $i->paid_amount);
                                        $remainingSum = max(0.0, $totalDueSum - $paidSum);
                                        $allAutoSettled = $userInsts->every(fn ($i) => $i->status === 'auto_settled_winner');
                                        $allPaid = $userInsts->every(fn ($i) => $i->status === 'paid') || ($remainingSum <= 0 && ! $allAutoSettled);
                                        $isPartial = ! $allPaid && ! $allAutoSettled && $paidSum > 0;
                                    @endphp
                                    <div class="sp-glass-surface p-3.5 space-y-2.5 text-xs">
                                        <div class="flex items-start justify-between gap-2.5">
                                            <div class="min-w-0">
                                                <div class="font-semibold text-sm text-slate-900 dark:text-white truncate">{{ $member?->name ?? 'Unassigned' }}</div>
                                                <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 flex items-center flex-wrap gap-1.5">
                                                    <span>Seat {{ $seatNumbers }}</span>
                                                    @if ($interestSum > 0)
                                                        <span class="text-amber-600 dark:text-amber-400 font-medium">&middot; +Rs. {{ number_format($interestSum, 0) }} int.</span>
                                                    @endif
                                                </div>
                                            </div>
                                            @if ($allPaid)
                                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-500/12 text-emerald-700 dark:text-emerald-300 border border-emerald-500/25 shrink-0">Paid</span>
                                            @elseif ($allAutoSettled)
                                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-sky-500/12 text-sky-700 dark:text-sky-300 border border-sky-500/25 shrink-0">Auto-Settled</span>
                                            @elseif ($isPartial)
                                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-sky-500/12 text-sky-700 dark:text-sky-300 border border-sky-500/25 shrink-0">Partial</span>
                                            @else
                                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-amber-500/12 text-amber-700 dark:text-amber-300 border border-amber-500/25 shrink-0">Pending</span>
                                            @endif
                                        </div>

                                        <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-slate-200/70 dark:border-white/10">
                                            <div class="min-w-0">
                                                <div class="sp-amount-thin text-lg text-slate-900 dark:text-white leading-tight">
                                                    <span class="sp-currency">Rs.</span>{{ number_format($totalDueSum, 2) }}
                                                </div>
                                                @if ($isPartial)
                                                    <div class="text-[11px] text-sky-600 dark:text-sky-400 mt-0.5">
                                                        Bal: Rs. {{ number_format($remainingSum, 2) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="shrink-0">
                                                @if ($isViewWinner)
                                                    <span class="text-sky-600 dark:text-sky-400 text-[11px] font-medium">Auto-Deducted</span>
                                                @elseif ($remainingSum > 0 && ! $allAutoSettled && \App\Filament\Resources\SavingsSchemes\SavingsSchemeResource::canShield('ManageInstallments'))
                                                    <button type="button" wire:click="promptUserInstallmentPayment({{ $userId }}, {{ $viewPeriod->id }})"
                                                        class="px-3.5 py-1.5 text-xs font-semibold rounded-xl bg-emerald-600 text-white hover:bg-emerald-500 transition shadow-sm cursor-pointer">
                                                        {{ $isPartial ? '+ Settle' : 'Settle' }}
                                                    </button>
                                                @else
                                                    <span class="text-slate-400 text-[11px]">Settled</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-6 rounded-2xl border border-dashed border-slate-300 dark:border-white/15 text-center text-xs text-slate-400 italic">
                                        No installments generated.
                                    </div>
                                @endforelse
                            </div>

                            {{-- Desktop Ledger Table inside Modal 1 (Sticky Header + Zero Horizontal Clipping) --}}
                            <div class="sp-desktop-only sp-glass-table-wrap">
                                <table class="sp-sticky-table w-full text-left text-xs text-slate-600 dark:text-slate-300">
                                    <thead class="text-[11px] font-semibold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                                        <tr>
                                            <th class="pl-4 pr-3 py-3 whitespace-nowrap">Seat</th>
                                            <th class="px-3 py-3 whitespace-nowrap">Member</th>
                                            <th class="px-3 py-3 text-right whitespace-nowrap">Base</th>
                                            <th class="px-3 py-3 text-right whitespace-nowrap">Interest</th>
                                            <th class="px-3 py-3 text-right whitespace-nowrap text-slate-800 dark:text-white">Total Due</th>
                                            <th class="px-3 py-3 text-center whitespace-nowrap">Status</th>
                                            <th class="px-3 py-3 text-center whitespace-nowrap">Method</th>
                                            <th class="pl-3 pr-4 py-3 text-right whitespace-nowrap">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($viewGroupedInstallments as $userId => $userInsts)
                                            @php
                                                $firstInst = $userInsts->first();
                                                $member = $firstInst?->user;
                                                $isViewWinner = $viewPeriodWinnerUserId !== null && (int) $userId === (int) $viewPeriodWinnerUserId;
                                                $seatNumbers = $userInsts->map(fn ($i) => '#' . ($i->seat?->seat_number ?? '?'))->implode(', ');
                                                $baseSum = (float) $userInsts->sum('base_amount');
                                                $interestSum = (float) $userInsts->sum('interest_amount');
                                                $totalDueSum = (float) $userInsts->sum('total_due');
                                                $paidSum = (float) $userInsts->sum(fn ($i) => in_array($i->status, ['paid', 'auto_settled_winner'], true) ? ((float) $i->paid_amount > 0 ? (float) $i->paid_amount : (float) $i->total_due) : (float) $i->paid_amount);
                                                $remainingSum = max(0.0, $totalDueSum - $paidSum);
                                                $allAutoSettled = $userInsts->every(fn ($i) => $i->status === 'auto_settled_winner');
                                                $allPaid = $userInsts->every(fn ($i) => $i->status === 'paid') || ($remainingSum <= 0 && ! $allAutoSettled);
                                                $isPartial = ! $allPaid && ! $allAutoSettled && $paidSum > 0;
                                                $methods = $userInsts->pluck('payment_method')
                                                    ->filter()
                                                    ->unique()
                                                    ->map(fn ($m) => str_contains((string) $m, 'Auto-Settled') ? 'Prize Deduction' : $m)
                                                    ->implode(', ');
                                            @endphp
                                            <tr class="hover:bg-slate-500/[0.04] dark:hover:bg-white/[0.03] transition-colors">
                                                <td class="pl-4 pr-3 py-3 font-semibold text-slate-900 dark:text-white whitespace-nowrap">
                                                    Seat {{ $seatNumbers }}
                                                </td>
                                                <td class="px-3 py-3 text-slate-700 dark:text-slate-200 whitespace-nowrap">
                                                    {{ $member?->name ?? 'Unassigned' }}
                                                </td>
                                                <td class="px-3 py-3 text-right sp-amount-thin text-[14px] text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                                    Rs. {{ number_format($baseSum, 2) }}
                                                </td>
                                                <td class="px-3 py-3 text-right sp-amount-thin text-[14px] text-amber-600 dark:text-amber-400 whitespace-nowrap">
                                                    {{ $interestSum > 0 ? '+Rs. ' . number_format($interestSum, 2) : '-' }}
                                                </td>
                                                <td class="px-3 py-3 text-right whitespace-nowrap">
                                                    <div class="sp-amount-medium text-[14px] text-slate-900 dark:text-white">Rs. {{ number_format($totalDueSum, 2) }}</div>
                                                    @if ($isPartial)
                                                        <div class="text-[10px] font-normal text-sky-600 dark:text-sky-400 whitespace-nowrap">
                                                            Paid: Rs. {{ number_format($paidSum, 2) }} · Bal: Rs. {{ number_format($remainingSum, 2) }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="px-3 py-3 text-center whitespace-nowrap">
                                                    @if ($allPaid)
                                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-500/12 text-emerald-700 dark:text-emerald-300 border border-emerald-500/25">Paid</span>
                                                    @elseif ($allAutoSettled)
                                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-sky-500/12 text-sky-700 dark:text-sky-300 border border-sky-500/25">Auto-Settled</span>
                                                    @elseif ($isPartial)
                                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-sky-500/12 text-sky-700 dark:text-sky-300 border border-sky-500/25">Partial</span>
                                                    @else
                                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-amber-500/12 text-amber-700 dark:text-amber-300 border border-amber-500/25">Pending</span>
                                                    @endif
                                                </td>
                                                <td class="px-3 py-3 text-center whitespace-nowrap">
                                                    @if ($methods)
                                                        <span class="px-2 py-0.5 rounded-lg text-[11px] bg-slate-500/10 text-slate-700 dark:text-slate-200 border border-slate-500/15 font-medium">
                                                            {{ $methods }}
                                                        </span>
                                                    @else
                                                        <span class="text-slate-400">-</span>
                                                    @endif
                                                </td>
                                                <td class="pl-3 pr-4 py-3 text-right whitespace-nowrap">
                                                    @if ($isViewWinner)
                                                        <span class="text-sky-600 dark:text-sky-400 text-[11px] font-medium">Auto-Deducted</span>
                                                    @elseif ($remainingSum > 0 && ! $allAutoSettled && \App\Filament\Resources\SavingsSchemes\SavingsSchemeResource::canShield('ManageInstallments'))
                                                        <button type="button" wire:click="promptUserInstallmentPayment({{ $userId }}, {{ $viewPeriod->id }})"
                                                            class="px-3 py-1 text-[11px] font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-500 transition shadow-sm cursor-pointer">
                                                            {{ $isPartial ? '+ Settle' : 'Settle' }}
                                                        </button>
                                                    @else
                                                        <span class="text-slate-400 text-[11px]">Settled</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="px-4 py-6 text-center text-slate-400 italic">No installments generated.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        </div>
                    </div>

                    {{-- Modal Footer (Pinned) --}}
                    <div class="shrink-0 px-4 py-3.5 sm:px-6 border-t border-slate-200/70 dark:border-white/10 flex items-center justify-end bg-slate-500/5 dark:bg-white/[0.02]">
                        <button type="button" wire:click="closePeriodDetails"
                            class="px-4 py-2 text-xs font-semibold rounded-xl bg-slate-500/15 hover:bg-slate-500/25 text-slate-700 dark:text-slate-200 border border-slate-500/20 transition cursor-pointer">
                            Close Summary
                        </button>
                    </div>
                </div>
            </div>
        @endif
    @endif

    {{-- MODAL 2: Record Installment Settlement with Partial/Full & Responsive BS Date Modal --}}
    @if ($selectedInstallmentUserId && $selectedInstallmentPeriodId)
        @php
            $targetUser = \App\Models\User::find($selectedInstallmentUserId);
            $userPeriodInsts = \App\Models\SchemeInstallment::with('seat')
                ->where('scheme_period_id', $selectedInstallmentPeriodId)
                ->where('user_id', $selectedInstallmentUserId)
                ->orderBy('scheme_seat_id')
                ->get();
            $modalSeats = $userPeriodInsts->map(fn ($i) => '#' . ($i->seat?->seat_number ?? '?'))->implode(', ');
            $modalTotalDue = (float) $userPeriodInsts->sum('total_due');
            $modalAlreadyPaid = (float) $userPeriodInsts->sum(fn ($i) => in_array($i->status, ['paid', 'auto_settled_winner'], true) ? ((float) $i->paid_amount > 0 ? (float) $i->paid_amount : (float) $i->total_due) : (float) $i->paid_amount);
            $modalRemaining = max(0.0, $modalTotalDue - $modalAlreadyPaid);
        @endphp
        @if ($targetUser && $userPeriodInsts->isNotEmpty())
            <div wire:click.self="cancelInstallmentPrompt" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-950/75 backdrop-blur-md">
                <div class="sp-glass-modal sp-custom-modal rounded-3xl max-w-md w-full max-h-[92dvh] overflow-y-auto p-5 sm:p-6 space-y-4">
                    <div class="flex items-start justify-between gap-3 pb-3.5 border-b border-slate-200/70 dark:border-white/10">
                        <div class="min-w-0">
                            <h3 class="sp-display-title text-xl sm:text-2xl text-slate-900 dark:text-white">Record Member Settlement</h3>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1 truncate">
                                Seat(s) {{ $modalSeats }} &mdash; {{ $targetUser->name }}
                            </div>
                        </div>
                        <button type="button" wire:click="cancelInstallmentPrompt" aria-label="Close settlement modal"
                            class="p-1.5 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-500/10 transition cursor-pointer shrink-0">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="sp-metric-amber rounded-2xl p-3.5 sm:p-4 space-y-1.5 text-sm">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="text-slate-600 dark:text-slate-300 font-medium">Total Due ({{ $userPeriodInsts->count() }} {{ $userPeriodInsts->count() === 1 ? 'seat' : 'seats' }})</span>
                            <strong class="sp-amount-medium text-sm text-slate-900 dark:text-white">Rs. {{ number_format($modalTotalDue, 2) }}</strong>
                        </div>
                        @if ($modalAlreadyPaid > 0)
                            <div class="flex items-center justify-between gap-2 text-xs text-emerald-600 dark:text-emerald-400">
                                <span>Already Paid</span>
                                <span class="sp-amount-medium text-sm">Rs. {{ number_format($modalAlreadyPaid, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex items-baseline justify-between gap-2 pt-2 border-t border-amber-500/20">
                            <span class="text-xs text-slate-700 dark:text-slate-200 font-semibold uppercase tracking-wider">Remaining Balance</span>
                            <strong class="sp-kpi-compact text-amber-600 dark:text-amber-400">
                                <span class="sp-currency">Rs.</span>{{ number_format($modalRemaining, 2) }}
                            </strong>
                        </div>
                    </div>

                    <div class="space-y-3.5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Settlement Amount (Rs.) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" inputmode="decimal" onwheel="this.blur()" step="0.01" min="0.01" max="{{ $modalRemaining }}" wire:model="installmentPaymentAmount"
                                class="w-full rounded-xl sp-amount-medium text-base">
                        </div>

                        <div>
                            <div class="flex items-center justify-between flex-wrap gap-1.5 mb-1.5">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                                    Settlement Date (Nepali BS) <span class="text-rose-500">*</span>
                                </label>
                                @if ($installmentPaidAtBsString)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-amber-600 dark:text-amber-400">
                                        <svg class="w-3.5 h-3.5 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                        <span>{{ \App\Services\NepaliDateService::formatBs($installmentPaidAtBsString) }}</span>
                                    </span>
                                @endif
                            </div>

                            {{-- Responsive BS Date Grid: 2-col (Year+Day top, full-width Month below) on mobile; 3-col on sm+ --}}
                            <div class="grid grid-cols-2 sm:grid-cols-[5.75rem_minmax(0,1fr)_4.75rem] gap-2">
                                <div class="order-1">
                                    <select wire:model.live="installmentPaidBsYear" aria-label="Nepali BS Year"
                                        class="sp-select-compact w-full rounded-xl">
                                        @foreach (\App\Services\NepaliDateService::getNepaliYears() as $yVal => $yLabel)
                                            <option value="{{ $yVal }}">{{ $yLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="order-3 col-span-2 sm:order-2 sm:col-span-1">
                                    <select wire:model.live="installmentPaidBsMonth" aria-label="Nepali BS Month"
                                        class="sp-select-compact w-full rounded-xl">
                                        @foreach (\App\Services\NepaliDateService::getNepaliMonths() as $mVal => $mLabel)
                                            <option value="{{ $mVal }}">{{ $mLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="order-2 sm:order-3">
                                    <select wire:model.live="installmentPaidBsDay" aria-label="Nepali BS Day"
                                        class="sp-select-compact w-full rounded-xl">
                                        @foreach (\App\Services\NepaliDateService::getNepaliDays($installmentPaidBsMonth, $installmentPaidBsYear) as $dVal => $dLabel)
                                            <option value="{{ $dVal }}">{{ $dLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mt-1.5 text-[11px] text-slate-500 dark:text-slate-400">
                                English (AD): <span class="font-mono text-slate-600 dark:text-slate-300">{{ $installmentPaidAt ?: '-' }}</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Payment Method <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="installmentPaymentMethod" class="w-full rounded-xl">
                                <option value="Cash">Cash</option>
                                <option value="eSewa">eSewa (Digital Wallet)</option>
                                <option value="Khalti">Khalti (Digital Wallet)</option>
                                <option value="Bank Transfer">Bank Transfer (A/C)</option>
                                <option value="Other">Other / Cheque</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Transaction Reference / ID (Optional)
                            </label>
                            <input type="text" wire:model="installmentPaymentReference" placeholder="e.g. eSewa Txn ID, Bank UTR #"
                                class="w-full rounded-xl">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Notes (Optional)
                            </label>
                            <textarea wire:model="installmentNotes" rows="2" placeholder="Payment notes"
                                class="w-full rounded-xl"></textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3.5 border-t border-slate-200/70 dark:border-white/10">
                        <button type="button" wire:click="cancelInstallmentPrompt"
                            class="px-3.5 py-2 text-xs font-medium rounded-xl text-slate-600 hover:bg-slate-500/10 dark:text-slate-300 transition cursor-pointer">
                            Cancel
                        </button>
                        <button type="button" wire:click="confirmMarkInstallmentPaid"
                            class="px-4 py-2 text-xs font-semibold rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-sm cursor-pointer">
                            Confirm &amp; Mark Paid
                        </button>
                    </div>
                </div>
            </div>
        @endif
    @endif

    {{-- MODAL 3: Direct Reserve Round Modal --}}
    @if ($reservingPeriodId)
        @php
            $resPeriod = $record->periods->firstWhere('id', $reservingPeriodId);
            $availableSeats = $record->seats()
                ->where('seat_number', '!=', 1)
                ->whereNull('won_at_period')
                ->with('user')
                ->get();
        @endphp
        @if ($resPeriod)
            <div wire:click.self="closeReserveModal" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-950/75 backdrop-blur-md">
                <div class="sp-glass-modal sp-custom-modal rounded-3xl max-w-md w-full p-5 sm:p-6 space-y-4">
                    <div class="flex items-start justify-between gap-3 pb-3.5 border-b border-slate-200/70 dark:border-white/10">
                        <div>
                            <h3 class="sp-display-title text-xl sm:text-2xl text-slate-900 dark:text-white flex items-center gap-2">
                                <svg class="w-5 h-5 text-violet-500 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                <span>Reserve Round #{{ $resPeriod->period_number }}</span>
                            </h3>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                Due Date: <strong class="font-medium text-slate-700 dark:text-slate-200">{{ $resPeriod->formatted_due_date_bs }}</strong>
                            </div>
                        </div>
                        <button type="button" wire:click="closeReserveModal" aria-label="Close reserve modal"
                            class="p-1.5 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-500/10 transition cursor-pointer">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="space-y-3.5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Member Seat to Reserve <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="reservingSeatId" class="w-full rounded-xl">
                                <option value="">-- Select Member Seat --</option>
                                @foreach ($availableSeats as $s)
                                    <option value="{{ $s->id }}">
                                        Seat #{{ $s->seat_number }} — {{ $s->user?->name ?? 'Unassigned' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Reason / Occasion
                            </label>
                            <textarea wire:model="reservingReason" rows="2" placeholder="e.g. Wedding in Magh, House renovation, Business expense" class="w-full rounded-xl"></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Reservation Status
                            </label>
                            <select wire:model="reservingStatus" class="w-full rounded-xl">
                                <option value="approved">Approved (Lock seat as reserved)</option>
                                <option value="pending">Pending Application</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3.5 border-t border-slate-200/70 dark:border-white/10">
                        <button type="button" wire:click="closeReserveModal"
                            class="px-4 py-2 text-xs font-medium rounded-xl text-slate-600 hover:bg-slate-500/10 dark:text-slate-300 transition cursor-pointer">
                            Cancel
                        </button>
                        <button type="button" wire:click="confirmReserve"
                            class="px-4 py-2 text-xs font-semibold rounded-xl bg-violet-600 hover:bg-violet-500 text-white transition inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
                            <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                            <span>Save Reservation</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif
    @endif

    {{-- MODAL 3.5: Choose Recipient Modal --}}
    @if ($declaringWinnerPeriodId)
        @php
            $decPeriod = $record->periods()->with('installments')->find($declaringWinnerPeriodId);
            $eligibleSeats = $record->seats->filter(function ($s) use ($decPeriod) {
                if (! $s->user_id) {
                    return false;
                }
                if ($decPeriod?->period_number === 1) {
                    return $s->seat_number === 1;
                }

                return $s->won_at_period === null;
            });
            $selectedWinningSeat = $eligibleSeats->firstWhere('id', $declaringWinnerSeatId);
            $previewGross = (float) ($decPeriod?->installments->sum('total_due') ?: ($record->total_seats * $record->installment_amount));
            $previewKhaja = (float) ($decPeriod?->period_number === 1 ? 0 : $record->khaja_kharcha);
            $previewDues = $selectedWinningSeat
                ? (float) ($decPeriod?->installments->where('user_id', $selectedWinningSeat->user_id)->sum('total_due') ?: $record->installment_amount)
                : 0.00;
            $previewNetPrize = max(0.00, $previewGross - $previewKhaja - $previewDues);
        @endphp
        @if ($decPeriod)
            <div wire:click.self="closeDeclareWinnerModal" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-950/75 backdrop-blur-md">
                <div class="sp-glass-modal sp-custom-modal rounded-3xl max-w-md w-full p-5 sm:p-6 space-y-4">
                    <div class="flex items-start justify-between gap-3 pb-3.5 border-b border-slate-200/70 dark:border-white/10">
                        <div>
                            <h3 class="sp-display-title text-xl sm:text-2xl text-slate-900 dark:text-white flex items-center gap-2">
                                <svg class="w-5 h-5 text-amber-500 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>
                                <span>Choose Recipient · Round #{{ $decPeriod->period_number }}</span>
                            </h3>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                Due Date: <strong class="font-medium text-slate-700 dark:text-slate-200">{{ $decPeriod->formatted_due_date_bs }}</strong>
                            </div>
                        </div>
                        <button type="button" wire:click="closeDeclareWinnerModal" aria-label="Close choose recipient modal"
                            class="p-1.5 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-500/10 transition cursor-pointer">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="space-y-3.5">
                        @if ($decPeriod->period_number === 1)
                            <div class="sp-metric-amber p-3.5 rounded-2xl text-xs text-amber-800 dark:text-amber-300">
                                Round #1 is reserved for the Organizer (Seat #1 - {{ $record->organizer?->name }}).
                            </div>
                        @else
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                    Select Recipient Seat <span class="text-rose-500">*</span>
                                </label>
                                <select wire:model.live="declaringWinnerSeatId" class="w-full rounded-xl">
                                    <option value="">-- Choose Recipient Seat --</option>
                                    @foreach ($eligibleSeats as $s)
                                        <option value="{{ $s->id }}">
                                            Seat #{{ $s->seat_number }} — {{ $s->user?->name ?? 'Unassigned' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        {{-- Calculation Breakdown Preview --}}
                        <div class="sp-glass-surface p-4 space-y-2 text-xs">
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 pb-1.5 border-b border-slate-200/70 dark:border-white/10">
                                Payout Breakdown Preview
                            </div>
                            <div class="flex justify-between text-slate-600 dark:text-slate-300">
                                <span>Gross Pool</span>
                                <span class="sp-amount-thin text-sm text-slate-900 dark:text-white"><span class="sp-currency">Rs.</span>{{ number_format($previewGross, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-rose-600 dark:text-rose-400">
                                <span>Maslanda Deposit</span>
                                <span class="sp-amount-thin text-sm"><span class="sp-currency">-Rs.</span>{{ number_format($previewKhaja, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-amber-600 dark:text-amber-400">
                                <span>Recipient Seat Dues (Auto-Settled)</span>
                                <span class="sp-amount-thin text-sm"><span class="sp-currency">-Rs.</span>{{ number_format($previewDues, 2) }}</span>
                            </div>
                            <div class="flex items-baseline justify-between pt-2 border-t border-slate-200/70 dark:border-white/10 text-emerald-600 dark:text-emerald-400">
                                <span class="font-semibold">Net Disbursement</span>
                                <span class="sp-kpi-compact"><span class="sp-currency">Rs.</span>{{ number_format($previewNetPrize, 2) }}</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Notes (Optional)
                            </label>
                            <textarea wire:model="declaringWinnerNotes" rows="2" placeholder="e.g. Unanimous choice, turn selection, or approved reservation." class="w-full rounded-xl"></textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3.5 border-t border-slate-200/70 dark:border-white/10">
                        <button type="button" wire:click="closeDeclareWinnerModal"
                            class="px-4 py-2 text-xs font-medium rounded-xl text-slate-600 hover:bg-slate-500/10 dark:text-slate-300 transition cursor-pointer">
                            Cancel
                        </button>
                        <button type="button" wire:click="confirmDeclareWinner"
                            class="px-4 py-2 text-xs font-semibold rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 transition inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
                            <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            <span>Confirm Recipient</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif
    @endif

    {{-- MODAL 4: Round Audit & Validation Modal --}}
    @if ($validatingPeriodId)
        @php
            $valPeriod = $record->periods()->with('installments')->find($validatingPeriodId);
            $totalSeatsCount = $valPeriod?->installments->count() ?? 0;
            $paidSeatsCount = $valPeriod?->installments->where('status', 'paid')->count() ?? 0;
            $unpaidInstallments = $valPeriod?->installments->where('status', '!=', 'paid') ?? collect();
            $targetPool = max(0.00, (float) $valPeriod?->gross_pool_amount - (float) $valPeriod?->winner_dues_deducted);
            $collectedAmount = (float) $valPeriod?->total_collected_amount;
            $pendingCollection = max(0.00, $targetPool - $collectedAmount);
            $isWinnerDeclared = (bool) $valPeriod?->winning_seat_id;
            $winnerBalanceRemaining = (float) $valPeriod?->winner_balance_remaining;
        @endphp
        @if ($valPeriod)
            <div wire:click.self="closeValidateRound" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-950/75 backdrop-blur-md">
                <div class="sp-glass-modal sp-custom-modal rounded-3xl max-w-lg w-full p-5 sm:p-6 space-y-4 max-h-[92dvh] overflow-y-auto">
                    {{-- Modal Header --}}
                    <div class="flex items-start justify-between gap-3 pb-3.5 border-b border-slate-200/70 dark:border-white/10">
                        <div>
                            <h3 class="sp-display-title text-xl sm:text-2xl text-slate-900 dark:text-white flex items-center gap-2">
                                <svg class="w-5 h-5 text-sky-500 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                                <span>Audit &amp; Validate · Round #{{ $valPeriod->period_number }}</span>
                            </h3>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                Due: <strong class="font-medium text-slate-700 dark:text-slate-200">{{ $valPeriod->formatted_due_date_bs }}</strong>
                                ({{ $valPeriod->due_date ? $valPeriod->due_date->format('M d, Y') . ' AD' : '-' }})
                            </div>
                        </div>
                        <button type="button" wire:click="closeValidateRound" aria-label="Close validation modal"
                            class="p-1.5 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-500/10 transition cursor-pointer">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    {{-- Validation Status Badge --}}
                    @if ($valPeriod->is_validated)
                        <div class="sp-metric-emerald p-3.5 rounded-2xl text-xs text-emerald-800 dark:text-emerald-300">
                            <div class="font-semibold flex items-center gap-1.5">
                                <svg class="w-4 h-4 shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.25" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                <span>Officially Validated</span>
                            </div>
                            <div class="mt-0.5 text-[11px] text-emerald-700/80 dark:text-emerald-300/80">
                                @if ($valPeriod->validator)
                                    <span>Validated by <strong>{{ $valPeriod->validator->name }}</strong></span>
                                @endif
                                @if ($valPeriod->validated_at)
                                    <span> on {{ $valPeriod->validated_at->format('M d, Y · h:i A') }}</span>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Checklist Section 1: Member Collections --}}
                    <div class="sp-glass-surface p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-amber-500/15 text-[11px] font-bold text-amber-600 dark:text-amber-400">1</span>
                                <span>Member Collections Reconciliation</span>
                            </span>
                            @if ($pendingCollection <= 0.01 && $paidSeatsCount >= $totalSeatsCount && $totalSeatsCount > 0)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/25 shrink-0">
                                    100% Collected
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/25 shrink-0">
                                    Pending Balance
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 text-xs pt-1">
                            <div><span class="text-slate-500 dark:text-slate-400 block">Collected</span><span class="sp-amount-medium text-base text-emerald-600 dark:text-emerald-400"><span class="sp-currency">Rs.</span>{{ number_format($collectedAmount, 2) }}</span></div>
                            <div><span class="text-slate-500 dark:text-slate-400 block">Target Pool</span><span class="sp-amount-medium text-base text-slate-900 dark:text-white"><span class="sp-currency">Rs.</span>{{ number_format($targetPool, 2) }}</span></div>
                            <div><span class="text-slate-500 dark:text-slate-400 block">Seats Paid</span><span class="sp-amount-medium text-base text-slate-900 dark:text-white">{{ $paidSeatsCount }} / {{ $totalSeatsCount }}</span></div>
                            <div><span class="text-slate-500 dark:text-slate-400 block">Pending Amount</span><span class="sp-amount-medium text-base text-rose-500 dark:text-rose-400"><span class="sp-currency">Rs.</span>{{ number_format($pendingCollection, 2) }}</span></div>
                        </div>

                        @if ($unpaidInstallments->count() > 0)
                            <div class="mt-2 pt-2.5 border-t border-slate-200/70 dark:border-white/10 text-[11px]">
                                <div class="font-semibold text-rose-500 mb-1.5">Unpaid Member Seats:</div>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($unpaidInstallments as $ui)
                                        <span class="px-2 py-0.5 rounded-lg bg-rose-500/10 border border-rose-500/20 text-rose-600 dark:text-rose-400 font-medium">
                                            Seat #{{ $ui->seat?->seat_number }}: {{ $ui->user?->name ?? 'Unassigned' }} (Rs. {{ number_format((float) $ui->total_due, 0) }})
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Checklist Section 2: Winner & Prize Payout --}}
                    <div class="sp-glass-surface p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-amber-500/15 text-[11px] font-bold text-amber-600 dark:text-amber-400">2</span>
                                <span>Recipient Payout Reconciliation</span>
                            </span>
                            @if ($isWinnerDeclared && $winnerBalanceRemaining <= 0.01)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/25 shrink-0">
                                    Payout Settled
                                </span>
                            @elseif ($isWinnerDeclared)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/25 shrink-0">
                                    Partial Payout
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-500/12 text-slate-500 dark:text-slate-400 border border-slate-500/20 shrink-0">
                                    Recipient Pending
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 text-xs pt-1">
                            <div class="col-span-2">
                                <span class="text-slate-500 dark:text-slate-400">Recipient:</span>
                                <strong class="text-slate-900 dark:text-white ml-1">
                                    @if ($valPeriod->winnerUser)
                                        {{ $valPeriod->winnerUser->name }} (Seat #{{ $valPeriod->winningSeat?->seat_number }})
                                    @elseif ($valPeriod->period_number === 1)
                                        {{ $record->organizer?->name ?? 'Organizer' }} (Seat #1 · Reserved)
                                    @else
                                        <span class="text-slate-400 italic font-normal">Not declared yet</span>
                                    @endif
                                </strong>
                            </div>
                            <div><span class="text-slate-500 dark:text-slate-400 block">Net Disbursement</span><span class="sp-amount-medium text-base text-emerald-600 dark:text-emerald-400"><span class="sp-currency">Rs.</span>{{ number_format((float) $valPeriod->net_payout_amount, 2) }}</span></div>
                            <div><span class="text-slate-500 dark:text-slate-400 block">Paid to Recipient</span><span class="sp-amount-medium text-base text-slate-900 dark:text-white"><span class="sp-currency">Rs.</span>{{ number_format((float) $valPeriod->paid_amount, 2) }}</span></div>
                            @if ($winnerBalanceRemaining > 0)
                                <div class="col-span-2"><span class="text-slate-500 dark:text-slate-400">Remaining Balance:</span> <span class="sp-amount-medium text-base text-rose-500 dark:text-rose-400 ml-1"><span class="sp-currency">Rs.</span>{{ number_format($winnerBalanceRemaining, 2) }}</span></div>
                            @endif
                        </div>
                    </div>

                    {{-- Validation Notes Input --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Reconciliation &amp; Validation Notes (Optional)
                        </label>
                        <textarea wire:model="validationNotes" rows="2" placeholder="e.g. Verified bank receipts and signed vouchers by organizer." class="w-full rounded-xl"></textarea>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-between gap-2 pt-3.5 border-t border-slate-200/70 dark:border-white/10">
                        <div>
                            @if ($valPeriod->is_validated)
                                <button type="button" wire:click="toggleRevokeValidation({{ $valPeriod->id }})"
                                    class="px-3 py-2 text-xs font-medium rounded-xl text-rose-600 hover:bg-rose-500/10 dark:text-rose-400 transition cursor-pointer">
                                    Revoke Validation
                                </button>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button" wire:click="closeValidateRound"
                                class="px-4 py-2 text-xs font-medium rounded-xl text-slate-600 hover:bg-slate-500/10 dark:text-slate-300 transition cursor-pointer">
                                Close
                            </button>
                            <button type="button" wire:click="confirmValidateRound"
                                class="px-4 py-2 text-xs font-semibold rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white transition inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
                                <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.25" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                <span>{{ $valPeriod->is_validated ? 'Update Validation' : 'Confirm & Validate' }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
</x-filament-panels::page>
