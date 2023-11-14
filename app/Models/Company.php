<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

/**
 * @property int        $id
 * @property string     $name
 * @property boolean    $has_details_completed
 * @property string     $email
 * @property User       $user
 * @property string     $description
 * @property string     $phone
 * @property string     $website
 * @property string     $tax_id
 * @property string     $vat_id
 * @property Collection $categories
 * @property bool       $is_active
 * @property Address    $address
 * @property string     $type
 * @property Collection $offeredCategories
 * @property Collection $requestedCategories
 */
class Company extends Model
{
    use HasFactory;

    const BUYER_TYPE    = 'buyer';
    const SUPPLIER_TYPE = 'supplier';
    const TYPES         = [self::SUPPLIER_TYPE, self::BUYER_TYPE];

    protected $fillable = [
        'type', //buyer, supplier
        'name',
        'email',
        'phone',
        'has_details_completed',
        'description',
        'website',
        'tax_id',
        'vat_id',
        'mcc',
        'is_active',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function hasAttribute(string $key): bool
    {
        return array_key_exists($key, $this->getAttributes());
    }

    public function address(): HasOne
    {
        return $this->hasOne(Address::class);
    }

    public function isActive(): bool
    {
        return $this->user->is_active;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function offeredCategories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'supplier_category', 'company_id', 'category_id');
    }

    public function requestedCategories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'buyer_category', 'company_id', 'category_id');
    }
}
