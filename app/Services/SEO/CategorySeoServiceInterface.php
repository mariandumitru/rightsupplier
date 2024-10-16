<?php

namespace App\Services\SEO;

use App\Models\Category;

interface CategorySeoServiceInterface
{
    public function getIndexMetaTags(?string $title = null): array;

    public function getIndexTitle(string $title): string;

    public function getIndexDescription(): string;

    public function getIndexKeywords(): string;

    public function getShowMetaTags(Category $category): array;
    public function getShowTitle(Category $category): string;
    public function getShowDescription(Category $category): string;
    public function getShowKeywords(Category $category): string;
}
