<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExperimentEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'experiment_id',
        'event_time',
        'event_type',
        'stimulus_type',
        'state',
        'note',
        'created_by',
    ];

    protected $casts = [
        'event_time' => 'datetime',
    ];

    // ── Auto-Labeling Sync Hooks ──────────────────────────────────────────────

    protected static function booted()
    {
        $syncLogs = function ($event) {
            // Only re-label for stimulus events (not observations, notes, etc.)
            if ($event->event_type === 'stimulus' && $event->experiment) {
                SensorLog::autoLabelLogsForExperiment($event->experiment);
            }
        };

        static::created($syncLogs);
        static::updated($syncLogs);
        static::deleted($syncLogs);
    }

    public function experiment()
    {
        return $this->belongsTo(Experiment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
