<?php

namespace App\Jobs;

use App\Mail\CompanyDetailsBonus;
use App\Mail\NewLead;
use App\Mail\PendingOfferCreated;
use App\Mail\Welcome;
use App\Services\Mail\MailServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendEmail implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private string $recipient,
        private array $params,
        private string $template
    )
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $template  = $this->getTemplate($this->params, $this->template);

        if (!$template instanceof Mailable) {
            Log::error(sprintf('Could not find any template called %s', $this->template));
            return;
        }

        try {
            Mail::to($this->recipient)->send($template);
        } catch (\Exception $e) {
            Log::error(sprintf('Error sending email template %s, got: %s', $this->template, $e->getMessage()));
        }
    }

    private function getTemplate(array $params, string $templateName): ?Mailable
    {
        return match ($templateName) {
            MailServiceInterface::WELCOME_TEMPLATE => new Welcome($params),
            MailServiceInterface::COMPANY_DETAILS_BONUS_TEMPLATE => new CompanyDetailsBonus($params),
            MailServiceInterface::NEW_LEAD_TEMPLATE => new NewLead($params),
            MailServiceInterface::PENDING_OFFER_CREATED => new PendingOfferCreated($params),
            default => null,
        };
    }
}
