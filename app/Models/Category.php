<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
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
 */
class Category extends Model implements Sitemapable, HasMedia
{
    use HasFactory, Searchable, InteractsWithMedia;

    public const array NAMES_EN = [
        "Building materials",
        "Furniture & Decor",
        "Textile",
        "Kitchen equipment",
        "Tableware",
        "Electronic systems",
        "Bread & Pastries",
        "Beverages",
        "Hotel facilities & equipment",
        "Services",
        "Cleaning supplies",
        "Software",
        "Coffee Shop Equipment",
        "Fruits & Vegetables",
        "Meat and fish",
        "Dairy & Eggs",
        "Grocery",
    ];

    public const array NAMES_RO = [
        "Materiale de constructii",
        "Mobilier si decoratiuni",
        "Textile",
        "Echipamente bucatarie",
        "Vesela",
        "Sisteme electronice",
        "Paine si patiserie",
        "Bauturi",
        "Dotari hoteliere",
        "Servicii",
        "Articole de curătenie",
        "Software",
        "Echipamente cafenea",
        "Fructe si legume",
        "Carne si peste",
        "Lactate si oua",
        "Bacanie",
    ];

    public const array NAMES = [
        "Building materials",
        "Furniture & Decor",
        "Textile",
        "Kitchen equipment",
        "Tableware",
        "Electronic systems",
        "Bread & Pastries",
        "Beverages",
        "Hotel facilities & equipment",
        "Services",
        "Cleaning supplies",
        "Software",
        "Coffee Shop Equipment",
        "Fruits & Vegetables",
        "Meat and fish",
        "Dairy & Eggs",
        "Grocery",
        "Materiale de constructii",
        "Mobilier si decoratiuni",
        "Textile",
        "Echipamente bucatarie",
        "Vesela",
        "Sisteme electronice",
        "Paine si patiserie",
        "Bauturi",
        "Dotari hoteliere",
        "Servicii",
        "Articole de curătenie",
        "Software",
        "Echipamente cafenea",
        "Fructe si legume",
        "Carne si peste",
        "Lactate si oua",
        "Bacanie",
    ];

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

    public function demands(): HasMany
    {
        return $this->hasMany(Demand::class);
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
}
