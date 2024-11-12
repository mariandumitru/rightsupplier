<?php

namespace App\Console\Commands;

use App\Jobs\SendCompanyReminderNotifications;
use App\Models\User;
use App\Services\User\UserServiceInterface;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Bus;
use Spatie\Permission\Models\Role;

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

    private const int DAYS_AGO = 7;
    private const bool IS_ACTIVE = false;

    public function __construct(private readonly UserServiceInterface $userService)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $users = User::all();

        foreach ($users->chunk(1000) as $chunk) {
            foreach ($chunk as $user) {
                $role = Role::firstOrCreate(['name' => fake()->randomElement([UserServiceInterface::ROLE_SELLER, UserServiceInterface::ROLE_BUYER])]);
                $user->assignRole($role);
            }
        }

        return;
        if (self::IS_ACTIVE === false) {
            return;
        }

        $targetDate    = Carbon::now()->subDays(self::DAYS_AGO)->startOfDay()->format('Y-m-d H:i:s');
        $usersToNotify = $this->userService->getUsersWithoutCompany($targetDate);

        if ($usersToNotify->isEmpty()) {
            return;
        }

        $usersToNotify->chunk(10)->each(function ($chunk) {
            Bus::dispatch(new SendCompanyReminderNotifications($chunk));
        });
    }
}
