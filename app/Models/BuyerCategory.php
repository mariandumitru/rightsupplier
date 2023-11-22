<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class BuyerCategory extends Pivot
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'category_id',
        'company_id',
        'description',
        'establishment_status',
    ];

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
