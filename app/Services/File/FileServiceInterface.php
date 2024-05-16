<?php

namespace App\Services\File;

use App\Models\Category;
use Illuminate\Http\Request;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;

interface FileServiceInterface
{
    public function uploadProfilePicture(Request $request): void;

    public function uploadCompanyLogo(Request $request): void;

    public function generateInvoicePdf(PaymentIntent $paymentIntent, PaymentMethod $paymentMethod): void;

    public function uploadCategoryImage(Category $category): void;
}
