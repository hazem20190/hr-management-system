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
        Schema::create('terminations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->enum('termination_type', [
                'voluntary',
                'involuntary',
                'layoff',
                'retirement',
                'contract_completion',
                'probation_failure',
                'misconduct',
                'performance_issues'
            ]);
            $table->date('notice_date');
            $table->date('termination_date');
            $table->string('reason');
            $table->text('description')->nullable();
            $table->string('document_path')->nullable();
            $table->enum('status', ['planned', 'in_progress', 'completed'])->default('planned');
            $table->boolean('exit_interview')->nullable()->default(false);
            $table->date('interview_date')->nullable();
            $table->text('exit_feedback')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('terminations');
    }
};