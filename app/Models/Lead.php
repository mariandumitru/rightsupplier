<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

/**
 * @property Company $supplier
 * @property Company $buyer
 * @property string  $status
 */
class Lead extends Model
{
    protected $fillable = [
        'supplier_id',
        'buyer_id',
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

    public function getSubcategoriesNames(): string
    {
        $subcategoriesNames = $this->demands
            ->map(fn($d) => $d->subcategory?->displayName())
            ->filter()
            ->unique()
            ->values()
            ->all();

        return implode(', ', $subcategoriesNames);
    }

    public function getDemandsDescriptions(): array
    {
        return $this->demands
            ->pluck('description')
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
