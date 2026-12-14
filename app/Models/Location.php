<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Location extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'description',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function plants()
    {
        return $this->hasMany(Plant::class);
    }

    public function experiments()
    {
        return $this->hasMany(Experiment::class);
    }

    public function weatherLogs()
    {
        return $this->hasMany(WeatherLog::class);
    }
}
