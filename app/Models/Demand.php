<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property Category $category
 * @property Company  $company
 * @property int      $id
 * @property Company  $buyer
 * @property Collection    $leads
 */
class Demand extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'company_id',
        'description',
        'establishment_status',
    ];

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }
}
