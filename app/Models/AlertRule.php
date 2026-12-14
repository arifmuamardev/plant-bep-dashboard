<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlertRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sensor_type',
        'operator',
        'threshold',
        'is_active',
    ];

    protected $casts = [
        'threshold' => 'double',
        'is_active' => 'boolean',
    ];

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    /**
     * Check if the rule is triggered by a given sensor log
     */
    public function isTriggeredBy(SensorLog $log): bool
    {
        $value = $log->getAttribute($this->sensor_type);

        if ($value === null) {
            return false;
        }

        return match ($this->operator) {
            '>' => $value > $this->threshold,
            '<' => $value < $this->threshold,
            '>=' => $value >= $this->threshold,
            '<=' => $value <= $this->threshold,
            default => false,
        };
    }
}
