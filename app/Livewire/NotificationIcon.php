<?php

namespace App\Livewire;

use App\Models\Notification;
use App\Models\User;
use App\Traits\AuthUser;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

class NotificationIcon extends Component
{
    use AuthUser;

    public int         $unreadCount         = 0;
    public ?Collection $unreadNotifications = null;

    public function mount(): void
    {
        $this->refreshNotifications();
    }

    public function markAsRead($notificationId): void
    {
        $notification = Notification::find($notificationId);
        if ($notification && $notification->user_id === Auth::id()) {
            $notification->markAsRead();
        }

        $this->refreshNotifications();
    }

    public function refreshNotifications(): void
    {
        /** @var User $user */
        $user = Auth::user();
        if (!$user) {
            return;
        }

        $this->unreadNotifications = Notification::where('user_id', $user->id)
                                                 ->whereNull('read_at')
                                                 ->orderBy('created_at', 'desc')
                                                 ->take(5)
                                                 ->get();

        $this->unreadCount = Notification::where('user_id', $user->id)
                                         ->whereNull('read_at')
                                         ->count();
    }

    public function render(): View
    {
        $user = $this->authUser();
        App::setLocale($user->getLanguage());

        return view('livewire.notification-icon', ['user' => $user]);
    }
}
