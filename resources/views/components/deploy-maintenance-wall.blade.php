@php
    $standalonePolling = (bool) ($standalonePolling ?? false);
    $initialStatus = \App\Console\Commands\DeployMaintenanceCommand::currentStatus();
    $initialPhase = $initialStatus['phase'];
    $initialActive = (bool) $initialStatus['active'];
    $initialCountdownActive = $initialPhase === 'countdown';
    $initialCountdownSeconds = (int) ($initialStatus['countdown_seconds'] ?? 10);
    $initialRemainingSeconds = (int) ($initialStatus['remaining_seconds'] ?? 0);
    $initialRemainingMs = (int) ($initialStatus['remaining_ms'] ?? 0);
    $initialMessage = $initialStatus['message']
        ?? ($initialCountdownActive
            ? 'Please save any unsaved changes.'
            : 'Deploying a new update to Saving Portal. Please wait...');
@endphp

<style>
    [x-cloak] { display: none !important; }
    @media print {
        #saving-deploy-countdown-pill,
        #saving-deploy-maintenance-wall {
            display: none !important;
        }
    }
</style>

<div
    x-data="{
        phase: @js($initialPhase),
        active: @js($initialActive),
        countdownActive: @js($initialCountdownActive),
        reloading: false,
        collapsed: false,
        standalonePolling: @js($standalonePolling),
        message: @js($initialMessage),
        countdownSeconds: @js($initialCountdownSeconds),
        remainingSeconds: @js($initialRemainingSeconds),
        deadlineMs: @js($initialCountdownActive ? true : false) ? (Date.now() + @js($initialRemainingMs)) : 0,
        progressPercent: @js($initialCountdownActive && $initialCountdownSeconds > 0 ? min(100, max(0, round(($initialRemainingMs / ($initialCountdownSeconds * 1000)) * 100))) : 100),
        echoAttached: false,
        tickTimer: null,
        activePollTimer: null,
        idlePollTimer: null,
        isFetchingStatus: false,
        _visibilityBound: false,
        init() {
            window.__savingDeployWallComponent = this;
            this.bindEcho();

            if (this.countdownActive) {
                this.startTick();
                this.startActivePoll(1500);
            } else if (this.active) {
                this.startActivePoll(2000);
            } else if (this.standalonePolling) {
                this.startIdlePoll();
            }

            if (!this._visibilityBound) {
                this._visibilityBound = true;
                document.addEventListener('visibilitychange', () => {
                    if (document.visibilityState === 'visible') {
                        if (this.countdownActive) {
                            this.updateCountdownTick();
                        }
                        if (this.standalonePolling || !this.echoAttached || this.countdownActive || this.active) {
                            this.fetchStatus();
                        }
                    }
                });
            }
        },
        destroy() {
            this.stopTick();
            this.stopActivePoll();
            this.stopIdlePoll();
        },
        applyStatus(data) {
            if (!data || typeof data !== 'object') return;

            if (data.active || data.phase === 'maintenance') {
                this.stopTick();
                this.stopIdlePoll();
                this.countdownActive = false;
                this.reloading = false;
                this.phase = 'maintenance';
                this.message = data.message || 'Deploying a new update to Saving Portal. Please wait...';
                this.active = true;
                this.startActivePoll(2000);
                return;
            }

            if (data.phase === 'countdown') {
                if (this.active || this.reloading) return;

                const total = Math.max(1, Number(data.countdown_seconds || this.countdownSeconds || 10));
                const remMs = typeof data.remaining_ms === 'number'
                    ? data.remaining_ms
                    : (Number(data.remaining_seconds ?? total) * 1000);
                const newDeadline = Date.now() + Math.max(0, remMs);

                if (!this.countdownActive) {
                    this.collapsed = false;
                }

                this.phase = 'countdown';
                this.countdownSeconds = total;
                this.message = data.message || 'Please save any unsaved changes.';

                if (!this.deadlineMs || Math.abs(newDeadline - this.deadlineMs) > 1200) {
                    this.deadlineMs = newDeadline;
                }

                this.countdownActive = true;
                this.updateCountdownTick();
                this.startTick();
                this.stopIdlePoll();
                this.startActivePoll(1500);
                return;
            }

            if (!data.active && (!data.phase || data.phase === 'off')) {
                if (this.active) {
                    this.stopTick();
                    this.stopActivePoll();
                    this.stopIdlePoll();
                    this.countdownActive = false;
                    this.phase = 'off';
                    this.reloading = true;
                    this.message = 'Update complete! Reloading...';
                    setTimeout(() => window.location.reload(), 700);
                } else if (this.countdownActive) {
                    this.stopTick();
                    this.stopActivePoll();
                    this.countdownActive = false;
                    this.phase = 'off';
                    this.deadlineMs = 0;
                    this.remainingSeconds = 0;
                    if (this.standalonePolling || !this.echoAttached) {
                        this.startIdlePoll();
                    }
                }
            }
        },
        updateCountdownTick() {
            if (!this.countdownActive || !this.deadlineMs) return;
            const totalMs = Math.max(1000, Number(this.countdownSeconds || 10) * 1000);
            const leftMs = Math.max(0, this.deadlineMs - Date.now());
            this.remainingSeconds = Math.max(0, Math.ceil(leftMs / 1000));
            this.progressPercent = Math.min(100, Math.max(0, (leftMs / totalMs) * 100));
        },
        startTick() {
            if (this.tickTimer) return;
            this.tickTimer = setInterval(() => {
                this.updateCountdownTick();
            }, 200);
        },
        stopTick() {
            if (this.tickTimer) {
                clearInterval(this.tickTimer);
                this.tickTimer = null;
            }
        },
        formattedCountdown() {
            const total = Math.max(0, Number(this.remainingSeconds || 0));
            const mins = Math.floor(total / 60);
            const secs = total % 60;
            return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
        },
        async fetchStatus() {
            if (this.isFetchingStatus) return;
            this.isFetchingStatus = true;
            try {
                const res = await fetch('/deploy-maintenance-status', {
                    headers: { 'Accept': 'application/json' },
                    cache: 'no-store',
                });
                if (!res.ok) return;
                const data = await res.json();
                this.applyStatus(data);
            } catch (_) {
                // Server may be mid-optimize; keep waiting
            } finally {
                this.isFetchingStatus = false;
            }
        },
        startActivePoll(intervalMs = 2000) {
            if (this.activePollTimer && this._activePollMs === intervalMs) return;
            this.stopActivePoll();
            this._activePollMs = intervalMs;
            this.activePollTimer = setInterval(() => {
                if (!this.active && !this.countdownActive) {
                    this.stopActivePoll();
                    return;
                }
                this.fetchStatus();
            }, intervalMs);
        },
        stopActivePoll() {
            if (this.activePollTimer) {
                clearInterval(this.activePollTimer);
                this.activePollTimer = null;
                this._activePollMs = null;
            }
        },
        startIdlePoll() {
            if (this.idlePollTimer) return;
            this.idlePollTimer = setInterval(() => {
                if (this.active || this.countdownActive || this.reloading) return;
                if (document.visibilityState !== 'visible') return;
                this.fetchStatus();
            }, 3000);
        },
        stopIdlePoll() {
            if (this.idlePollTimer) {
                clearInterval(this.idlePollTimer);
                this.idlePollTimer = null;
            }
        },
        bindEcho() {
            const registerDebugHelper = () => {
                if (window.savingWsStatus) return;
                window.savingWsStatus = () => {
                    const echo = window.Echo;
                    const conn = echo?.connector?.pusher?.connection;
                    const opts = echo?.options ?? {};
                    const channels = echo?.connector?.channels ?? {};

                    return {
                        connected: conn?.state === 'connected',
                        state: conn?.state ?? 'uninitialized',
                        socketId: typeof echo?.socketId === 'function' ? (echo.socketId() ?? null) : null,
                        host: opts.wsHost ?? null,
                        port: (opts.forceTLS ? opts.wssPort : opts.wsPort) ?? null,
                        forceTLS: Boolean(opts.forceTLS),
                        channels: Object.keys(channels),
                        maintenanceSubscribed: Boolean(channels['system.maintenance']?.subscription?.subscribed),
                        pollingFallback: Boolean(window.__savingDeployWallComponent?.idlePollTimer),
                    };
                };
            };

            registerDebugHelper();

            const logSubscribedOnce = () => {
                if (window.__savingWsLoggedSubscribed) return;
                window.__savingWsLoggedSubscribed = true;

                const status = window.savingWsStatus();
                const scheme = status.forceTLS ? 'wss' : 'ws';
                const endpoint = status.host ? `${scheme}://${status.host}${status.port ? ':' + status.port : ''}` : scheme;
                console.info(
                    `%c[Saving WS]%c Connected (${endpoint}, socket ${status.socketId ?? 'pending'}) · Subscribed: system.maintenance`,
                    'color:#f59e0b;font-weight:700',
                    'color:inherit',
                );
            };

            const attach = () => {
                if (!window.Echo) return false;
                this.echoAttached = true;
                if (!this.standalonePolling) {
                    this.stopIdlePoll();
                }
                if (!window.__savingDeployEchoBound) {
                    window.__savingDeployEchoBound = true;

                    const conn = window.Echo.connector?.pusher?.connection;
                    if (conn && !window.__savingWsConnBound) {
                        window.__savingWsConnBound = true;

                        conn.bind('connected', () => {
                            if (!window.__savingDeployWallComponent?.standalonePolling) {
                                window.__savingDeployWallComponent?.stopIdlePoll();
                            }
                            if (window.__savingWsHadIssue) {
                                window.__savingWsHadIssue = false;
                                const status = window.savingWsStatus();
                                console.info(`%c[Saving WS]%c Reconnected (socket ${status.socketId ?? 'pending'})`, 'color:#10b981;font-weight:700', 'color:inherit');
                            }
                            if (window.Echo?.connector?.channels?.['system.maintenance']?.subscription?.subscribed) {
                                logSubscribedOnce();
                            }
                        });

                        conn.bind('unavailable', () => {
                            window.__savingWsHadIssue = true;
                            console.warn('[Saving WS] Connection unavailable — using HTTP status polling fallback.');
                            const comp = window.__savingDeployWallComponent;
                            if (comp && !comp.active && !comp.countdownActive && !comp.reloading) {
                                comp.startIdlePoll();
                            }
                        });

                        conn.bind('failed', () => {
                            window.__savingWsHadIssue = true;
                            console.error('[Saving WS] Connection failed — using HTTP status polling fallback.');
                            const comp = window.__savingDeployWallComponent;
                            if (comp && !comp.active && !comp.countdownActive && !comp.reloading) {
                                comp.startIdlePoll();
                            }
                        });

                        conn.bind('error', (err) => {
                            const comp = window.__savingDeployWallComponent;
                            if (comp?.active || comp?.reloading) return;
                            console.error('[Saving WS] Connection error:', err);
                        });
                    }

                    const channel = window.Echo.channel('system.maintenance')
                        .listen('.DeployMaintenanceUpdated', (e) => {
                            window.__savingDeployWallComponent?.applyStatus(e);
                        });

                    if (typeof channel.subscribed === 'function') {
                        channel.subscribed(() => logSubscribedOnce());
                    }

                    if (typeof channel.error === 'function') {
                        channel.error((err) => {
                            console.error('[Saving WS] Subscription error on system.maintenance:', err);
                        });
                    }

                    if (channel.subscription?.subscribed) {
                        logSubscribedOnce();
                    }
                }
                return true;
            };

            if (!attach()) {
                window.addEventListener('EchoLoaded', () => attach(), { once: true });

                if (!this.active && !this.countdownActive) {
                    this.startIdlePoll();
                }
                let attempts = 0;
                const maxAttempts = this.standalonePolling ? 6 : 20;
                const timer = setInterval(() => {
                    attempts++;
                    if (attach()) {
                        clearInterval(timer);
                    } else if (attempts >= maxAttempts) {
                        clearInterval(timer);
                        if (!this.standalonePolling && !window.__savingWsEchoMissingLogged) {
                            window.__savingWsEchoMissingLogged = true;
                            console.warn('[Saving WS] Laravel Echo not initialized — using HTTP status polling fallback.');
                        }
                    }
                }, 500);
            }
        }
    }"
