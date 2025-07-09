<?php

namespace App\Services\File;

use App\Models\Category;
use App\Models\Post;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;

interface FileServiceInterface
{
    public function uploadProfilePicture(Request $request): void;

    public function uploadCompanyLogo(Request $request): void;

    public function generateInvoicePdf(PaymentIntent $paymentIntent, PaymentMethod $paymentMethod): void;

    public function uploadCategoryImageFromRequest(Category $category): void;

    public function getSubcategoryImageUrl(Subcategory $subcategory): string;

    public function uploadPostImage(Post $post): void;
}
