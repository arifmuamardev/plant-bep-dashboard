<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Experiment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'location_id',
        'stimuli',
        'start_time',
        'end_time',
        'status',
        'notes',
    ];

    protected $casts = [
        'stimuli'    => 'array',
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
        'location_id' => 'integer',
    ];

    // ── Relations ──────────────────────────────────────────────────────────────

    public function plants()
    {
        return $this->belongsToMany(Plant::class, 'experiment_plant')
            ->withPivot('channel')
            ->withTimestamps()
            ->orderBy('experiment_plant.channel');
    }

    public function getPlantAttribute()
    {
        return $this->plants->first();
    }

    public function getPlantIdAttribute()
    {
        return $this->plants->first()?->id;
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function events()
    {
        return $this->hasMany(ExperimentEvent::class)->orderBy('event_time');
    }

    // ── Sensor logs scoped to this experiment's time window ───────────────────

    public function sensorLogs()
    {
        return SensorLog::whereBetween('logged_at', [$this->start_time, $this->end_time])
            ->orderBy('logged_at', 'asc');
    }

    public function getSensorLogsCountAttribute(): int
    {
        return SensorLog::whereBetween('logged_at', [$this->start_time, $this->end_time])->count();
    }

    // ── Duration helpers ───────────────────────────────────────────────────────

    public function getDurationAttribute(): string
    {
        $diff = $this->start_time->diff($this->end_time);

        $parts = [];
        if ($diff->days > 0)    $parts[] = $diff->days . ' hari';
        if ($diff->h > 0)       $parts[] = $diff->h . ' jam';
        if ($diff->i > 0)       $parts[] = $diff->i . ' menit';
        if ($diff->s > 0)       $parts[] = $diff->s . ' detik';

        return $parts ? implode(' ', $parts) : '0 detik';
    }

    public function getDurationSecondsAttribute(): int
    {
        return (int) $this->start_time->diffInSeconds($this->end_time);
    }

    // ── Status helpers ─────────────────────────────────────────────────────────

    public function getEffectiveStatusAttribute(): string
    {
        return $this->computedStatus();
    }

    public function getStatusLabelAttribute(): string
    {
        $status = $this->effective_status;

        return match($status) {
            'not_started' => __('app.experiments.status_not_started'),
            'running'     => __('app.experiments.status_running'),
            'complete'    => __('app.experiments.status_complete'),
            default       => $status,
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->effective_status) {
            'not_started' => 'bg-secondary-100 text-secondary-700',
            'running'     => 'bg-blue-100 text-blue-700',
            'complete'    => 'bg-primary-100 text-primary-700',
            default       => 'bg-secondary-100 text-secondary-700',
        };
    }

    // ── Stimuli helpers ────────────────────────────────────────────────────────

    public static function allStimuli(): array
    {
        return [
            'panas'       => 'Panas',
            'cahaya'      => 'Cahaya',
            'kelembapan'  => 'Kelembapan',
            'angin'       => 'Angin',
            'movement'    => 'Movement',
        ];
    }

    public function getStimuliLabelsAttribute(): string
    {
        $map = self::allStimuli();
        return collect($this->stimuli)
            ->map(fn($s) => $map[$s] ?? $s)
            ->implode(', ');
    }

    // ── Auto-update status based on current time ───────────────────────────────

    public function computedStatus(?Carbon $now = null): string
    {
        $now ??= now();

        if ($now < $this->start_time) {
            return 'not_started';
        }

        if ($now <= $this->end_time) {
            return 'running';
        }

        return 'complete';
    }

    public function syncStatus(): void
    {
        $this->status = $this->computedStatus();
        $this->saveQuietly();
    }
}
