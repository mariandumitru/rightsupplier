<?php

namespace App\Jobs;

use App\Http\Middleware\ThrottleResend;
use App\Mail\AddDemandReminder;
use App\Mail\CompanyDetailsBonus;
use App\Mail\NewLead;
use App\Mail\PendingOfferCreated;
use App\Models\Offering;
use App\Models\User;
use App\Services\Mail\MailServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendEmail implements ShouldQueue
{
    use Queueable;

    public function __construct(private User $user, private array $params, private string $template)
    {
    }

    public function middleware(): array
    {
        return [new ThrottleResend()];
    }

    public function handle(): void
    {
        if (env('APP_ENV') === 'local') {
            Log::info(sprintf('Sending email for %s', $this->template));

            return;
        }

        App::setLocale($this->params['language']);

        try {
            $this->sendEmail($this->user, $this->params, $this->template);
        } catch (\Exception $e) {
            Log::error(sprintf('Error sending email template %s, got: %s', $this->template, $e->getMessage()));
        }
    }

    private function sendEmail(User $user, array $params, string $templateName): void
    {
        switch ($templateName) {
            case MailServiceInterface::COMPANY_DETAILS_BONUS_TEMPLATE:
                Mail::to($user->email)->send(new CompanyDetailsBonus($params));
                break;
            case MailServiceInterface::NEW_LEAD_TEMPLATE:
                Mail::to($user->email)->send(new NewLead($params));
                break;
            case MailServiceInterface::ADD_DEMAND_REMINDER:
                Mail::to($user->email)->send(new AddDemandReminder($params));
                break;
            case MailServiceInterface::PENDING_OFFER_CREATED:
                /** @var Offering $offering */
                $offering     = $params['offering'];
                $offeringName = $offering->subcategory->displayName();
                Mail::to($user->email)->send(
                    new PendingOfferCreated(
                        [
                            'user'     => $user,
                            'language' => $params['language'],
                            'offer'    => $offeringName,
                            'image'    => $offering->subcategory->image_url,
                        ]
                    )
                );
                break;
            default:
        }
    }
}
