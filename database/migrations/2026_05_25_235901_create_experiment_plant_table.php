<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('experiment_plant', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experiment_id')->constrained('experiments')->cascadeOnDelete();
            $table->foreignId('plant_id')->constrained('plants')->cascadeOnDelete();
            $table->unsignedTinyInteger('channel'); // 1 to 8
            $table->timestamps();

            // Enforce uniqueness constraints
            $table->unique(['experiment_id', 'channel']);
            $table->unique(['experiment_id', 'plant_id']);
        });

        // Migrate existing records if column exists
        if (Schema::hasColumn('experiments', 'plant_id')) {
            $experiments = DB::table('experiments')->whereNotNull('plant_id')->get();
            foreach ($experiments as $exp) {
                DB::table('experiment_plant')->insert([
                    'experiment_id' => $exp->id,
                    'plant_id' => $exp->plant_id,
                    'channel' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            Schema::table('experiments', function (Blueprint $table) {
                $table->dropForeign(['plant_id']);
                $table->dropColumn('plant_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('experiments', 'plant_id')) {
            Schema::table('experiments', function (Blueprint $table) {
                $table->foreignId('plant_id')->nullable()->constrained('plants')->cascadeOnDelete();
            });

            // Restore first plant from pivot to experiments table
            $pivotRecords = DB::table('experiment_plant')->where('channel', 1)->get();
            foreach ($pivotRecords as $rec) {
                DB::table('experiments')->where('id', $rec->experiment_id)->update(['plant_id' => $rec->plant_id]);
            }
        }

        Schema::dropIfExists('experiment_plant');
    }
};
