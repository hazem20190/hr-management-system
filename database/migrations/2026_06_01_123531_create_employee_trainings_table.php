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
        Schema::create('employee_trainings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('training_program_id');
            $table->enum('status', ['assigned', 'in_progress', 'completed', 'failed']);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('certification_path')->nullable();
            $table->decimal('score', 6, 2)->nullable();
            $table->boolean('is_passed')->default(false);
            $table->text('feedback')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_trainings');
    }
};