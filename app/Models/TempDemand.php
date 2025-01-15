<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempDemand extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'category_id',
        'subcategory_id',
        'description',
        'quantity',
        'budget',
        'certifications',
        'specifications',
        'urgency_level',
        'order_frequency',
    ];
}
