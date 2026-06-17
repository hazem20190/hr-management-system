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
        Schema::create('asset_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('asset_id')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->date('checkout_date')->nullable();
            $table->date('expected_return_date')->nullable();
            $table->enum('checkout_condition', ['new', 'good', 'fair', 'poor'])->nullable();
            $table->text('checkout_notes')->nullable();
            $table->date('checkin_date')->nullable();
            $table->enum('checkin_condition', ['new', 'good', 'fair', 'poor'])->nullable();
            $table->text('checkin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_assignments');
    }
};