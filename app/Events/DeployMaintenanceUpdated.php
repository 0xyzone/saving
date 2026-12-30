<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DeployMaintenanceUpdated implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public bool $active,
        public string $message = 'Deploying a new update to Saving Portal. Please wait...',
        public ?string $startedAt = null,
        public string $phase = 'maintenance',
        public ?string $targetAt = null,
        public ?int $countdownSeconds = null,
        public ?int $remainingMs = null,
    ) {}

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('system.maintenance'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'DeployMaintenanceUpdated';
    }

    /**
     * @return array{
     *     active: bool,
     *     phase: string,
     *     message: string,
     *     started_at: ?string,
     *     target_at: ?string,
     *     countdown_seconds: ?int,
     *     remaining_seconds: ?int,
     *     remaining_ms: ?int
     * }
     */
    public function broadcastWith(): array
    {
        return [
            'active' => $this->active,
            'phase' => $this->phase,
            'message' => $this->message,
            'started_at' => $this->startedAt,
            'target_at' => $this->targetAt,
            'countdown_seconds' => $this->countdownSeconds,
            'remaining_seconds' => $this->countdownSeconds,
            'remaining_ms' => $this->remainingMs,
        ];
    }
}
