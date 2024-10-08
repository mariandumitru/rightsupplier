<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Notifications\Notification;

class NotifyAdmins implements ShouldQueue
{
    use Queueable;

    public function __construct(private Notification $notification)
    {
    }

    public function handle(): void
    {
        $admins = User::where('is_admin', true)->get();

        /** @var User $admin */
        foreach ($admins as $admin) {
            $admin->notify($this->notification);
        }
    }
}
