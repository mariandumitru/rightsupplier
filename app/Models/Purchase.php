<?php

namespace App\Models;

use App\Enums\PaymentType;
use App\Enums\PurchaseType;
use App\Enums\Currency as CurrencyType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property Company $company
 * @property int     $price
 */
class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'lead_id',
        'type',
        'price',
        'payment_type',
        'currency',
        'purchased_at',
    ];

    protected $casts = [
        'type'         => PurchaseType::class,
        'payment_type' => PaymentType::class,
        'currency'     => CurrencyType::class,
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function isLeadType(): bool
    {
        return $this->type === PurchaseType::Lead;
    }

    public function isCreditPackType(): bool
    {
        return $this->type === PurchaseType::CreditPack;
    }
}
