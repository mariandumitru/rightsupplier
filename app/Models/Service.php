<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory;

    public const NAMES = [
        'Construction & Infrastructure' => ['Architectural Services', 'Plumbing Services', 'Electrical Services', 'Interior Design Services'],
        'Professional Services' => ['Accounting & Bookkeeping', 'Legal Services', 'Marketing & Advertising', 'HR & Staffing', 'IT & Software Services']
    ];

    protected $fillable = [
        'category_id',
        'name',
        'description',
    ];

    public function suppliers(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('price');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
