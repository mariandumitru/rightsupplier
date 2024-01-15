<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
 * @property int        $credits
 * @property Address    $address
 * @property string     $type
 * @property Collection $offerings
 * @property Collection $demands
 * @property Collection $leads
 * @property Collection $purchases
 */
class Company extends Model
{
    use HasFactory;

    protected $fillable = [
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
        'credits',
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

    public function offerings(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'offerings', 'company_id', 'subcategory_id')
                    ->using(Offering::class);
    }

    public function demands(): HasMany
    {
        return $this->hasMany(Demand::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }
}
