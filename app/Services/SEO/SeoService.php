<?php

namespace App\Services\SEO;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\App;

class SeoService implements SeoServiceInterface
{
    public function getHomepageMetaTags(): array
    {
        return [
            'metaDescription' => __('seo.homepage.description'),
            'metaTitle'       => __('seo.homepage.title'),
            'ogImage'         => sprintf('%s/seo/homepage_og_image.png', config('filesystems.disks.s3.base_url')),
            'ogUrl'           => config('app.url'),
        ];
    }

    public function getCategoriesIndexMetaTags(): array
    {
        $metaDescription = $this->getCategoriesIndexDescription();
        $metaTitle       = $this->getCategoriesIndexTitle();
        $ogImage         = sprintf('%s/seo/categories_og_image.png', config('filesystems.disks.s3.base_url'));
        $ogUrl           = sprintf('%s/categories', config('app.url'));

        return [
            'metaDescription' => $metaDescription,
            'metaTitle'       => $metaTitle,
            'ogImage'         => $ogImage,
            'ogUrl'           => $ogUrl,
        ];
    }

    public function getCategoryShowMetaTags(Category $category): array
    {
        $metaDescription = $this->getCategoryShowDescription($category);
        $metaTitle       = $this->getCategoryShowTitle($category);
        $ogImage         = $category->image_url;
        $ogUrl           = sprintf('%s/categories/%s', config('app.url'), $category->slug);

        return [
            'metaDescription' => $metaDescription,
            'metaTitle'       => $metaTitle,
            'ogImage'         => $ogImage,
            'ogUrl'           => $ogUrl,
        ];
    }

    public function getCategoryShowTitle(Category $category): string
    {
        return __('seo.categories.show.title', ['category' => $category->displayName()]);
    }

    public function getCategoriesIndexTitle(): string
    {
        return __('seo.categories.index.title');
    }

    public function getCategoriesIndexDescription(): string
    {
        return __('seo.categories.index.description');
    }

    public function getCreditsMetaTags(): array
    {
        return [
            'metaDescription' => __('seo.credits.description'),
            'metaTitle'       => __('seo.credits.title'),
            'ogImage'         => sprintf('%s/seo/credits_og_image.png', config('filesystems.disks.s3.base_url')),
            'ogUrl'           => sprintf('%s/credits', config('app.url')),
        ];
    }

    public function getLeadCostsMetaTags(): array
    {
        return [
            'metaDescription' => __('seo.lead_costs.description'),
            'metaTitle'       => __('seo.lead_costs.title'),
            'ogImage'         => sprintf('%s/seo/pricing.png', config('filesystems.disks.s3.base_url')),
            'ogUrl'           => sprintf('%s/pricing', config('app.url')),
        ];
    }

    public function getBlogIndexMetaTags(): array
    {
        return [
            'metaDescription' => __('seo.blog.description'),
            'metaTitle'       => __('seo.blog.title'),
            'ogImage'         => sprintf('%s/seo/right_supplier_blog.png', config('filesystems.disks.s3.base_url')),
            'ogUrl'           => sprintf('%s/blog', config('app.url')),
        ];
    }

    public function getPostMetaTags(Post $post): array
    {
        $description = $post->summary;

        if (mb_strlen($description) > self::POST_SUMMARY_MAX_LENGTH) {
            $description = mb_substr($description, 0, self::POST_SUMMARY_MAX_LENGTH);
        }

        return [
            'metaDescription' => __('seo.post.description', ['summary' => $description]),
            'metaTitle'       => __('seo.post.title', ['title' => $post->title]),
            'ogImage'         => $post->image_url,
            'ogUrl'           => sprintf('%s/blog/%s', config('app.url'), $post->slug),
        ];
    }

    private function getCategoryShowDescription(Category $category): string
    {
        $categoryName = $category->displayName();

        $subcategoryNames = $category->subcategories
            ->map(fn($subcategory) => $subcategory->displayName())
            ->toArray();

        $allSubcategories = implode(', ', $subcategoryNames);
        $ending           = App::isLocale('ro') ? ' si altele' : ' and more';

        $description = __('seo.categories.show.description', [
            'category'      => $categoryName,
            'subcategories' => sprintf('%s', $allSubcategories),
        ]);

        if (mb_strlen($description) > self::DESCRIPTION_MAX_LENGTH) {
            $description = mb_substr($description, 0, self::DESCRIPTION_MAX_LENGTH);
        }

        return sprintf('%s%s', $description, $ending);
    }
}
