<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationHistory extends Model
{
    use HasFactory;

    protected $table = 'notifications_history';

    protected $fillable = [
        'user_id',
        'name',
        'channel', //email or sms
        'country',
        'status',
        'start_at', //nullable
        'end_at', // nullable
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
