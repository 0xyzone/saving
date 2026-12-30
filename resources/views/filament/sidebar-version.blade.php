<div class="px-4 py-3 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 border-t border-slate-200/70 dark:border-white/10">
    <span class="font-medium text-slate-400">Release</span>
    <a href="{{ url('/changelog') }}" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full font-mono text-[11px] font-medium bg-amber-500/12 text-amber-700 dark:text-amber-300 border border-amber-500/25 backdrop-blur-sm hover:bg-amber-500/20 hover:border-amber-500/40 transition">
        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
        <span>v{{ \App\Services\ChangelogService::getCurrentVersion() }}</span>
    </a>
</div>
