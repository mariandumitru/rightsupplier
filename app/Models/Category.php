<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Laravel\Scout\Searchable;

/**
 * @property int   $id
 * @property Collection $subcategories
 */
class Category extends Model
{
    use HasFactory, Searchable;

    protected $fillable = [
        'name',
        'name_ro',
        'description',
        'description_ro',
        'image_url',
    ];

    public function searchableAs(): string
    {
        return 'categories_index';
    }

    public function toSearchableArray(): array
    {
        $array = $this->toArray();
        $array['subcategories'] = $this->subcategories->toArray();

        return $array;
    }

    public function subcategories(): HasMany
    {
        return $this->hasMany(Subcategory::class);
    }

    public function demands(): HasMany
    {
        return $this->hasMany(Demand::class);
    }
}
