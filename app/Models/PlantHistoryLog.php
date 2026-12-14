<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlantHistoryLog extends Model
{
    use HasFactory;

    protected $table = 'plant_history_logs';

    protected $fillable = [
        'plant_id',
        'event_type',
        'description',
        'old_value',
        'new_value',
        'logged_at',
    ];

    protected $casts = [
        'logged_at' => 'datetime',
    ];

    public function plant()
    {
        return $this->belongsTo(Plant::class);
    }
}
