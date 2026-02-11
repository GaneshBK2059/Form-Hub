<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceScheduleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'price_schedule_id',
        'serial_no',
        'item_description',
        'country_of_origin',
        'quantity',
        'unit_price',
        'total_price',
        'price_in_words',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function priceSchedule(): BelongsTo
    {
        return $this->belongsTo(PriceSchedule::class);
    }

    // Accessor for formatted unit price
    public function getFormattedUnitPriceAttribute()
    {
        return 'NRs ' . number_format($this->unit_price, 2);
    }

    // Accessor for formatted total price
    public function getFormattedTotalPriceAttribute()
    {
        return 'NRs ' . number_format($this->total_price, 2);
    }

    // Calculate total price
    public function calculateTotal()
    {
        return $this->quantity * $this->unit_price;
    }
}