<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialProposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'company_name',
        'notes',
        'terms',
    ];

    protected $casts = [
        'date' => 'date',
        'terms' => 'array',
    ];

    public function routes()
    {
        return $this->hasMany(FinancialProposalRoute::class);
    }
}