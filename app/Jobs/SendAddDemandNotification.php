<?php

namespace App\Jobs;

use App\Services\Mail\MailServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;

class SendAddDemandNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Collection $companies)
    {
    }

    public function handle(): void
    {
        $language = App::getLocale();

        foreach ($this->companies as $company) {
            $user = $company->user;
            SendEmail::dispatch(
                user:     $company->user,
                params:   ['user' => $user, 'language' => $language],
                template: MailServiceInterface::ADD_DEMAND_REMINDER,
            );
        }
    }
}
