<?php

namespace App\Services\File;

use App\Models\Category;
use App\Models\Post;
use App\Models\Subcategory;
use App\Models\User;
use App\Notifications\PaymentSucceededNotification;
use App\Services\Mail\MailServiceInterface;
use App\Services\Notification\MailNotificationServiceInterface;
use App\Traits\AuthUser;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileDoesNotExist;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;
use function Spatie\LaravelPdf\Support\pdf;

class FileService implements FileServiceInterface
{
    use AuthUser;

    public function __construct(private readonly MailNotificationServiceInterface $mailService)
    {
    }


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
        $pdfName = sprintf('rs-%s-%s.pdf', $data['description'], Carbon::now()->format('Y-m-d_H-i-s'));
        $pdfPath = storage_path('app/public/' . $pdfName);
        pdf()->view('invoices.en.individual', ['data' => $data])->name($pdfName)->save($pdfPath);
        $pdfUrl = $this->storePdf($user, $pdfPath, $pdfName);

        $this->authUser()->notify(new PaymentSucceededNotification($this->authUser(), $pdfName));
        $this->mailService->send(
            subject:        'Payment Succeeded',
            recipientEmail: $user->email,
            content:        View::make(MailServiceInterface::PAYMENT_SUCCESS_TEMPLATE, ['user' => $user])->render(),
            filePath:       $pdfUrl,
        );

    }

    /**
     * @throws FileIsTooBig
     * @throws FileDoesNotExist
     */
    public function uploadCategoryImageFromRequest(Category $category): void
    {
        $oldMedia            = $category->getMedia('category_images')->first();
        $image               = $category->addMediaFromRequest('category_image')->toMediaCollection('category_images');
        $category->image_url = $image->getUrl();
        $category->save();

        if (!is_null($oldMedia)) {
            $oldMedia->delete();
        }
    }

    /**
     * @throws FileIsTooBig
     * @throws FileDoesNotExist
     */
    public function getSubcategoryImageUrl(Subcategory $subcategory): string
    {
        $image = $subcategory->addMediaFromRequest('image_url')->toMediaCollection('subcategory_images');

        return $image->getUrl();
    }

    public function uploadPostImage(Post $post): void
    {
        $image           = $post->addMediaFromRequest('post_image')->toMediaCollection('post_image');
        $post->image_url = $image->getUrl();
        $post->save();
    }

    private function buildInvoiceData(PaymentIntent $paymentIntent, PaymentMethod $paymentMethod): array
    {
        try {
            $user    = User::where('email', $paymentIntent->receipt_email)->first();
            $company = $user->company;

            $amount      = $paymentIntent->amount / 100;
            $description = $paymentIntent->description;
            $card        = $paymentMethod->card;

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
                'address'          => !is_null($company->address) ? sprintf('%s, %s, %s', $company->address->country, $company->address->city, $company->address->address) : '-',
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
        } catch (\Exception $e) {
            throw new Exception('Error generating invoice data: ' . $e->getMessage());
        }

    }

    /**
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     */
    private function storePdf(User $user, string $pdfPath, string $pdfName): string
    {
        $mediaInvoice = $user->addMedia($pdfPath)
                             ->usingFileName($pdfName)
                             ->usingName($pdfName)
                             ->toMediaCollection('invoices');

        File::delete($pdfPath);

        return $mediaInvoice->getUrl();
    }
}
