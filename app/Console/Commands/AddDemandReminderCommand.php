<?php

namespace App\Console\Commands;

use App\Jobs\SendAddDemandNotification;
use App\Models\Company;
use App\Services\User\UserServiceInterface;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Bus;

class AddDemandReminderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'add-demand:remind';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    public function handle(): void
    {

        $companiesWithoutDemands = Company::doesntHave('demands')
                                          ->whereHas('user', function ($query) {
                                              $query->role(UserServiceInterface::ROLE_BUYER);
                                          })
                                          ->get();

        $companiesWithoutDemands->chunk(10)->each(function ($chunk) {
            Bus::dispatch(new SendAddDemandNotification($chunk));
        });
    }
}
