<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 */
class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image_url',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function offerings(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'offerings', 'category_id', 'company_id')
                    ->using(Offering::class);
    }

    public function demands(): HasMany
    {
        return $this->hasMany(Demand::class);
    }
}
