<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sensor_logs', function (Blueprint $table) {
            $table->index('logged_at', 'sensor_logs_logged_at_index');
            $table->index(['logged_at', 'id'], 'sensor_logs_logged_at_id_index');
        });

        Schema::table('experiments', function (Blueprint $table) {
            $table->index(['start_time', 'end_time'], 'experiments_time_window_index');
        });
    }

    public function down(): void
    {
        Schema::table('experiments', function (Blueprint $table) {
            $table->dropIndex('experiments_time_window_index');
        });

        Schema::table('sensor_logs', function (Blueprint $table) {
            $table->dropIndex('sensor_logs_logged_at_id_index');
            $table->dropIndex('sensor_logs_logged_at_index');
        });
    }
};
