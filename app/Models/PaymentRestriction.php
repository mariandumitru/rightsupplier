<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\Product;
use Illuminate\Database\Eloquent\Model;

class PaymentRestriction extends Model
{
    protected $fillable = [
        'payment_method',
        'product',
        'is_allowed',
        'start_at',
        'end_at',
    ];

    protected $casts = [
        'is_allowed' => 'bool',
        'start_at'   => 'datetime',
        'end_at'     => 'datetime',
    ];

    public static function hasCardRestrictionForCredits(): bool
    {
        return self::where('payment_method', PaymentMethod::Card->value)
                   ->where('product', Product::Credits->value)
                   ->where('is_allowed', false)
                   ->exists();
    }
}
