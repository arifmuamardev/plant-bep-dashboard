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
        Schema::table('sensor_logs', function (Blueprint $table) {
            $table->float('ch1_val')->nullable()->after('event');
            $table->float('ch2_val')->nullable()->after('ch1_val');
            $table->float('ch3_val')->nullable()->after('ch2_val');
            $table->float('ch4_val')->nullable()->after('ch3_val');
            $table->float('ch5_val')->nullable()->after('ch4_val');
            $table->float('ch6_val')->nullable()->after('ch5_val');
            $table->float('ch7_val')->nullable()->after('ch6_val');
            $table->float('ch8_val')->nullable()->after('ch7_val');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sensor_logs', function (Blueprint $table) {
            $table->dropColumn([
                'ch1_val',
                'ch2_val',
                'ch3_val',
                'ch4_val',
                'ch5_val',
                'ch6_val',
                'ch7_val',
                'ch8_val',
            ]);
        });
    }
};
