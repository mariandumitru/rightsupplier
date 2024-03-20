<?php

namespace App\Http\Controllers;

use App\Traits\AuthUser;
use Intervention\Image\ImageManagerStatic as Image;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig;

class ImageController extends Controller
{
    use AuthUser;

    /**
     * @throws FileIsTooBig
     * @throws FileDoesNotExist
     */
    public function generateImage(string $text, int $width, int $height): void
    {
        $img = Image::canvas($width, $height, '#ffffff');
        $img->text($text, $width / 2, $height / 2, function($font) use ($width, $height) {
            $font->color('#000000');
            $font->align('center');
            $font->valign('middle');
        });

        $tempPath = tempnam(sys_get_temp_dir(), 'generated-image') . '.jpg';
        $img->save($tempPath);

        $this->authUser()->addMedia($tempPath)
            ->toMediaCollection('generated-subcategories-images', 'spaces');

        unlink($tempPath);
    }
}
