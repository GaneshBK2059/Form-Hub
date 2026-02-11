<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class PriceSchedule extends Model
{
    use HasFactory; // Remove SoftDeletes

    protected $fillable = [
        'reference_no',
        'bidder_name',
        'invitation_no',
        'signed_by',
        'capacity',
        'organization',
        'bid_date',
        'total',
        'vat',
        'grand_total',
        'notes',
        'status',
    ];

    protected $casts = [
        'bid_date' => 'date',
        'total' => 'decimal:2',
        'vat' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    protected $appends = [
        'status_color',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(PriceScheduleItem::class);
    }

    // Accessor for status color
    public function getStatusColorAttribute()
    {
        return match($this->status ?? 'draft') {
            'submitted' => 'success',
            'draft' => 'warning',
            'updated' => 'info',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }

    // Get items count
    public function getItemsCountAttribute()
    {
        return $this->items()->count();
    }

    protected static function boot()
    {
        parent::boot();

        // Generate reference number before creating
        static::creating(function ($model) {
            if (empty($model->reference_no)) {
                $model->reference_no = 'PS-' . date('Ymd') . '-' . strtoupper(Str::random(6));
            }
            
            // Set default status if not provided
            if (empty($model->status)) {
                $model->status = 'draft';
            }
        });
    }
}