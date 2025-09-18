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
        'is_active',
        'locations',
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

    public function address(): HasOne
    {
        return $this->hasOne(Address::class);
    }

    public function isActive(): bool
    {
        return $this->user->is_active;
    }

    public function offerings(): HasMany
    {
        return $this->hasMany(Offering::class);
    }

    public function demands(): HasMany
    {
        return $this->hasMany(Demand::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'supplier_id');
    }

    public function hasLeads(): bool
    {
        return $this->leads->isNotEmpty();
    }

    /**
     * transactions
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * only searches without results
     */
    public function searches(): HasMany
    {
        return $this->hasMany(Search::class);
    }

    public function pendingSubcategories(): HasMany
    {
        return $this->hasMany(PendingSubcategory::class);
    }

    public function opportunities(): HasMany
    {
        return $this->hasMany(Opportunity::class, 'supplier_id');
    }

    public function lockedLeads(): Collection
    {
        return $this->leads()->where('status', 'locked')->get();
    }

    public function unlockedLeads(): Collection
    {
        return $this->leads()->where('status', 'unlocked')->get();
    }

    public function subtractCredits(int $amount): void
    {
        $currentBalance = $this->credits - $amount;
        $this->update(['credits' => $currentBalance]);
    }

    public function addCredits(int $amount): void
    {
        $currentBalance = $this->credits + $amount;
        $this->update(['credits' => $currentBalance]);
    }

    public function isSameCompany(int $companyId): bool
    {
        return $this->id === $companyId;
    }
}
