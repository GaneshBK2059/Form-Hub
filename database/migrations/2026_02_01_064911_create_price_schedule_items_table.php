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
        Schema::create('price_schedule_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('price_schedule_id')->constrained()->onDelete('cascade');
            $table->integer('serial_no')->default(1);
            $table->text('item_description');
            $table->string('country_of_origin')->nullable();
            $table->integer('quantity');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('total_price', 15, 2);
            $table->string('price_in_words')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_schedule_items');
    }
};