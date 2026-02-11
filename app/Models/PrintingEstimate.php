<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrintingEstimate extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'warehouse',
        'name_works',
        'vat_applicable',
        'delivery_charge',
        'service_charge',
        'graphic_design',
        'government_discount',
        'agency_discount',
        'cash_discount',
        'special_discount',
        'premium_discount',
        'subtotal',
        'vat_amount',
        'grand_total',
        'remarks',
    ];

    protected $casts = [
        'date' => 'date',
        'vat_applicable' => 'boolean',
        'delivery_charge' => 'decimal:2',
        'service_charge' => 'decimal:2',
        'graphic_design' => 'decimal:2',
        'government_discount' => 'decimal:2',
        'agency_discount' => 'decimal:2',
        'cash_discount' => 'decimal:2',
        'special_discount' => 'decimal:2',
        'premium_discount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(PrintingEstimateItem::class);
    }
}