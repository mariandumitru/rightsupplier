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
 */
class Lead extends Model
{
    use HasFactory;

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

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public static function alreadyExists(Demand $demand, int $supplierId): bool
    {
        return self::query()
                   ->where('supplier_id', $supplierId)
                   ->where('buyer_id', $demand->company_id)
                   ->whereHas('demands', fn($q) => $q->where('demands.id', $demand->id))
                   ->exists();
    }
}

