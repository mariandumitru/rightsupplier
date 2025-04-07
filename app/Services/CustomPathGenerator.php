<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

class CustomPathGenerator implements PathGenerator
{
    public function getPath(Media $media): string
    {
        if ($media->model instanceof Category && Auth::user()->isAdmin()) {
            return 'categories/';
        }

        if ($media->model instanceof User) {
            $companyName = !is_null($media->model->company) ? strtolower($media->model->company->name) : strtolower($media->model->getFullName());

            return sprintf('customers/%s/%s/', $companyName, $media->collection_name);
        }

        if ($media->model instanceof Subcategory) {
            $category = $media->model->category;

            if ($category) {
                return sprintf('categories/%s/%s/', strtolower($category->name), strtolower($media->model->name));
            }

            return sprintf('categories/%s/', strtolower($media->model->name));
        }

        return '';
    }

    public function getPathForConversions(Media $media): string
    {
        return $this->getPath($media) . 'conversions/';
    }

    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->getPath($media) . 'responsive-images/';
    }
}
