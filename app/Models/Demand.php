<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

/**
 * @property Category    $category
 * @property Company     $company
 * @property int         $id
 * @property Company     $buyer
 * @property Collection  $leads
 * @property Subcategory $subcategory
 * @property string      $description
 */
class Demand extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'subcategory_id',
        'description',
        'quantity',
        'budget',
        'certifications',
        'specifications',
        'urgency_level', //urgent | low priority
        'order_frequency', //daily | weekly | twice a month | monthly

    ];

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public static function listForLeadsCreation(Offering $offering): Collection
    {
        return self::query()
                   ->where('subcategory_id', $offering->subcategory_id)
                   ->with('buyer:id')
                   ->get();
    }
}
