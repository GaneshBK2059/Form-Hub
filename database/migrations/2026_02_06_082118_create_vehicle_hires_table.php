<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_hires', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->default('Gangamala Tours and Travels');
            $table->date('date');
            $table->json('districts_to_cover')->nullable();
            $table->boolean('vat_applicable')->default(true);
            $table->text('other_taxes_details')->nullable();
            $table->decimal('vat_amount', 15, 2)->default(0);
            $table->decimal('delivery_charge', 15, 2)->default(0);
            $table->decimal('service_charge', 15, 2)->default(0);
            $table->decimal('graphic_design', 15, 2)->default(0);
            $table->decimal('government_discount', 15, 2)->default(0);
            $table->decimal('agency_discount', 15, 2)->default(0);
            $table->decimal('cash_discount', 15, 2)->default(0);
            $table->decimal('special_discount', 15, 2)->default(0);
            $table->decimal('premium_discount', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->text('terms_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('vehicle_hire_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_hire_id')->constrained()->onDelete('cascade');
            $table->string('description');
            $table->string('from_location');
            $table->string('to_location');
            $table->decimal('rate_per_tips', 15, 2);
            $table->decimal('night_stay', 15, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('total', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_hire_items');
        Schema::dropIfExists('vehicle_hires');
    }
};