>
    {{-- Pre-Deployment Top-Center Floating Countdown Pill (Non-blocking & Non-dismissible, Collapsible) --}}
    <div
        id="saving-deploy-countdown-pill"
        x-cloak
        x-show="countdownActive && !active && !reloading"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
        role="status"
        aria-live="polite"
        class="pointer-events-none fixed left-1/2 top-3 z-[99990] flex w-[calc(100vw-1.5rem)] max-w-md -translate-x-1/2 justify-center sm:w-auto sm:max-w-xl"
    >
        {{-- Expanded Pill --}}
        <div
            x-show="!collapsed"
            class="pointer-events-auto relative w-full overflow-hidden rounded-2xl border border-amber-500/40 bg-white/95 text-slate-900 shadow-2xl shadow-slate-900/15 backdrop-blur-xl sm:w-auto dark:border-amber-500/40 dark:bg-slate-900/95 dark:text-white dark:shadow-black/50"
        >
            <div class="flex items-center justify-between gap-3 px-4 py-2.5">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="relative flex h-2.5 w-2.5 shrink-0">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-75"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                    </span>

                    <span
                        class="inline-flex shrink-0 items-center rounded-lg bg-amber-500/15 px-2 py-0.5 font-mono text-xs font-bold tabular-nums text-amber-700 ring-1 ring-inset ring-amber-500/30 dark:bg-amber-500/20 dark:text-amber-300 dark:ring-amber-400/30"
                        x-text="formattedCountdown()"
                    ></span>

                    <div class="min-w-0">
                        <p class="text-xs font-bold leading-tight tracking-tight text-slate-900 dark:text-white">
                            <span x-text="remainingSeconds > 0 ? 'Update starting soon' : 'Starting update now...'"></span>
                        </p>
                        <p class="text-[11px] leading-snug text-slate-600 dark:text-slate-300" x-text="message"></p>
                    </div>
                </div>

                <button
                    type="button"
                    @click="collapsed = true"
                    title="Minimize update timer"
                    aria-label="Minimize update timer"
                    class="inline-flex h-7 w-7 shrink-0 cursor-pointer items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 dark:text-slate-400 dark:hover:bg-white/10 dark:hover:text-white"
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M14.77 12.79a.75.75 0 01-1.06-.02L10 8.832 6.29 12.77a.75.75 0 11-1.08-1.04l4.25-4.5a.75.75 0 011.08 0l4.25 4.5a.75.75 0 01-.02 1.06z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>

            <div class="h-0.5 w-full bg-slate-200/80 dark:bg-white/10">
                <div
                    class="h-full bg-gradient-to-r from-amber-400 via-amber-500 to-orange-500 transition-[width] duration-200 ease-linear"
                    :style="`width: ${progressPercent}%`"
                ></div>
            </div>
        </div>

        {{-- Collapsed Compact Pill --}}
        <button
            x-show="collapsed"
            x-cloak
            type="button"
            @click="collapsed = false"
            title="Expand update countdown notice"
            aria-label="Expand update countdown notice"
            class="pointer-events-auto inline-flex cursor-pointer items-center gap-2 rounded-full border border-amber-500/45 bg-white/95 px-3.5 py-1.5 text-xs font-semibold text-slate-900 shadow-lg shadow-slate-900/15 backdrop-blur-xl transition hover:border-amber-500 dark:border-amber-500/45 dark:bg-slate-900/95 dark:text-white dark:shadow-black/50"
        >
            <span class="relative flex h-2 w-2 shrink-0">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-75"></span>
                <span class="relative inline-flex h-2 w-2 rounded-full bg-amber-500"></span>
            </span>
            <span class="text-[11px] font-semibold text-slate-700 dark:text-slate-200">
                <span x-text="remainingSeconds > 0 ? 'Update in' : 'Updating'"></span>
            </span>
            <span
                x-show="remainingSeconds > 0"
                class="font-mono text-xs font-bold tabular-nums text-amber-600 dark:text-amber-400"
                x-text="formattedCountdown()"
            ></span>
            <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
            </svg>
        </button>
    </div>

    {{-- Full-Screen Blocking Maintenance Wall (Activated Once Deployment Starts) --}}
    <div
        id="saving-deploy-maintenance-wall"
        x-cloak
        x-show="active || reloading"
        x-transition.opacity.duration.200ms
        role="dialog"
        aria-modal="true"
        aria-live="assertive"
        class="fixed inset-0 z-[99999] flex items-center justify-center bg-slate-950/85 p-6 backdrop-blur-xl select-none"
    >
        <div class="relative w-full max-w-md overflow-hidden rounded-3xl border border-white/15 bg-slate-900/90 p-8 text-center shadow-2xl ring-1 ring-amber-500/20">
            <div class="pointer-events-none absolute -right-12 -top-12 h-36 w-36 rounded-full bg-amber-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-12 -left-12 h-36 w-36 rounded-full bg-orange-500/15 blur-3xl"></div>

            <div class="relative mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl border border-amber-500/30 bg-amber-500/15 text-amber-400 shadow-lg shadow-amber-500/20">
                <svg x-show="!reloading" class="h-8 w-8 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                </svg>
                <svg x-show="reloading" x-cloak class="h-8 w-8 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-amber-400">
                <span x-text="reloading ? 'Deployment Complete' : 'Under Maintenance'"></span>
            </p>

            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-white">
                <span x-text="reloading ? 'Saving Portal is Ready' : 'Updating Saving Portal'"></span>
            </h2>

            <p class="mt-2.5 text-sm leading-relaxed text-slate-300" x-text="message"></p>

            <div class="mt-6 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3.5 py-1.5 text-xs font-medium text-slate-300">
                <span class="h-2 w-2 rounded-full" :class="reloading ? 'bg-emerald-400' : 'bg-amber-400 animate-ping'"></span>
                <span x-text="reloading ? 'Refreshing your workspace...' : 'This screen will refresh automatically'"></span>
            </div>
        </div>
    </div>
</div>
