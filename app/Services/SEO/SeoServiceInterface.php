<?php

namespace App\Services\SEO;

use App\Models\Category;
use App\Models\Post;

interface SeoServiceInterface
{
    const int DESCRIPTION_MAX_LENGTH  = 145;
    const int POST_SUMMARY_MAX_LENGTH = 160;

    public function getHomepageMetaTags(): array;

    public function getCategoriesIndexMetaTags(): array;

    public function getCategoryShowMetaTags(Category $category): array;

    public function getCreditsMetaTags(): array;

    public function getLeadCostsMetaTags(): array;

    public function getBlogIndexMetaTags(): array;

    public function getPostMetaTags(Post $post): array;
}
