<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrintingEstimateItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'printing_estimate_id',
        'description',
        'unit',
        'quantity',
        'rate_in_rs',
        'rate_in_amount',
        'total_amount',
        'remarks',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'rate_in_rs' => 'decimal:2',
        'rate_in_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function estimate()
    {
        return $this->belongsTo(PrintingEstimate::class);
    }
}