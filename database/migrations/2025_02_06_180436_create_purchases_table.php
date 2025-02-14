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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('car_model');
            $table->unsignedBigInteger('interior_color'); // Foreign key
            $table->string('reference_number');
            $table->string('purchase_invoice_number');
            $table->date('purchase_invoice_date');
            $table->string('paid');
            $table->string('status');
            $table->unsignedBigInteger('dealers')->nullable(); // Foreign key column
            $table->string('deference');
            $table->unsignedBigInteger('trim_level_id'); 
            $table->unsignedBigInteger('car_id'); 
            $table->timestamps();
        
            // Set foreign key constraints
            $table->foreign('interior_color')->references('id')->on('productions')->onDelete('cascade');
            $table->foreign('dealers')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('trim_level_id')->references('id')->on('trim_levels')->onDelete('cascade'); 
            $table->foreign('car_id')->references('id')->on('cars')->onDelete('cascade');
        });
        
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
