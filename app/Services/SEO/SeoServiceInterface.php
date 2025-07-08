<?php

namespace App\Services\SEO;

use App\Models\Category;

interface SeoServiceInterface
{
    const int DESCRIPTION_MAX_LENGTH = 145;

    public function getHomepageMetaTags(): array;

    public function getCategoriesIndexMetaTags(): array;

    public function getCategoryShowMetaTags(Category $category): array;

    public function getCreditsMetaTags(): array;

    public function getLeadCostsMetaTags(): array;
}
