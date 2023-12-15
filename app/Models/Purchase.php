<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'lead',
        'sum',
        'unit',
        'categories',
        'purchased_at'
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
