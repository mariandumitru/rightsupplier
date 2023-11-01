<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    public const NAMES = [
    'Construction & Infrastructure',
    'Furniture & Decor',
    'Kitchen Equipment',
    'Tableware',
    'Bedding & Linens',
    'Electronics & Appliances',
    'Food & Beverages',
    'Cleaning Supplies',
    'Professional Services',
    'Miscellaneous Supplies'
];

    protected $fillable = [
        'name',
        'description'
    ];
}
