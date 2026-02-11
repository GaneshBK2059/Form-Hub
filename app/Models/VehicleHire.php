<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VehicleHire extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'date',
        'districts_to_cover',
        'vat_applicable',
        'other_taxes_details',
        'vat_amount',
        'delivery_charge',
        'service_charge',
        'graphic_design',
        'government_discount',
        'agency_discount',
        'cash_discount',
        'special_discount',
        'premium_discount',
        'subtotal',
        'grand_total',
        'terms_notes',
    ];

    protected $casts = [
        'date' => 'date',
        'vat_applicable' => 'boolean',
        'districts_to_cover' => 'array',
        'vat_amount' => 'decimal:2',
        'delivery_charge' => 'decimal:2',
        'service_charge' => 'decimal:2',
        'graphic_design' => 'decimal:2',
        'government_discount' => 'decimal:2',
        'agency_discount' => 'decimal:2',
        'cash_discount' => 'decimal:2',
        'special_discount' => 'decimal:2',
        'premium_discount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(VehicleHireItem::class);
    }

    public function getDistrictsToCoverAttribute($value)
    {
        return is_string($value) ? json_decode($value, true) : $value;
    }

    public function setDistrictsToCoverAttribute($value)
    {
        $this->attributes['districts_to_cover'] = is_array($value) ? json_encode($value) : $value;
    }
}