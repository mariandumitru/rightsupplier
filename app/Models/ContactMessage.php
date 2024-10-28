<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $full_name
 * @property string $company
 * @property string $email
 * @property string $subject
 * @property string $message
 */
class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'company',
        'email',
        'subject',
        'message',
    ];
}
