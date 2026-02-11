<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerQuotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'districts_to_cover',
        'vat_applicable',
        'other_taxes_details',
        'quote_validity_requirements',
        'vendor_eligibility_requirements',
        'subtotal',
        'grand_total',
    ];

    protected $casts = [
        'date' => 'date',
        'vat_applicable' => 'boolean',
        'quote_validity_requirements' => 'array',
        'vendor_eligibility_requirements' => 'array',
        'subtotal' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(CustomerQuotationItem::class);
    }
}