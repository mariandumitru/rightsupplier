<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property string $city
 * @property string $country
 * @property string $state
 * @property string $country_code
 */
class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'country',
        'country_code',
        'state',
        'city',
        'continent',
        'region',
        'address',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function getCountry(): Country
    {
        return Country::where('name', $this->country)->firstOrFail();
    }
}
