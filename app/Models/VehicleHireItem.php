<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleHireItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_hire_id',
        'description',
        'from_location',
        'to_location',
        'rate_per_tips',
        'night_stay',
        'remarks',
        'quantity',
        'total',
    ];

    protected $casts = [
        'rate_per_tips' => 'decimal:2',
        'night_stay' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function vehicleHire(): BelongsTo
    {
        return $this->belongsTo(VehicleHire::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($item) {
            $item->total = $item->rate_per_tips * $item->quantity;
        });
    }
}