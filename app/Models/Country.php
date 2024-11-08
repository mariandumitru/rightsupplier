<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

/**
 * @property Collection<State> $states
 * @property Collection<City> $cities
 * @property string $iso2
 * @property string $name
 * @property string $status
 * @property string $phone_code
 * @property string $region
 * @property string $subregion
 * @property string $emoji
 */
class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'iso2',
        'name',
        'status',
        'phone_code',
        'region',
        'subregion',
        'emoji',
    ];

    public $timestamps = false;

    public function states(): HasMany
    {
        return $this->hasMany(State::class, 'country_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function cities(): HasMany
    {
        return $this->hasMany(City::class, 'country_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function timezones(): HasMany
    {
        return $this->hasMany(Timezone::class, 'country_id', 'id');
    }

    /**
     * @return HasOne
     */
    public function currency(): HasOne
    {
        return $this->hasOne(Currency::class, 'country_id', 'id');
    }
}
