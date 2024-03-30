<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeadNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public string $companyName)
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
    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('notification.opportunity.subject', ['company' => $this->companyName]))
            ->greeting(__('notification.opportunity.greeting', ['company' => $this->companyName]))
            ->line(__('notification.opportunity.buyer_identified'))
            ->line(__('notification.opportunity.call_to_action'))
            ->action(__('notification.opportunity.link'), route('leads.index'))
            ->line(__('notification.opportunity.thank_you'));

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
