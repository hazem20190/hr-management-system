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
        Schema::create('attendnce_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('regularization_id')->nullable();
            $table->unsignedBigInteger('biometric_id')->nullable();
            $table->date('date');
            $table->time('clockin')->nullable();
            $table->time('clockout')->nullable();
            $table->enum('source', ['biometric', 'regularization', 'manual'])->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendnce_records');
    }
};