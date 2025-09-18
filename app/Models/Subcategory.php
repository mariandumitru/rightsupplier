<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;
use Laravel\Scout\Searchable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property int      $id
 * @property Category $category
 * @property string   $name
 * @property string   $name_ro
 * @property string   $image_url
 */
class Subcategory extends Model implements HasMedia
{
    use HasFactory, Searchable, InteractsWithMedia;

    protected $fillable = [
        'category_id',
        'name',
        'name_ro',
        'description',
        'description_ro',
        'image_url',
    ];

    protected $touches = ['category'];

    public function searchableAs(): string
    {
        return 'subcategories_index';
    }

    public function toSearchableArray(): array
    {
        $array             = $this->toArray();
        $array['category'] = $this->category->toArray();

        return $array;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function offerings(): HasMany
    {
        return $this->hasMany(Offering::class);
    }

    public function tempOfferings(): HasMany
    {
        return $this->hasMany(TempOffering::class);
    }

    public function demands(): HasMany
    {
        return $this->hasMany(Demand::class);
    }

    public function tempDemands(): HasMany
    {
        return $this->hasMany(TempDemand::class);
    }

    public function displayName(): string
    {
        return App::isLocale('ro') ? $this->name_ro : $this->name;
    }

    public function displayDescription(): string
    {
        if (is_null($this->description_ro) && is_null($this->description)) {
            return '';
        }

        if (App::isLocale('ro') && !is_null($this->description_ro)) {
            return '';
        }

        if (is_null($this->description)) {
            return '';
        }

        return App::isLocale('ro') ? $this->description_ro : $this->description;
    }
}
