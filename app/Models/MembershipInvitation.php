<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @property string $receiver_email
 * @property string $receiver_name
 */
class MembershipInvitation extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'company_id', //nullable
        'name', //eg: membership invitation email
        'channel', //email or sms
        'receiver_name',
        'receiver_email', //in case of membership invitation email we don't have a user yet
        'phone',
        'country',
        'status',
    ];
}
