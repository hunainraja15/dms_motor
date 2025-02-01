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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('model_id')->constrained('car_models');
            $table->foreignId('trim_level_id')->constrained('trim_levels');
            $table->foreignId('production_id')->constrained('productions');
            $table->string('fuel_type');
            $table->foreignId('transmission_id')->constrained('transmissions');
            $table->decimal('price', 20, 2); // Add column without 'change' if it's new
            $table->decimal('vat_price', 20, 2); // Add column without 'change' if it's new
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
