<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property Company $supplier
 * @property Company $buyer
 * @property string  $status
 * @property array   $demand_ids
 */
class Lead extends Model
{
    use HasFactory;

    protected $casts = ['demands_ids' => 'array'];

    protected $fillable = [
        'supplier_id',
        'buyer_id',
        'demands_ids',
        'status',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'supplier_id');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'buyer_id');
    }

    public function demands(): BelongsToMany
    {
        return $this->belongsToMany(Demand::class, 'demand_lead');
    }

    public function subcategories(): Collection
    {
        return $this->demands
            ->pluck('subcategory')
            ->filter()
            ->unique('id')
            ->values();
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }
}

