<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Laravel\Scout\Searchable;
use Spatie\Sitemap\Contracts\Sitemapable;
use Spatie\Sitemap\Tags\Sitemap;
use Spatie\Sitemap\Tags\Url;

/**
 * @property int        $id
 * @property Collection $subcategories
 */
class Category extends Model implements Sitemapable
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
        $array                  = $this->toArray();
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

    public function toSitemapTag(): Url|string|array
    {
        return Url::create(route('category.show', ['id' => $this->id]))
                  ->setLastModificationDate(Carbon::create($this->updated_at))
                  ->setChangeFrequency(Url::CHANGE_FREQUENCY_YEARLY)
                  ->setPriority(0.1);
    }
}
