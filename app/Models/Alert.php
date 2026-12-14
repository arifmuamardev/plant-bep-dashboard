<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'alert_rule_id',
        'sensor_log_id',
        'message',
        'triggered_value',
        'is_read',
    ];

    protected $casts = [
        'triggered_value' => 'double',
        'is_read' => 'boolean',
    ];

    public function rule()
    {
        return $this->belongsTo(AlertRule::class, 'alert_rule_id');
    }

    public function sensorLog()
    {
        return $this->belongsTo(SensorLog::class, 'sensor_log_id');
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Get dynamically localized alert message
     */
    public function getLocalizedMessageAttribute(): string
    {
        if (!$this->rule) {
            return $this->message;
        }

        $sensorName = __('app.alerts.' . $this->rule->sensor_type);
        
        $unit = match ($this->rule->sensor_type) {
            'temperature' => '°C',
            'humidity' => '%',
            'light_lux' => ' Lux',
            default => '',
        };

        return __('app.alerts.triggered_message', [
            'sensor' => $sensorName,
            'value' => number_format($this->triggered_value, 1),
            'unit' => $unit,
            'operator' => $this->rule->operator,
            'threshold' => number_format($this->rule->threshold, 1),
            'rule' => $this->rule->name,
        ]);
    }
}
