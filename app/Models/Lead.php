<?php

namespace App\Models;

use App\Enums\LeadStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property Company $supplier
 * @property Company $buyer
 * @property string  $status
 * @property array   $demand_ids
 */
class Lead extends Model
{
    use HasFactory;

    protected $casts = [
        'demands_ids' => 'array',
        'status'      => LeadStatus::class,
    ];

    protected $fillable = [
        'supplier_id',
        'buyer_id',
        'demands_ids',
        'status',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'supplier_id');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'buyer_id');
    }
}
