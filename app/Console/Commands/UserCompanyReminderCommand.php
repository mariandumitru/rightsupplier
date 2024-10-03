<?php

namespace App\Console\Commands;

use App\Dto\NotificationHistoryDto;
use App\Models\User;
use App\Notifications\UserCompanyReminderNotification;
use App\Services\Notification\NotificationServiceInterface;
use App\Services\User\UserServiceInterface;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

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

    public function __construct(
        private readonly NotificationServiceInterface $notificationService,
        private readonly UserServiceInterface         $userService,
    )
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $targetDate    = Carbon::now()->subDays(self::DAYS_AGO)
                               ->startOfDay()
                               ->format('Y-m-d H:i:s');
        $usersToNotify = $this->userService->getUsersWithoutCompany($targetDate);

        if ($usersToNotify->isEmpty()) {
            return;
        }

        $chunks = $usersToNotify->chunk(10);

        foreach ($chunks as $chunk) {
            /** @var User $user */
            foreach ($chunk as $user) {
                try {
                    $user->notify(new UserCompanyReminderNotification());
                    $notificationDto = new NotificationHistoryDto(user: $user, notificationName: 'user_company_reminder');
                    $this->notificationService->createNotificationHistory($notificationDto);
                } catch (Exception $e) {
                    Log::error(sprintf('Unable to send company reminder to user wit ID %d . Got: %s', $user->id, $e->getMessage()));
                }
            }
        }
    }
}
