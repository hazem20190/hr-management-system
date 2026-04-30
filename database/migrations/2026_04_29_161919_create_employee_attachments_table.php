<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employee_attachments', function (Blueprint $table) {
            $table->id();
            $table->string('path');
            $table->unsignedBigInteger('employee_id');
            $table->string('type')->nullable();
            $table->date('expired_date')->nullable();
            $table->enum('status', ['active', 'inactive']);
            $table->enum('approval_status', ['verified', 'pending' , 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_attachments');
    }
};
