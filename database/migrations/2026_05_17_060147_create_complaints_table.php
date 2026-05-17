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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('complainant_id');

            $table->unsignedBigInteger('againstable_id');
            $table->string('againstable_type');

            $table->enum('complaint_type', [
                'harassment',
                'discrimination',
                'workplace_conditions',
                'bullying',
                'unfair_treatment',
                'compensation_issues',
                'work_schedule',
                'safety_concerns',
                'ethics_violation',
                'management_issues'
            ]);
            $table->string('subject');
            $table->date('complaint_date');
            $table->text('description');
            $table->string('document_path')->nullable();
            $table->boolean('anonymous')->default(false);
            $table->enum('status', ['submitted', 'under_investigation', 'resolved', 'dismissed'])->default('submitted');
            $table->unsignedBigInteger('assigned_to_id')->nullable();
            $table->date('resolution_deadline_date')->nullable();

            $table->enum('resolution_type', ['resolved', 'dismissed'])->nullable();
            $table->text('investigation_notes')->nullable();
            $table->text('resolution_action')->nullable();
            $table->date('resolution_date')->nullable();
            $table->text('follow_up_action')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->text('feedback')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};