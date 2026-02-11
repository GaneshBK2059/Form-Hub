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
        SchSchema::create('price_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no')->unique()->nullable();
            $table->string('bidder_name');
            $table->string('invitation_no')->nullable();
            $table->string('signed_by')->nullable();
            $table->string('capacity')->nullable();
            $table->string('organization')->nullable();
            $table->date('bid_date');
            $table->decimal('subtotal', 15, 2)->default(0); // Changed from 'total'
            $table->decimal('vat_amount', 15, 2)->default(0); // Changed from 'vat'
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_schedules');
    }
};