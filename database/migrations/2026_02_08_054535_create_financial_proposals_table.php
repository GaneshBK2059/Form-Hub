<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('financial_proposals', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('company_name')->nullable();
            $table->text('notes')->nullable();
            $table->json('terms')->nullable();
            $table->timestamps();
        });

        Schema::create('financial_proposal_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financial_proposal_id')->constrained()->onDelete('cascade');
            $table->string('from_location');
            $table->string('to_location');
            $table->string('district_name')->nullable();
            $table->decimal('mahendra_scorpio_normal_ac', 15, 2)->default(0);
            $table->decimal('mahendra_scorpio_4wd_ac', 15, 2)->default(0);
            $table->decimal('car_toyota_hyundai_ac', 15, 2)->default(0);
            $table->decimal('toyota_vigo_hilux_4x4_ac', 15, 2)->default(0);
            $table->decimal('toyota_land_cruiser_prado_ac', 15, 2)->default(0);
            $table->decimal('toyota_land_cruiser_ac', 15, 2)->default(0);
            $table->decimal('coaster_18_22_ac', 15, 2)->default(0);
            $table->decimal('sutlej_tourist_coach_30_35_ac', 15, 2)->default(0);
            $table->decimal('minibus_tourist_25_30_ac', 15, 2)->default(0);
            $table->decimal('rate_per_km', 15, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('financial_proposal_routes');
        Schema::dropIfExists('financial_proposals');
    }
};