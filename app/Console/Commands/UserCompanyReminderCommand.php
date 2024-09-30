<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\UserCompanyReminderNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UserCompanyReminderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'company:remind';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $usersWithoutCompany = User::where('company_id', null)
                                    ->where('is_admin', false)
                                    ->where('created_at', '<', Carbon::today()->subDays(7)->startOfDay()->format('Y-m-d h:i:s'))
                                    ->get();

        $chunks = $usersWithoutCompany->chunk(10);

        foreach ($chunks as $chunk) {
            /** @var User $user */
            foreach ($chunk as $user) {
                $user->notify(new UserCompanyReminderNotification());
            }
        }
    }
}
