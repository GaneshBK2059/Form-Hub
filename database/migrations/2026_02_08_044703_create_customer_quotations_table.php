<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SimplifyCustomerQuotationsTable extends Migration
{
    public function up()
    {
        Schema::table('customer_quotations', function (Blueprint $table) {
            // Remove unnecessary columns
            $table->dropColumn([
                'customer_name',
                'customer_address',
                'customer_phone',
                'vat_amount',
                'delivery_charge',
                'service_charge',
                'graphic_design',
                'government_discount',
                'agency_discount',
                'cash_discount',
                'special_discount',
                'premium_discount',
                'terms_notes',
            ]);
        });

        // Drop the vehicles table if it exists
        Schema::dropIfExists('customer_quotation_vehicles');
    }

    public function down()
    {
        Schema::table('customer_quotations', function (Blueprint $table) {
            // Add back the columns (you can adjust types as needed)
            $table->string('customer_name')->nullable();
            $table->string('customer_address')->nullable();
            $table->string('customer_phone')->nullable();
            $table->decimal('vat_amount', 15, 2)->default(0);
            $table->decimal('delivery_charge', 15, 2)->default(0);
            $table->decimal('service_charge', 15, 2)->default(0);
            $table->decimal('graphic_design', 15, 2)->default(0);
            $table->decimal('government_discount', 15, 2)->default(0);
            $table->decimal('agency_discount', 15, 2)->default(0);
            $table->decimal('cash_discount', 15, 2)->default(0);
            $table->decimal('special_discount', 15, 2)->default(0);
            $table->decimal('premium_discount', 15, 2)->default(0);
            $table->text('terms_notes')->nullable();
        });
    }
}