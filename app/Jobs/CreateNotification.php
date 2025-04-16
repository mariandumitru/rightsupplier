<?php

namespace App\Jobs;

use App\Dto\CreateNotificationDto;
use App\Models\Lead;
use App\Services\Notification\NotificationServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreateNotification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private readonly CreateNotificationDto $dto)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(NotificationServiceInterface $notificationService): void
    {
        $notificationService->createNotification($this->dto);
    }
}
