<?php

namespace App\Jobs;

use App\Enums\CreditsHistoryReasonType;
use App\Models\Company;
use App\Services\Campaign\CampaignServiceInterface;
use App\Services\Credit\CreditServiceInterface;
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
    public function handle(
        CampaignServiceInterface $campaignService,
        CreditServiceInterface   $creditsService
    ): void
    {
        $bonusAmount = CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT;
        $this->company->update(['credits' => $bonusAmount]);
        $user     = $this->company->user;
        $campaign = $campaignService->getFirstOfferFreeCreditCampaign();

        $user->campaigns()->attach($campaign->id, ['awarded_at' => now()]);
        SendEmail::dispatch(
            user:     $user,
            params:   ['user' => $user, 'language' => $user->getLanguage()],
            template: MailServiceInterface::COMPANY_DETAILS_BONUS_TEMPLATE,
        );

        $creditsService->createHistory(
            $user,
            $bonusAmount,
            CreditsHistoryReasonType::AddFirstOfferBonus->value,
        );
    }
}
