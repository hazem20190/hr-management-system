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
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');

            $table->unsignedBigInteger('from_branch_id');
            $table->unsignedBigInteger('from_department_id');
            $table->unsignedBigInteger('from_designation_id');

            $table->unsignedBigInteger('to_branch_id');
            $table->unsignedBigInteger('to_department_id');
            $table->unsignedBigInteger('to_designation_id');

            $table->date('transfer_date');
            $table->date('effective_date');
            $table->text('reason')->nullable();
            $table->string('document_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};