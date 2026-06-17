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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('asset_type_id');
            $table->string('serial_number');
            $table->string('code');
            $table->date('purchase_date');
            $table->decimal('purchase_cost', 12, 2);
            $table->enum('status', ['available', 'assigned', 'under_maintenance', 'disposed']);
            $table->enum('condition', ['new', 'good', 'fair', 'poor']);
            $table->text('description')->nullable();
            $table->string('location');
            $table->string('supplier')->nullable();
            $table->string('warranty_information')->nullable();
            $table->date('warranty_exp_date')->nullable();
            $table->string('image')->nullable();
            $table->string('document')->nullable();
            $table->enum('depreciation', ['no_depreciation', 'straight_line', 'reducing_balance'])->nullable();
            $table->unsignedTinyInteger('useful_life')->nullable();
            $table->decimal('salvage_value')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};