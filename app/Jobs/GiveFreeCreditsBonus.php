<?php

namespace App\Jobs;

use App\Models\Company;
use App\Services\Company\CompanyServiceInterface;
use App\Services\Mail\MailServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GiveFreeCreditsBonus implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private Company $company)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->company->update(['credits' => CompanyServiceInterface::SIGNUP_BONUS_CREDITS]);
        $user = $this->company->user;

        SendEmail::dispatch(
            recipient: $user->email,
            params:    ['user' => $user, 'language' => $user->getLanguage()],
            template:  MailServiceInterface::COMPANY_DETAILS_BONUS_TEMPLATE,
        );
    }
}
