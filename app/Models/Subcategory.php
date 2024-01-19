<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 */
class Subcategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'image_url',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function offerings(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'offerings', 'subcategory_id', 'company_id')
                    ->using(Offering::class);
    }

    public function scopeSearch($query, $keyword)
    {
        return $query->where('name', 'LIKE', "%{$keyword}%")
                     ->orWhere('description', 'LIKE', "%{$keyword}%")
                     ->orWhereHas('category', function ($query) use ($keyword) {
                         $query->where('name', 'LIKE', "%{$keyword}%")
                               ->orWhere('description', 'LIKE', "%{$keyword}%");
                     })
                     ->with('category');
    }
}
