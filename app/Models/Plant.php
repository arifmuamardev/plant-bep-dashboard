<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Location;
use App\Models\PlantHistoryLog;

class Plant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'species',
        'age',
        'condition',
        'electrode_position',
        'position',
        'location_id',
    ];

    protected $casts = [
        'age' => 'integer',
        'location_id' => 'integer',
    ];

    protected static function booted()
    {
        static::created(function ($plant) {
            $locationName = $plant->location ? $plant->location->name : 'Belum diatur';
            $plant->historyLogs()->create([
                'event_type' => 'created',
                'description' => "Spesimen baru dibuat: {$plant->species}. Lokasi awal: {$locationName}.",
                'new_value' => $locationName,
                'logged_at' => now(),
            ]);
        });

        static::updating(function ($plant) {
            if ($plant->isDirty('location_id')) {
                $oldLocationId = $plant->getOriginal('location_id');
                $newLocationId = $plant->location_id;

                $oldLocationName = $oldLocationId ? (Location::find($oldLocationId)?->name ?? 'Belum diatur') : 'Belum diatur';
                $newLocationName = $newLocationId ? (Location::find($newLocationId)?->name ?? 'Belum diatur') : 'Belum diatur';

                $plant->historyLogs()->create([
                    'event_type' => 'location_changed',
                    'description' => "Pindah lokasi fisik dari '{$oldLocationName}' ke '{$newLocationName}'.",
                    'old_value' => $oldLocationName,
                    'new_value' => $newLocationName,
                    'logged_at' => now(),
                ]);
            }

            if ($plant->isDirty('condition')) {
                $oldCondition = $plant->getOriginal('condition');
                $newCondition = $plant->condition;

                $labels = [
                    'excellent' => 'Sangat Baik (Excellent)',
                    'good' => 'Baik (Good)',
                    'fair' => 'Cukup (Fair)',
                    'poor' => 'Buruk (Poor)',
                ];

                $oldLabel = $labels[$oldCondition] ?? $oldCondition;
                $newLabel = $labels[$newCondition] ?? $newCondition;

                $plant->historyLogs()->create([
                    'event_type' => 'condition_changed',
                    'description' => "Kondisi kesehatan tanaman berubah dari '{$oldLabel}' menjadi '{$newLabel}'.",
                    'old_value' => $oldLabel,
                    'new_value' => $newLabel,
                    'logged_at' => now(),
                ]);
            }
        });
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function experiments()
    {
        return $this->belongsToMany(Experiment::class, 'experiment_plant')
            ->withPivot('channel')
            ->withTimestamps();
    }

    public function historyLogs()
    {
        return $this->hasMany(PlantHistoryLog::class, 'plant_id');
    }

    public function getConditionBadgeClass(): string
    {
        return match($this->condition) {
            'excellent' => 'bg-green-100 text-green-800',
            'good' => 'bg-blue-100 text-blue-800',
            'fair' => 'bg-yellow-100 text-yellow-800',
            'poor' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getConditionLabel(): string
    {
        return match($this->condition) {
            'excellent' => __('app.plants.condition_excellent'),
            'good'      => __('app.plants.condition_good'),
            'fair'      => __('app.plants.condition_fair'),
            'poor'      => __('app.plants.condition_poor'),
            default     => $this->condition,
        };
    }
}
