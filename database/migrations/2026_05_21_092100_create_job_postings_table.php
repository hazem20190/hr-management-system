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
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->unsignedBigInteger('job_type_id');
            $table->unsignedBigInteger('job_location_id');
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->enum('priority', ['low', 'medium', 'high'])->default('low');
            $table->json('skills');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('job_application', ['existing_link', 'custom_link'])->default('existing_link');
            $table->string('application_url')->nullable();
            $table->unsignedTinyInteger('number_of_positions');
            $table->boolean('featured_job')->default(false);
            $table->unsignedTinyInteger('min_experience');
            $table->unsignedTinyInteger('max_experience');
            $table->decimal('min_salary');
            $table->decimal('max_salary');
            $table->longText('description');
            $table->longText('requirements');
            $table->longText('benefits');
            $table->boolean('gender')->default(false);
            $table->boolean('date_of_birth')->default(false);
            $table->boolean('cover_letter')->default(false);
            $table->boolean('terms_and_conditions')->default(false);
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};