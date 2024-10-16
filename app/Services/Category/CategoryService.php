<?php

namespace App\Services\Category;

use App\Services\Category\CategoryServiceInterface;

class CategoryService implements CategoryServiceInterface
{

    public function getAllNamesAsString(): string
    {
        return implode(",", self::NAMES);
    }
}
