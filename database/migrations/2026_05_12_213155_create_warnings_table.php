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
        Schema::create('warnings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('manager_id');
            $table->enum('warning_type', [
                'attendance',
                'performance',
                'conduct',
                'policy_violation',
                'safety',
                'communication',
                'insubordination',
                'confidentiality'
            ]);
            $table->string('subject');
            $table->enum('severity', ['verbal', 'written', 'final'])->default('verbal');
            $table->date('warning_date');
            $table->text('description')->nullable();
            $table->string('document_path')->nullable();
            $table->date('expiry_date')->nullable();
            $table->boolean('has_improvement')->default(false);
            $table->text('improvement_plan')->nullable();
            $table->date('improvement_start_date')->nullable();
            $table->date('improvement_end_date')->nullable();
            $table->enum('status', ['draft', 'issued', 'acknowledged', 'expired'])->default('draft');
            $table->date('acknowledged_date')->nullable();
            $table->text('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warnings');
    }
};