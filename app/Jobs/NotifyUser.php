<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Notifications\Notification;

class NotifyUser implements ShouldQueue
{
    use Queueable;

    public function __construct(private User $user, private Notification $notification)
    {
    }

    public function handle(): void
    {
        $this->user->notify($this->notification);
    }
}
