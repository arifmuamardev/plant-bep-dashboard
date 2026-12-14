<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sensor_logs')) {
            Schema::create('sensor_logs', function (Blueprint $table) {
                $table->id();
                $table->timestamp('logged_at')->nullable();
                $table->float('temperature')->nullable();
                $table->float('humidity')->nullable();
                $table->float('light_lux')->nullable();
                $table->boolean('pir_status')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (app()->environment('testing', 'local')) {
            Schema::dropIfExists('sensor_logs');
        }
    }
};
