<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Opportunity extends Model
{
    protected $fillable = [
        'offering_id',
        'demand_id',
        'supplier_id',
        'category_id',
        'is_locked',
    ];

    public function offering(): BelongsTo
    {
        return $this->belongsTo(Offering::class);
    }

    public function demand(): BelongsTo
    {
        return $this->belongsTo(Demand::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'supplier_id');
    }

    public function buyer(): HasOneThrough
    {
        return $this->hasOneThrough(
            Company::class,
            Demand::class,
            'id',
            'id',
            'demand_id',
            'company_id'
        );
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
