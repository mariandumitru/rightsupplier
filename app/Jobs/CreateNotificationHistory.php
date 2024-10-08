<?php

namespace App\Jobs;

use App\Dto\NotificationHistoryDto;
use App\Services\Notification\NotificationServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreateNotificationHistory implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private NotificationHistoryDto $notificationDto)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(NotificationServiceInterface $notificationService): void
    {
        $notificationService->createNotificationHistory($this->notificationDto);
    }
}
