<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiment_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experiment_id')->constrained('experiments')->cascadeOnDelete();
            $table->dateTime('event_time');
            $table->enum('event_type', ['stimulus', 'observation', 'sync_marker', 'note'])->default('observation');
            $table->string('stimulus_type')->nullable();
            $table->enum('state', ['on', 'off'])->nullable();
            $table->text('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['experiment_id', 'event_time'], 'experiment_events_experiment_time_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiment_events');
    }
};
