<?php

namespace App\Services\File;

use Illuminate\Http\Request;
use Illuminate\Support\LazyCollection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

interface FileServiceInterface
{
    public function uploadProfilePicture(Request $request): void;

    public function uploadCompanyLogo(Request $request): void;
}
