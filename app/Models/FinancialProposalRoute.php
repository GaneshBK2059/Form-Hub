<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialProposalRoute extends Model
{
    use HasFactory;

    protected $fillable = [
        'financial_proposal_id',
        'from_location',
        'to_location',
        'district_name',
        'mahendra_scorpio_normal_ac',
        'mahendra_scorpio_4wd_ac',
        'car_toyota_hyundai_ac',
        'toyota_vigo_hilux_4x4_ac',
        'toyota_land_cruiser_prado_ac',
        'toyota_land_cruiser_ac',
        'coaster_18_22_ac',
        'sutlej_tourist_coach_30_35_ac',
        'minibus_tourist_25_30_ac',
        'rate_per_km',
        'remarks',
    ];

    protected $casts = [
        'mahendra_scorpio_normal_ac' => 'decimal:2',
        'mahendra_scorpio_4wd_ac' => 'decimal:2',
        'car_toyota_hyundai_ac' => 'decimal:2',
        'toyota_vigo_hilux_4x4_ac' => 'decimal:2',
        'toyota_land_cruiser_prado_ac' => 'decimal:2',
        'toyota_land_cruiser_ac' => 'decimal:2',
        'coaster_18_22_ac' => 'decimal:2',
        'sutlej_tourist_coach_30_35_ac' => 'decimal:2',
        'minibus_tourist_25_30_ac' => 'decimal:2',
        'rate_per_km' => 'decimal:2',
    ];

    public function proposal()
    {
        return $this->belongsTo(FinancialProposal::class);
    }
}