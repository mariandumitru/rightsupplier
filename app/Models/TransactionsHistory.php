<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionsHistory extends Model
{
    protected $table = 'transactions_history';

    protected $fillable = [
        'user_id',
        'lead_id',
        'product_type',
        'payment_type',
        'amount',
        'currency',
        'purchased_at',
    ];
}
