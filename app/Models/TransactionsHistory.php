<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionsHistory extends Model
{
    protected $table = 'transactions_history';

    protected $fillable = [
        'user_id',
        'lead_id',
        'product_type',
        'payment_type',
        'price',
        'currency',
        'purchased_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function hasLead(): bool
    {
        return $this->lead_id !== null;
    }
}
