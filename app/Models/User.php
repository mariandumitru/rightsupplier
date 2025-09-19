<?php

namespace App\Models;

use App\Services\User\UserServiceInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property boolean             $is_admin
 * @property int                 $company_id
 * @property string              $first_name
 * @property string              $last_name
 * @property int                 $id
 * @property string              $email
 * @property Company|null        $company
 * @property string              $fullName
 * @property bool                $is_active
 * @property string              $stripe_id
 * @property Collection          $settings
 * @property string|null         $deleted_at
 * @property BillingProfile|null $billingProfile
 * @property Collection          $creditsHistory
 * @method static create(array $validated)
 */
class User extends Authenticatable implements HasMedia
{
    use HasApiTokens, HasFactory, Notifiable, InteractsWithMedia, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'company_id',
        'stripe_id',
        'email',
        'password',
        'is_admin',
        'deleted_at',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at'           => 'datetime',
        'password'                    => 'hashed',
        'completed_stripe_onboarding' => 'bool',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function getFullName(): string
    {
        return sprintf('%s %s', $this->first_name, $this->last_name);
    }

    public function isAdmin(): bool
    {
        return $this->is_admin == true;
    }

    public function isSupplier(): bool
    {
        return $this->hasRole(UserServiceInterface::ROLE_SELLER);
    }

    public function isClient(): bool
    {
        return $this->hasRole(UserServiceInterface::ROLE_BUYER);
    }

    public function settings(): HasMany
    {
        return $this->hasMany(Setting::class);
    }

    public function getLanguage(): string
    {
        $setting = $this->settings->where('name', 'language')->first();
        if ($setting instanceof Setting) {
            return $setting->value;
        }

        return "ro";
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function campaigns(): BelongsToMany
    {
        return $this->belongsToMany(Campaign::class)->withTimestamps()->withPivot('awarded_at');
    }

    public function bonuses(): HasMany
    {
        return $this->hasMany(Bonus::class);
    }

    public function billingProfile(): HasOne
    {
        return $this->hasOne(BillingProfile::class);
    }

    public static function admin(): ?User
    {
        return User::where('email', env('ADMIN_EMAIL'))->first();
    }

    public function creditsHistory(): HasMany
    {
        return $this->hasMany(CreditsHistory::class);
    }

    public function transaction(): HasMany
    {
        return $this->hasMany(TransactionsHistory::class);
    }
}
