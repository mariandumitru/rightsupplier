<?php

namespace App\Notifications;

use App\Models\Demand;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;

class PendingDemandApprovedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(private readonly Demand $demand)
    {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $demand = App::isLocale('ro') ? $this->demand->subcategory->name_ro : $this->demand->subcategory->name;
        $company = $this->demand->buyer->name;

        return (new MailMessage)
                    ->subject(__('demand.created_notification.subject', ['demand' => $demand]))
                    ->greeting(__('demand.created_notification.greeting', ['company' => $company, 'demand' => $demand]))
                    ->line(__('demand.created_notification.line'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
