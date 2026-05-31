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
        Schema::create('training_programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('training_type_id');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('duration');
            $table->decimal('cost', 8, 2)->nullable();
            $table->unsignedSmallInteger('capacity');
            $table->enum('status', ['draft', 'active', 'completed', 'cancelled']);
            $table->string('material_path')->nullable();
            $table->text('prerequisites')->nullable();
            $table->enum('enrollment_type', ['mandatory', 'self_enrollment'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_programs');
    }
};