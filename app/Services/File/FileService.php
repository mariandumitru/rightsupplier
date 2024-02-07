<?php

namespace App\Services\File;

use App\Traits\AuthUser;
use Exception;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class FileService implements FileServiceInterface
{
    use AuthUser;


    /**
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     * @throws Exception
     */
    public function uploadProfilePicture(Request $request): void
    {
        $user = $this->authUser();

        if ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
            if (!is_null($user->getMedia('profile_pictures'))) {
                /** @var Media $media */
                foreach ($user->getMedia('profile_pictures') as $media) {
                    $media->delete();
                }
            }

            $user->addMediaFromRequest('profile_picture')->toMediaCollection('profile_pictures');

            $user->save();

        } else {
            throw new Exception('Your profile picture not uploaded.');
        }
    }

    /**
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     * @throws Exception
     */
    public function uploadCompanyLogo(Request $request): void
    {
        $user = $this->authUser();

        if ($request->hasFile('company_logo') && $request->file('company_logo')->isValid()) {
            if (!is_null($user->getMedia('company_logos'))) {
                /** @var Media $media */
                foreach ($user->getMedia('company_logos') as $media) {
                    $media->delete();
                }
            }

            $user->addMediaFromRequest('company_logo')->toMediaCollection('company_logos');

            $user->save();

        } else {
            throw new Exception('Your profile picture not uploaded.');
        }
    }
}
