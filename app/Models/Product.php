<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    use HasFactory;

    public const NAMES = [
        'Construction & Infrastructure' => ['Building Materials', 'Windows & Doors'],
        'Furniture & Decor' => ['Chairs & Tables', 'Sofas', 'Beds', 'Curtains & Blinds', 'Rugs & Carpets', 'Wall Art & Decorations'],
        'Kitchen Equipment' => ['Ovens & Ranges', 'Refrigerators', 'Coffee Machines', 'Dishwashers', 'Cookware', 'Cutlery'],
        'Tableware' => ['Plates & Bowls', 'Glasses & Mugs', 'Cutlery', 'Serving Dishes', 'Tablecloths & Napkins'],
        'Bedding & Linens' => ['Sheets & Pillowcases', 'Comforters & Duvets', 'Pillows', 'Mattresses', 'Blankets'],
        'Electronics & Appliances' => ['Televisions', 'Air Conditioners & Heaters', 'Vacuum Cleaners', 'Sound Systems'],
        'Food & Beverages' => ['Fresh Produce', 'Dairy Products', 'Meat & Poultry', 'Seafood', 'Beverages', 'Baked Goods'],
        'Cleaning Supplies' => ['Detergents & Soaps', 'Brooms & Mops', 'Disinfectants', 'Trash Bags'],
        'Miscellaneous Supplies' => ['Stationery', 'Uniforms & Apparel', 'Signage & Banners', 'First Aid Kits', 'Toiletries']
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
