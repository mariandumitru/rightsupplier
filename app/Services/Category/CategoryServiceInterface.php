<?php

namespace App\Services\Category;

use App\Models\Category;

interface CategoryServiceInterface
{
    public const array NAMES_EN = [
        "Building materials",
        "Furniture & Decor",
        "Textile",
        "Kitchen equipment",
        "Tableware",
        "Electronic systems",
        "Bread & Pastries",
        "Beverages",
        "Hotel facilities & equipment",
        "Services",
        "Cleaning supplies",
        "Software",
        "Coffee Shop Equipment",
        "Fruits & Vegetables",
        "Meat and fish",
        "Dairy & Eggs",
        "Grocery",
    ];

    public const array NAMES_RO = [
        "Materiale de constructii",
        "Mobilier si decoratiuni",
        "Textile",
        "Echipamente bucatarie",
        "Vesela",
        "Sisteme electronice",
        "Paine si patiserie",
        "Bauturi",
        "Dotari hoteliere",
        "Servicii",
        "Articole de curătenie",
        "Software",
        "Echipamente cafenea",
        "Fructe si legume",
        "Carne si peste",
        "Lactate si oua",
        "Bacanie",
    ];

    public const array NAMES = [
        "Building materials",
        "Furniture & Decor",
        "Textile",
        "Kitchen equipment",
        "Tableware",
        "Electronic systems",
        "Bread & Pastries",
        "Beverages",
        "Hotel facilities & equipment",
        "Services",
        "Cleaning supplies",
        "Software",
        "Coffee Shop Equipment",
        "Fruits & Vegetables",
        "Meat and fish",
        "Dairy & Eggs",
        "Grocery",
        "Materiale de constructii",
        "Mobilier si decoratiuni",
        "Textile",
        "Echipamente bucatarie",
        "Vesela",
        "Sisteme electronice",
        "Paine si patiserie",
        "Bauturi",
        "Dotari hoteliere",
        "Servicii",
        "Articole de curătenie",
        "Software",
        "Echipamente cafenea",
        "Fructe si legume",
        "Carne si peste",
        "Lactate si oua",
        "Bacanie",
    ];

    public static function getAllNamesAsString(): string;

    public function getIndexData(): array;
    public function getShowData(Category $category, string $slug): array;
    public function create(array $validated): Category;
}
