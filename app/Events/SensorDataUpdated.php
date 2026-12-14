<?php

namespace App\Events;

use App\Models\SensorLog;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SensorDataUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $sensorData;

    /**
     * Create a new event instance.
     */
    public function __construct(SensorLog $sensorData)
    {
        $this->sensorData = $sensorData;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('sensor-data');
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'sensor.updated';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->sensorData->id,
            'logged_at' => $this->sensorData->logged_at->toIso8601String(),
            'temperature' => $this->sensorData->temperature,
            'humidity' => $this->sensorData->humidity,
            'light_lux' => $this->sensorData->light_lux,
            'pir_status' => $this->sensorData->pir_status,
        ];
    }
}
