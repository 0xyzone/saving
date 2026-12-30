<?php

namespace App\Console\Commands;

use App\Events\DeployMaintenanceUpdated;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DeployMaintenanceCommand extends Command
{
    protected $signature = 'deploy:maintenance
        {state : Whether to set maintenance mode to "countdown", "on", or "off"}
        {--seconds=10 : Countdown duration in seconds when state is "countdown"}
        {--message= : Optional custom message to display to users}';

    protected $description = 'Toggle the live WebSocket deployment countdown warning or maintenance wall.';

    public static function flagPath(): string
    {
        return storage_path('framework/deploy-maintenance.json');
    }

    /**
     * Read the normalized current deployment status from disk without hitting the database.
     *
     * @return array{
     *     phase: 'off'|'countdown'|'maintenance',
     *     active: bool,
     *     message: ?string,
     *     started_at: ?string,
     *     target_at: ?string,
     *     countdown_seconds: ?int,
     *     remaining_seconds: int,
     *     remaining_ms: int
     * }
     */
    public static function currentStatus(): array
    {
        $off = [
            'phase' => 'off',
            'active' => false,
            'message' => null,
            'started_at' => null,
            'target_at' => null,
            'countdown_seconds' => null,
            'remaining_seconds' => 0,
            'remaining_ms' => 0,
        ];

        $flagPath = self::flagPath();
        if (! file_exists($flagPath)) {
            return $off;
        }

        $decoded = json_decode((string) @file_get_contents($flagPath), true);
        if (! is_array($decoded)) {
            return $off;
        }

        $phase = (string) ($decoded['phase'] ?? (! empty($decoded['active']) ? 'maintenance' : 'off'));

        if ($phase === 'countdown') {
            $nowMs = now()->getTimestampMs();
            $targetEpochMs = isset($decoded['target_epoch_ms']) ? (int) $decoded['target_epoch_ms'] : null;

            if ($targetEpochMs === null && ! empty($decoded['target_at'])) {
                try {
                    $targetEpochMs = Carbon::parse((string) $decoded['target_at'])->getTimestampMs();
                } catch (\Throwable) {
                    $targetEpochMs = null;
                }
            }

            // Treat abandoned countdown flags (>120s past target) as inactive
            if ($targetEpochMs === null || $nowMs > ($targetEpochMs + 120_000)) {
                return $off;
            }

            $remainingMs = max(0, $targetEpochMs - $nowMs);
            $remainingSeconds = (int) ceil($remainingMs / 1000);
            $totalSeconds = max(1, (int) ($decoded['countdown_seconds'] ?? $remainingSeconds ?: 10));

            return [
                'phase' => 'countdown',
                'active' => false,
                'message' => (string) ($decoded['message'] ?? 'Please save any unsaved changes.'),
                'started_at' => $decoded['started_at'] ?? null,
                'target_at' => $decoded['target_at'] ?? null,
                'countdown_seconds' => $totalSeconds,
                'remaining_seconds' => $remainingSeconds,
                'remaining_ms' => $remainingMs,
            ];
        }

        if ($phase === 'maintenance' || ! empty($decoded['active'])) {
            return [
                'phase' => 'maintenance',
                'active' => true,
                'message' => (string) ($decoded['message'] ?? 'Deploying a new update to Saving Portal. Please wait...'),
                'started_at' => $decoded['started_at'] ?? null,
                'target_at' => null,
                'countdown_seconds' => null,
                'remaining_seconds' => 0,
                'remaining_ms' => 0,
            ];
        }

        return $off;
    }

    public function handle(): int
    {
        $state = strtolower(trim((string) $this->argument('state')));
        $customMessage = trim((string) ($this->option('message') ?? ''));
        $flagPath = self::flagPath();

        if ($state === 'countdown') {
            $seconds = max(1, (int) $this->option('seconds'));
            $now = now();
            $targetAt = $now->copy()->addSeconds($seconds);
            $remainingMs = $seconds * 1000;
            $message = $customMessage !== ''
                ? $customMessage
                : 'Please save any unsaved changes.';

            $payload = [
                'active' => false,
                'phase' => 'countdown',
                'message' => $message,
                'started_at' => $now->toIso8601String(),
                'target_at' => $targetAt->toIso8601String(),
                'target_epoch_ms' => $targetAt->getTimestampMs(),
                'countdown_seconds' => $seconds,
            ];

            file_put_contents($flagPath, json_encode($payload, JSON_PRETTY_PRINT));

            try {
                broadcast(new DeployMaintenanceUpdated(
                    active: false,
                    message: $message,
                    startedAt: $payload['started_at'],
                    phase: 'countdown',
                    targetAt: $payload['target_at'],
                    countdownSeconds: $seconds,
                    remainingMs: $remainingMs,
                ));
            } catch (\Throwable $e) {
                $this->warn('Broadcast failed (countdown flag still written): '.$e->getMessage());
            }

            $this->info("Deployment countdown ({$seconds}s) ACTIVATED.");

            return self::SUCCESS;
        }

        if ($state === 'on') {
            $message = $customMessage !== ''
                ? $customMessage
                : 'Deploying a new update to Saving Portal. Please wait...';

            $payload = [
                'active' => true,
                'phase' => 'maintenance',
                'message' => $message,
                'started_at' => now()->toIso8601String(),
            ];

            file_put_contents($flagPath, json_encode($payload, JSON_PRETTY_PRINT));

            try {
                broadcast(new DeployMaintenanceUpdated(
                    active: true,
                    message: $message,
                    startedAt: $payload['started_at'],
                    phase: 'maintenance',
                ));
            } catch (\Throwable $e) {
                $this->warn('Broadcast failed (flag still written): '.$e->getMessage());
            }

            $this->info('Deployment maintenance wall ACTIVATED.');

            return self::SUCCESS;
        }

        if ($state === 'off') {
            if (file_exists($flagPath)) {
                @unlink($flagPath);
            }

            $message = $customMessage !== '' ? $customMessage : 'Update complete! Reloading...';

            try {
                broadcast(new DeployMaintenanceUpdated(
                    active: false,
                    message: $message,
                    startedAt: null,
                    phase: 'off',
                ));
            } catch (\Throwable $e) {
                $this->warn('Broadcast failed (flag removed): '.$e->getMessage());
            }

            $this->info('Deployment maintenance wall DEACTIVATED.');

            return self::SUCCESS;
        }

        $this->error('Invalid state. Use "countdown", "on", or "off".');

        return self::FAILURE;
    }
}
