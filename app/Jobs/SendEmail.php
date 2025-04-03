<?php

namespace App\Jobs;

use App\Models\Offering;
use App\Models\User;
use App\Services\Mail\MailServiceInterface;
use App\Services\Notification\MailNotificationServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

class SendEmail implements ShouldQueue
{
    use Queueable;

    public function __construct(private User $user, private array $params, private string $template)
    {
    }

    public function handle(MailNotificationServiceInterface $maiService): void
    {
        if (env('APP_ENV') === 'local') {
            Log::info(sprintf('Sending email for %s', $this->template));

            return;
        }

        App::setLocale($this->params['language']);

        $data    = $this->getMailData($this->user, $this->params, $this->template);
        $subject = $data['subject'];
        $content = View::make($data['template'], $data['with'])->render();

        try {
            $maiService->send($subject, $this->user->email, $content);
        } catch (\Exception $e) {
            Log::error(sprintf('Error sending email template %s, got: %s', $this->template, $e->getMessage()));
        }
    }

    private function getMailData(User $user, array $params, string $templateName): array
    {
        $mailData = [];

        match ($templateName) {
            MailServiceInterface::WELCOME_TEMPLATE => $mailData = [
                'subject'  => $user->isSupplier() ? __('welcome_email_supplier.subject') : __('welcome_email_client.subject'),
                'template' => $user->isSupplier() ? 'mail.welcome_supplier' : 'mail.welcome_client',
                'with'     => ['user' => $user],
            ],
            MailServiceInterface::COMPANY_DETAILS_BONUS_TEMPLATE => $mailData = [
                'subject'  => __('company_details_bonus.subject'),
                'template' => 'mail.company_details_bonus',
                'with'     => ['user' => $user],
            ],
            MailServiceInterface::NEW_LEAD_TEMPLATE => $mailData = [
                'subject'  => __('lead_notification.subject', ['company' => $user->company->name]),
                'template' => 'mail.new_lead',
                'with'     => ['user' => $user],
            ],
            MailServiceInterface::ADD_DEMAND_REMINDER => $mailData = [
                'subject'  => __('add_demand_reminder.subject'),
                'template' => MailServiceInterface::ADD_DEMAND_REMINDER,
                'with'     => ['user' => $user],
            ],
            MailServiceInterface::PENDING_OFFER_CREATED => function () use ($user, $mailData, $params) {
                /** @var Offering $offering */
                $offering = $params['offering'];
                $offer    = App::isLocale('ro') ? $offering->subcategory->name_ro : $offering->subcategory->name;

                return [
                    'subject'  => __('offer.created_notification.subject', ['offer' => $offer]),
                    'template' => 'mail.pending_offer_created',
                    'with'     => [
                        'user'  => $user,
                        'offer' => $offer,
                        'image' => $offering->subcategory->image_url,
                    ],
                ];
            },
        };

        return $mailData;
    }
}
