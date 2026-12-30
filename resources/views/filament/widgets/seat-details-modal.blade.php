<div class="space-y-6">
    {{-- Scheme Summary --}}
    <div class="sp-glass-surface grid grid-cols-1 gap-4 p-4 sm:p-5 sm:grid-cols-3">
        <div>
            <p class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Organizer</p>
            <p class="mt-1.5 sp-display-title text-lg text-slate-900 dark:text-white">
                {{ $seat->scheme?->organizer?->name ?? 'N/A' }}
            </p>
        </div>
        <div>
            <p class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Installment / Seat</p>
            <p class="mt-1.5 sp-amount-thin text-xl text-slate-900 dark:text-white">
                <span class="sp-currency">Rs.</span>{{ number_format((float) $seat->scheme?->installment_amount, 2) }}
            </p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">{{ ucfirst($seat->scheme?->frequency ?? 'monthly') }}</p>
        </div>
        <div>
            <p class="text-[11px] font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">Current Running Period</p>
            <p class="mt-1.5 sp-display-title text-xl text-amber-600 dark:text-amber-400">
                Period {{ $seat->scheme?->current_period }} <span class="opacity-50">/</span> {{ $seat->scheme?->total_periods }}
            </p>
            @if ($currentPeriod)
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Due: {{ $currentPeriod->formatted_due_date_bs }}
                    @if ($currentPeriod->due_date)
                        ({{ $currentPeriod->due_date->format('M d, Y') }})
                    @endif
                </p>
            @endif
        </div>
    </div>

    {{-- Current Period Payment Highlight --}}
    <div class="sp-glass-surface p-4 sm:p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h4 class="sp-display-title text-lg text-slate-900 dark:text-white">Current Period Payment Status</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Seat #{{ $seat->seat_number }}
                    @if ($seat->won_at_period)
                        &middot; Won at Round #{{ $seat->won_at_period }}
                    @endif
                </p>
            </div>
            @if ($currentInstallment)
                <span @class([
                    'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium border',
                    'bg-emerald-500/12 text-emerald-700 dark:text-emerald-300 border-emerald-500/25' => $currentInstallment->status === 'paid',
                    'bg-amber-500/12 text-amber-700 dark:text-amber-300 border-amber-500/25' => $currentInstallment->status === 'pending',
                    'bg-sky-500/12 text-sky-700 dark:text-sky-300 border-sky-500/25' => $currentInstallment->status === 'waived',
                ])>
                    <span>{{ ucfirst($currentInstallment->status) }}</span>
                    <span>&mdash;</span>
                    <span class="sp-amount-medium">Rs. {{ number_format((float) $currentInstallment->total_due, 2) }}</span>
                </span>
            @else
                <span class="inline-flex items-center rounded-full bg-slate-500/10 border border-slate-500/20 px-3 py-1 text-xs font-medium text-slate-600 dark:text-slate-400">
                    Not Yet Generated
                </span>
            @endif
        </div>
    </div>

    {{-- Installment History for This Seat --}}
    <div>
        <h4 class="mb-3 sp-display-title text-lg text-slate-900 dark:text-white">Seat Installment Ledger</h4>
        @php
            $installments = $seat->installments->sortByDesc(fn ($inst) => $inst->period?->period_number ?? 0);
            $pendingRequestInstallmentIds = $seat->settlementRequests
                ->where('status', \App\Models\InstallmentSettlementRequest::STATUS_PENDING)
                ->pluck('scheme_installment_id')
                ->map(fn ($id): int => (int) $id)
                ->all();
        @endphp

        @if ($installments->isEmpty())
            <p class="rounded-2xl border border-dashed border-slate-300/80 p-5 text-center text-sm text-slate-500 dark:border-white/10 dark:text-slate-400">
                No installments have been generated for this seat yet.
            </p>
        @else
            <div class="sp-glass-surface overflow-x-auto rounded-2xl">
                <table class="w-full divide-y divide-slate-200/70 text-left text-sm dark:divide-white/10">
                    <thead class="bg-slate-500/5 text-[11px] font-semibold tracking-wider uppercase text-slate-500 dark:bg-white/[0.03] dark:text-slate-400">
                        <tr>
                            <th class="px-4 py-3 whitespace-nowrap">Period</th>
                            <th class="px-4 py-3 whitespace-nowrap">Due Date (BS)</th>
                            <th class="px-4 py-3 whitespace-nowrap">Amount</th>
                            <th class="px-4 py-3 whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 whitespace-nowrap">Paid On</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/60 dark:divide-white/[0.06]">
                        @foreach ($installments as $inst)
                            <tr class="hover:bg-slate-500/[0.04] dark:hover:bg-white/[0.03] transition-colors">
                                <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white whitespace-nowrap">
                                    Period #{{ $inst->period?->period_number ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    {{ $inst->period?->formatted_due_date_bs ?? '-' }}
                                </td>
                                <td class="px-4 py-3 sp-amount-medium text-[15px] text-slate-900 dark:text-white whitespace-nowrap">
                                    Rs. {{ number_format((float) $inst->total_due, 2) }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span @class([
                                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium border',
                                            'bg-emerald-500/12 text-emerald-700 dark:text-emerald-300 border-emerald-500/25' => $inst->status === 'paid',
                                            'bg-amber-500/12 text-amber-700 dark:text-amber-300 border-amber-500/25' => $inst->status === 'pending',
                                            'bg-sky-500/12 text-sky-700 dark:text-sky-300 border-sky-500/25' => $inst->status === 'waived',
                                        ])>
                                            {{ ucfirst($inst->status) }}
                                        </span>
                                        @if (in_array((int) $inst->id, $pendingRequestInstallmentIds, true))
                                            <span class="inline-flex items-center rounded-full bg-amber-500/15 border border-amber-500/25 px-2 py-0.5 text-[11px] font-medium text-amber-700 dark:text-amber-300">
                                                Under Review
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                    @if ($inst->paid_at)
                                        <div class="font-medium text-slate-800 dark:text-slate-200">
                                            {{ \App\Services\NepaliDateService::formatBs($inst->paid_at) }}
                                        </div>
                                        <div class="text-xs text-slate-400">
                                            {{ $inst->paid_at->format('M d, Y') }} AD
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Settlement Applications History --}}
    @if ($seat->settlementRequests->isNotEmpty())
        <div>
            <h4 class="mb-3 sp-display-title text-lg text-slate-900 dark:text-white">Settlement Applications</h4>
            <div class="sp-glass-surface overflow-x-auto rounded-2xl">
                <table class="w-full divide-y divide-slate-200/70 text-left text-sm dark:divide-white/10">
                    <thead class="bg-slate-500/5 text-[11px] font-semibold tracking-wider uppercase text-slate-500 dark:bg-white/[0.03] dark:text-slate-400">
                        <tr>
                            <th class="px-4 py-3 whitespace-nowrap">Round</th>
                            <th class="px-4 py-3 whitespace-nowrap">Payment Date (BS)</th>
                            <th class="px-4 py-3 whitespace-nowrap">Amount</th>
                            <th class="px-4 py-3 whitespace-nowrap">Method</th>
                            <th class="px-4 py-3 whitespace-nowrap">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/60 dark:divide-white/[0.06]">
                        @foreach ($seat->settlementRequests->sortByDesc('id') as $req)
                            <tr class="hover:bg-slate-500/[0.04] dark:hover:bg-white/[0.03] transition-colors">
                                <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white whitespace-nowrap">
                                    Round #{{ $req->period?->period_number ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    <div>{{ $req->formatted_payment_date_bs }}</div>
                                    <div class="text-xs text-slate-400">{{ $req->payment_date?->format('M d, Y') }} AD</div>
                                </td>
                                <td class="px-4 py-3 sp-amount-medium text-[15px] text-slate-900 dark:text-white whitespace-nowrap">
                                    Rs. {{ number_format((float) $req->amount, 2) }}
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                                    <div>{{ $req->payment_method }}</div>
                                    @if ($req->reference_id)
                                        <div class="text-xs text-slate-400 font-mono">Ref: {{ $req->reference_id }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium border',
                                        'bg-amber-500/12 text-amber-700 dark:text-amber-300 border-amber-500/25' => $req->status === 'pending',
                                        'bg-emerald-500/12 text-emerald-700 dark:text-emerald-300 border-emerald-500/25' => $req->status === 'approved',
                                        'bg-rose-500/12 text-rose-700 dark:text-rose-300 border-rose-500/25' => $req->status === 'rejected',
                                    ])>
                                        {{ $req->status === 'pending' ? 'Submitted for Review' : ucfirst($req->status) }}
                                    </span>
                                    @if ($req->reviewer_notes)
                                        <div class="mt-1 text-xs text-slate-400">{{ $req->reviewer_notes }}</div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
