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
        Schema::create('interview_feedback', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('interview_id');
            $table->unsignedTinyInteger('technical_rating');
            $table->unsignedTinyInteger('communication_rating');
            $table->unsignedTinyInteger('cultural_fit_rating');
            $table->enum('recommendation', ['strong_hire', 'hire', 'maybe', 'reject', 'strong_reject']);
            $table->text('strengths');
            $table->text('weaknesses')->nullable();
            $table->text('comments')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interview_feedback');
    }
};