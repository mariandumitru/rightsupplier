<?php

namespace App\Jobs;

use App\Models\Demand;
use App\Models\User;
use App\Notifications\DemandCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendDemandCreatedToAdminsNotification implements ShouldQueue
{
    use Queueable;

    private const int MAX_COMPANIES_LIMIt = 500;

    public function __construct(private Demand $demand)
    {
    }

    public function handle(): void
    {
        $admins = User::where('is_admin', true)->get();

        /** @var User $admin */
        foreach ($admins as $admin) {
            $admin->notify(new DemandCreatedNotification($this->demand));
        }
    }
}
