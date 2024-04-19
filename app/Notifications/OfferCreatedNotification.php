<?php

namespace App\Notifications;

use App\Models\Offering;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\App;

class OfferCreatedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(private readonly Offering $offering)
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
        $offer = App::isLocale('ro') ? $this->offering->subcategory->name_ro : $this->offering->subcategory->name;
        $company = $this->offering->company->name;

        return (new MailMessage)
            ->subject(__('offer.created_notification.subject', ['offer' => $offer]))
            ->greeting(__('offer.created_notification.greeting', ['company' => $company]))
            ->line(__('offer.created_notification.greeting'));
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
