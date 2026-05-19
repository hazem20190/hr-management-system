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
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['company_news', 'policy_updates', 'events', 'hr', 'it_updates']);
            $table->text('description');
            $table->longText('content');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('document_path')->nullable();
            $table->boolean('featured_announcement')->default(false);
            $table->boolean('high_priority')->default(false);
            $table->boolean('company_wide_announcement')->default(false);
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
