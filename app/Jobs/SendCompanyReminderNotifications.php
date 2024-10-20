<?php

namespace App\Jobs;

use App\Dto\NotificationHistoryDto;
use App\Notifications\UserCompanyReminderNotification;
use App\Services\Notification\NotificationServiceInterface;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;

class SendCompanyReminderNotifications implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private Collection $users)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->users as $user) {
            try {
                $notificationDto = new NotificationHistoryDto(
                    user: $user,
                    notificationName: NotificationServiceInterface::USER_COMPANY_REMINDER
                );
                Bus::chain(
                    [
                        new NotifyUser($user, new UserCompanyReminderNotification()),
                        new CreateNotificationHistory($notificationDto),
                    ]
                )->dispatch();
            } catch (Exception $e) {
                Log::error(sprintf('Unable to send company reminder to user wit ID %d . Got: %s', $user->id, $e->getMessage()));
            }
        }
    }
}
