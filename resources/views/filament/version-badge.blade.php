<div class="text-center py-2 text-xs text-slate-500 dark:text-slate-400">
    <a href="{{ url('/changelog') }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-mono text-xs font-medium bg-amber-500/12 text-amber-700 dark:text-amber-300 border border-amber-500/25 backdrop-blur-sm hover:bg-amber-500/20 transition">
        <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span>
        <span>v{{ \App\Services\ChangelogService::getCurrentVersion() }}</span>
    </a>
</div>
