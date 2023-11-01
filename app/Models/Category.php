<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
