<?php

namespace App\Services\SEO;

use App\Models\Category;
use App\Services\Category\CategoryServiceInterface;

class CategorySeoService implements CategorySeoServiceInterface
{
    public function __construct(private readonly CategoryServiceInterface $categoryService)
    {
    }

    public function getIndexMetaTags(?string $title = null): array
    {
        $metaDescription = $this->getIndexDescription();
        $metaKeywords    = $this->getIndexKeywords();
        $metaTitle       = $this->getIndexTitle($title);
        $ogImage         = 'https://rightsupplier.fra1.cdn.digitaloceanspaces.com/categories/catgeories.webp';
        $ogUrl           = 'https://rightsupplier.eu/categories';

        return [
            'metaDescription' => $metaDescription,
            'metaKeywords'    => $metaKeywords,
            'metaTitle'       => $metaTitle,
            'ogImage'         => $ogImage,
            'ogUrl'           => $ogUrl,
        ];
    }

    public function getShowMetaTags(Category $category): array
    {
        $metaDescription = $this->getShowDescription($category);
        $metaKeywords    = $this->getShowKeywords($category);
        $metaTitle       = $this->getShowTitle($category);
        $ogImage         = $category->image_url;
        $ogUrl           = sprintf('https://rightsupplier.eu/categories/%s', $category->slug);

        return [
            'metaDescription' => $metaDescription,
            'metaKeywords'    => $metaKeywords,
            'metaTitle'       => $metaTitle,
            'ogImage'         => $ogImage,
            'ogUrl'           => $ogUrl,
        ];
    }

    public function getShowTitle(Category $category): string
    {
        return sprintf('Best suppliers for %s - Cei mai buni furnizori pentru %s | RightSupplier', $category->name, $category->name_ro);
    }

    public function getShowDescription(Category $category): string
    {
        return sprintf(
            'Find the best suppliers for %s on RightSupplier. We connect you with top suppliers for your business. Gaseste cei mai buni furnizori pentru %s pe RightSupplier. Te conectam cu furnizori de top pentru restaurantul hotelul sau cafeneaua ta.',
            $category->name,
            $category->name_ro,
        );
    }

    public function getShowKeywords(Category $category): string
    {
        return sprintf(
            '%s, %s, suppliers, horeca suppliers, products, furnizori, produse, restaurant, hotel, coffee shop, cafenea',
            $category->name,
            $category->name_ro,
        );
    }

    public function getIndexTitle(?string $title = null): string
    {
        if (empty($title)) {
            return 'RightSupplier - Best Suppliers for HoReCa and Hospitality Businesses';
        }

        return sprintf('RightSupplier %s', $title);
    }

    public function getIndexDescription(): string
    {
        return sprintf(
            'Find the best suppliers for %s on RightSupplier. We connect you with top suppliers for your business. Gaseste cei mai buni furnizori pe RightSupplier. Te conectam cu furnizori de top pentru afacerea ta HoReCa.',
            $this->categoryService->getAllNamesAsString()
        );
    }

    public function getIndexKeywords(): string/**/
    {
        return sprintf(
            '%s, suppliers, horeca suppliers, products, furnizori, produse, restaurant, hotel, coffee shop, cafenea',
            $this->categoryService->getAllNamesAsString()
        );
    }
}
