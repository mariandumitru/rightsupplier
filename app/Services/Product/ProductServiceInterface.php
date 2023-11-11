<?php

namespace App\Services\Product;

use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Collection;

interface ProductServiceInterface
{
    public const NAMES = [
        'Construction & Infrastructure Supplier' => ['Building Materials', 'Windows & Doors'],
        'Construction & Infrastructure Services' => ['Architectural Services', 'Plumbing Services', 'Electrical Services', 'Interior Design Services'],
        'Furniture & Decor' => ['Chairs & Tables', 'Sofas', 'Beds', 'Curtains & Blinds', 'Rugs & Carpets', 'Wall Art & Decorations'],
        'Kitchen Equipment' => ['Ovens & Ranges', 'Refrigerators', 'Coffee Machines', 'Dishwashers', 'Cookware', 'Cutlery'],
        'Tableware' => ['Plates & Bowls', 'Glasses & Mugs', 'Cutlery', 'Serving Dishes', 'Tablecloths & Napkins'],
        'Bedding & Linens' => ['Sheets & Pillowcases', 'Comforters & Duvets', 'Pillows', 'Mattresses', 'Blankets'],
        'Electronics & Appliances' => ['Televisions', 'Air Conditioners & Heaters', 'Vacuum Cleaners', 'Sound Systems'],
        'Food & Beverages' => ['Fresh Produce', 'Dairy Products', 'Meat & Poultry', 'Seafood', 'Beverages', 'Baked Goods'],
        'Cleaning Supplies' => ['Detergents & Soaps', 'Brooms & Mops', 'Disinfectants', 'Trash Bags'],
        'Miscellaneous Supplies' => ['Stationery', 'Uniforms & Apparel', 'Signage & Banners', 'First Aid Kits', 'Toiletries'],
        'Professional Services' => ['Accounting & Bookkeeping', 'Legal Services', 'Marketing & Advertising', 'HR & Staffing', 'IT & Software Services']
    ];

    public function getProductsByCategory(Category $category): Collection;
    public function createProduct(array $data): void;
    public function updateProduct(int $id, array $data): void;
}
