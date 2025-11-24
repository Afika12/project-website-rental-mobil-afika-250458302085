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
            $table->string('name', 225);
            $table->string('slug', 225)->unique();
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->string('model', 80);
            $table->integer('year');
            $table->integer('price_per_day');
            $table->integer('seats');
            $table->string('transmission', 20);
            $table->text('description')->nullable();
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
