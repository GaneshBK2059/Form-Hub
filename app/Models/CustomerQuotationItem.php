<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerQuotationItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_quotation_id',
        'item_code',
        'description',
        'unit_rate',
        'remarks',
    ];

    protected $casts = [
        'unit_rate' => 'decimal:2',
    ];

    public function quotation()
    {
        return $this->belongsTo(CustomerQuotation::class);
    }
}