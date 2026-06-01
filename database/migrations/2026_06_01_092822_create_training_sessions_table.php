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
        Schema::create('training_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('training_program_id');
            $table->string('name')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('location_type', ['physical', 'virtual']);
            $table->string('location');
            $table->string('meeting_link');
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled']);
            $table->text('notes')->nullable();
            $table->boolean('is_recurring')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_sessions');
    }
};