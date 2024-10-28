<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendContactMessageCreatedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(private ContactMessage $message)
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
        return (new MailMessage)
            ->subject('New contact message')
            ->line('We have a new contact message!.')
            ->line(sprintf('full_name: %s', $this->message->full_name))
            ->line(sprintf('company: %s', $this->message->company))
            ->line(sprintf('email: %s', $this->message->email))
            ->line(sprintf('subject: %s', $this->message->subject))
            ->line(sprintf('message: %s', $this->message->message))
            ->action('Check the messages in admin dashboard', route('contact.messages.admin.index'));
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
