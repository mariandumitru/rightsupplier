<?php

namespace App\Services\File;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\User;
use App\Notifications\PaymentSucceededNotification;
use App\Traits\AuthUser;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;
use function Spatie\LaravelPdf\Support\pdf;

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
        try {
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

            }
        } catch (Exception $e) {
            throw new $e;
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

    /**
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     */
    public function generateInvoicePdf(PaymentIntent $paymentIntent, PaymentMethod $paymentMethod): void
    {
        $data = $this->buildInvoiceData($paymentIntent, $paymentMethod);

        /** @var User $user */
        $user    = $data['user'];
        $pdfName = sprintf('rs-%s-%s.pdf', $data['description'], Carbon::now()->format('Y-m-d'));
        $pdfPath = storage_path('app/public/' . $pdfName);
        pdf()->view('invoices.en', ['data' => $data])->name($pdfName)->save($pdfPath);
        $this->storePdf($user, $pdfPath, $pdfName);

        $this->authUser()->notify(new PaymentSucceededNotification($this->authUser(), $pdfName));

    }

    /**
     * @throws FileIsTooBig
     * @throws FileDoesNotExist
     */
    public function uploadCategoryImage(Category $category): void
    {
        $image = $category->addMediaFromRequest('category_image')->toMediaCollection('category_images');
        $category->image_url = $image->getUrl();
        $category->save();
    }

    /**
     * @throws FileIsTooBig
     * @throws FileDoesNotExist
     */
    public function uploadSubcategoryImage(Subcategory $subcategory): void
    {
        $firstMedia = $subcategory->getFirstMedia('subcategory_images');

        if (!is_null($firstMedia)) {
            $firstMedia->delete();
        }

        $image = $subcategory->addMediaFromRequest('subcategory_image')->toMediaCollection('subcategory_images');
        $subcategory->image_url = $image->getUrl();
        $subcategory->save();
    }

    private function buildInvoiceData(PaymentIntent $paymentIntent, PaymentMethod $paymentMethod): array
    {
        $user           = User::where('email', $paymentIntent->receipt_email)->first();
        $company        = $user->company;
        $amount         = $paymentIntent->amount / 100;
        $description    = $paymentIntent->description;
        $card           = $paymentMethod->card;
        $cardBrand      = $card->brand;
        $cardCountry    = $card->country;
        $cardExpMonth   = $card->exp_month;
        $cardExpYear    = $card->exp_year;
        $cardFunding    = $card->funding;
        $cardLastDigits = $card->last4;
        $invoiceNumber  = Carbon::now()->getTimestamp();
        $date           = Carbon::createFromTimestamp($paymentIntent->created)->toDateTimeString();

        return [
            'user'             => $user,
            'company_name'     => $company->name,
            'company_email'    => $company->email,
            'company_phone'    => $company->phone,
            'address'          => sprintf('%s, %s, %s', $company->address->country, $company->address->city, $company->address->address),
            'amount'           => $amount,
            'description'      => $description,
            'payment_method'   => $paymentMethod,
            'card'             => $card,
            'card_brand'       => $cardBrand,
            'card_country'     => $cardCountry,
            'card_exp_month'   => $cardExpMonth,
            'card_exp_year'    => $cardExpYear,
            'card_funding'     => $cardFunding,
            'date'             => $date,
            'card_last_digits' => $cardLastDigits,
            'invoice_number'   => $invoiceNumber,
        ];
    }

    /**
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     */
    private function storePdf(User $user, string $pdfPath, string $pdfName): void
    {
        $user->addMedia($pdfPath)
             ->usingFileName($pdfName)
             ->usingName($pdfName)
             ->toMediaCollection('invoices');

        File::delete($pdfPath);
    }
}
