<?php

namespace App\Models;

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
}
