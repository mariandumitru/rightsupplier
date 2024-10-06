<?php

namespace App\Jobs;

use App\Models\Company;
use App\Notifications\LeadNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendLeadNotification implements ShouldQueue
{
    use Queueable;

    private const int MAX_COMPANIES_LIMIt = 500;

    public function __construct(private Company $company)
    {
    }

    public function handle(): void
    {
        $this->company->user->notify(new LeadNotification($this->company->name));
    }
}
