<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\Notification\MailNotificationServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Notifications\Notification;
use SendGrid\Mail\TypeException;

class NotifyAdmins implements ShouldQueue
{
    use Queueable;

    public function __construct(private Notification $notification)
    {
    }

    /**
     * @throws TypeException
     */
    public function handle(MailNotificationServiceInterface $maiService): void
    {
        /** @var User $admin */
        $admin = User::where('email', env('MAIL_FROM_ADDRESS'))->first();
        $admin->notify($this->notification);
    }
}
