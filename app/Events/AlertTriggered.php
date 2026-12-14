<?php

namespace App\Events;

use App\Models\Alert;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AlertTriggered implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $alert;

    public function __construct(Alert $alert)
    {
        $this->alert = $alert;
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('sensor-data');
    }

    public function broadcastAs(): string
    {
        return 'alert.triggered';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->alert->id,
            'message' => $this->alert->message,
            'triggered_value' => $this->alert->triggered_value,
            'created_at' => $this->alert->created_at->toIso8601String(),
            'rule' => $this->alert->rule ? [
                'name' => $this->alert->rule->name,
                'sensor_type' => $this->alert->rule->sensor_type,
            ] : null,
        ];
    }
}
