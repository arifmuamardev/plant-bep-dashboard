<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_id',
        'logged_at',
        'temperature',
        'humidity',
        'wind_speed',
        'solar_radiation',
        'weather_code',
    ];

    protected $casts = [
        'logged_at' => 'datetime',
        'temperature' => 'float',
        'humidity' => 'float',
        'wind_speed' => 'float',
        'solar_radiation' => 'float',
        'weather_code' => 'integer',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function getWeatherConditionLabelAttribute(): string
    {
        return match ($this->weather_code) {
            0 => 'Cerah (Clear)',
            1 => 'Sebagian Cerah (Partly Clear)',
            2 => 'Berawan Sebagian (Partly Cloudy)',
            3 => 'Mendung (Overcast)',
            45, 48 => 'Berkabut (Foggy)',
            51, 53, 55 => 'Gerimis (Drizzle)',
            61, 63, 65 => 'Hujan (Rainy)',
            71, 73, 75 => 'Salju (Snowy)',
            80, 81, 82 => 'Hujan Lebat (Rain Showers)',
            95, 96, 99 => 'Badai Guntur (Thunderstorm)',
            default => 'Tidak Diketahui (Unknown)',
        };
    }
}
