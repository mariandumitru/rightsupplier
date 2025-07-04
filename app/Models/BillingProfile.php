<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $registration_number
 * @property string $vat_number
 * @property User   $user
 * @property string $company_name
 */
class BillingProfile extends Model
{
    protected $fillable = [
        'user_id',
        'entity_type', // 'individual' or 'company'
        'registration_number', //CIF
        'vat_number', //CUI
        'company_name',
        'legal_representative',
        'vat_payer',
        'iban',
        'bank_name',
        'full_address',
        'phone',
        'post_code',
        'caen',
        'address',
        'state',
        'city',
        'country',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
