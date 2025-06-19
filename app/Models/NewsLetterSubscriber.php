<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsLetterSubscriber extends Model
{
    protected $fillable = [
        'email',
    ];

    protected $table = 'news_letter_subscribers';
}
