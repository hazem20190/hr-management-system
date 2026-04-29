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
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('title');  
            $table->tinyInteger('branch_id')->nullable();  
            $table->string('timezone')->nullable(); 
            $table->integer('logo_width')->nullable();
            $table->integer('logo_height')->nullable(); 
            $table->integer('credit_amount')->nullable();
            $table->integer('credit_days')->nullable();  
            $table->date('start_date')->nullable();  
            $table->integer('financial_year_start_month')->nullable();  
            $table->string('currency_symbol_placement')->nullable();  
            $table->integer('currency_precision')->nullable();  
            $table->string('currency_symbol')->nullable(); 
            $table->integer('currency_id')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_settings');
    }
};
