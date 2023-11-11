<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property boolean      $is_admin
 * @property int          $company_id
 * @property string       $first_name
 * @property string       $last_name
 * @property boolean      $stripe_account_enabled
 * @property int          $id
 * @property string       $stripe_account_id
 * @property string       $stripe_customer_id
 * @property string       $email
 * @property Company|null $company
 * @property string       $fullName
 * @property bool         $is_active
 * @method static create(array $validated)
 */
class User extends Authenticatable implements HasMedia
{
    use HasApiTokens, HasFactory, Notifiable, InteractsWithMedia;

    public array $translatable = ['name'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'company_id',
        'email',
        'stripe_account_id',
        'stripe_customer_id',
        'stripe_account_enabled',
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

    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn() => sprintf(
                '%s %s',
                $this->attributes['first_name'],
                $this->attributes['last_name']
            ),
            set: fn(int $value) => $value
        );
    }
}

