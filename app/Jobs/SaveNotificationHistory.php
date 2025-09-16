<?php

namespace App\Jobs;

use App\Dto\SaveNotificationHistoryDto;
use App\Services\Notification\NotificationServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SaveNotificationHistory implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private readonly SaveNotificationHistoryDto $dto)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(NotificationServiceInterface $notificationService): void
    {
        $notificationService->saveNotificationHistory($this->dto);
    }
}
