<?php

namespace App\Services\SEO;

use App\Models\Category;
use App\Services\Category\CategoryService;

class SeoService implements SeoServiceInterface
{
    public function getIndexMetaTags(?string $title = null): array
    {
        $metaDescription = $this->getIndexDescription();
        $metaKeywords    = $this->getIndexKeywords();
        $metaTitle       = $this->getIndexTitle($title);
        $ogImage         = 'https://rightsupplier-prod.s3.eu-central-1.amazonaws.com/categories/categories.png';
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
        return sprintf('Find %s suppliers for your restaurant, hotel, café, or catering business in Romania or Europe | Gaseste furnizori de %s pentru restaurantul, hotelul sau cafeneaua ta pe RightSupplier', $category->name, $category->name_ro);
    }

    public function getShowDescription(Category $category): string
    {
        return sprintf(
            'Find the best %s suppliers for Restaurants, Hotels, Cafés in Romania & Europe on RightSupplier. Gaseste cei mai buni furnizori de %s pentru restaurant, hoteluri si cafenele pe RightSupplier',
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
            CategoryService::getAllNamesAsString()
        );
    }

    public function getIndexKeywords(): string/**/
    {
        return sprintf(
            '%s, suppliers, horeca suppliers, products, furnizori, produse, restaurant, hotel, coffee shop, cafenea',
            CategoryService::getAllNamesAsString()
        );
    }
}
