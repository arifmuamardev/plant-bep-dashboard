<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('plant_id')->constrained('plants')->cascadeOnDelete();
            $table->json('stimuli'); // ['panas','cahaya','kelembapan','angin','movement']
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->enum('status', ['not_started', 'running', 'complete'])->default('not_started');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiments');
    }
};
