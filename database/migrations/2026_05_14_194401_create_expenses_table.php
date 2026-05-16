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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('trip_id');
            $table->enum('expense_type', [
                'transportation',
                'accommodation',
                'meals',
                'registration_fees',
                'entertainment',
                'miscellaneous'
            ]);
            $table->date('expense_date');
            $table->decimal('amount');
            $table->enum('currency', ['USD', 'EUR', 'GBP', 'AED', 'SAR', 'EGP', 'KWD', 'QAR', 'OMR', 'BHD', 'JOD', 'INR', 'CAD', 'AUD', 'SGD'])->default('USD');
            $table->text('description')->nullable();
            $table->string('receipt_path')->nullable();
            $table->boolean('reimbursable')->default(false);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};