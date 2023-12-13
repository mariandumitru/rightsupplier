<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property Demand $demand
 * @property string $status
 */
class Lead extends Model
{
    use HasFactory;

    protected $fillable = ['company_id', 'demand_id', 'status'];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function demand(): BelongsTo
    {
        return $this->belongsTo(Demand::class);
    }
}
