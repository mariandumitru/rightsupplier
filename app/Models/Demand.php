<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property Category    $category
 * @property Company     $company
 * @property int         $id
 * @property Company     $buyer
 * @property Collection  $leads
 * @property Subcategory $subcategory
 * @property int   $user_id
 */
class Demand extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_id',
        'subcategory_id',
        'description',
        'quantity',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }
}
