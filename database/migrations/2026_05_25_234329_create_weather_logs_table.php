<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('weather_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();
            $table->dateTime('logged_at')->index();
            $table->float('temperature')->comment('Outside temperature in Celsius');
            $table->float('humidity')->comment('Outside relative humidity in percentage');
            $table->float('wind_speed')->comment('Outside wind speed in km/h');
            $table->float('solar_radiation')->comment('Solar radiation in W/m2');
            $table->integer('weather_code')->comment('WMO weather condition code');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_logs');
    }
};
