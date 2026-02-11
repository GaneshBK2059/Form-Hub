<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('printing_estimates', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('warehouse')->nullable();
            $table->string('name_works');
            $table->boolean('vat_applicable')->default(true);
            $table->decimal('delivery_charge', 15, 2)->default(0);
            $table->decimal('service_charge', 15, 2)->default(0);
            $table->decimal('graphic_design', 15, 2)->default(0);
            $table->decimal('government_discount', 15, 2)->default(0);
            $table->decimal('agency_discount', 15, 2)->default(0);
            $table->decimal('cash_discount', 15, 2)->default(0);
            $table->decimal('special_discount', 15, 2)->default(0);
            $table->decimal('premium_discount', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('vat_amount', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('printing_estimate_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printing_estimate_id')->constrained()->onDelete('cascade');
            $table->text('description');
            $table->string('unit');
            $table->decimal('quantity', 15, 2)->default(1);
            $table->decimal('rate_in_rs', 15, 2)->default(0);
            $table->decimal('rate_in_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('printing_estimate_items');
        Schema::dropIfExists('printing_estimates');
    }
};