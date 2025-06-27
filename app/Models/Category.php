<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Laravel\Scout\Searchable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sitemap\Contracts\Sitemapable;
use Spatie\Sitemap\Tags\Url;

/**
 * @property int        $id
 * @property Collection $subcategories
 * @property string     $image_url
 * @property string     $slug
 * @property string     $name
 * @property string     $name_ro
 */
class Category extends Model implements Sitemapable, HasMedia
{
    use HasFactory, Searchable, InteractsWithMedia;

    protected $fillable = [
        'name',
        'name_ro',
        'slug',
        'description',
        'description_ro',
        'image_url',
        'position',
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

    public function pendingSubcategories(): HasMany
    {
        return $this->hasMany(PendingSubcategory::class);
    }

    public function toSitemapTag(): Url|string|array
    {
        return Url::create(route('category.show', ['slug' => $this->slug]))
                  ->setLastModificationDate(Carbon::create($this->updated_at))
                  ->setChangeFrequency(Url::CHANGE_FREQUENCY_YEARLY)
                  ->setPriority(0.1);
    }

    public function displayName(): string
    {
        return App::isLocale('ro') ? $this->name_ro : $this->name;
    }

    public function displayDescription(): string
    {
        if (App::isLocale('ro') && is_null($this->description_ro)) {
            return '';
        }

        if (!App::isLocale('ro') && is_null($this->description)) {
            return '';
        }

        return App::isLocale('ro') ? $this->description_ro : $this->description;
    }

    public function offerings(): HasManyThrough
    {
        return $this->hasManyThrough(Offering::class, Subcategory::class);
    }

    public function demands(): HasManyThrough
    {
        return $this->hasManyThrough(Demand::class, Subcategory::class);
    }

    public function hasSubcategories(): bool
    {
        return $this->subcategories()->exists();
    }
}
