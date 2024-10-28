<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AutomatedMembershipInvitationNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly string $companyName)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->from(env('MAIL_FROM_ADDRESS'), 'RightSupplier')
            ->subject(sprintf('Hello %s, You are invited to RightSupplier B2B Matchmaker', $this->companyName))
            ->view('vendor.notifications.membership_invitation', [
                'companyName' => $this->companyName,
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
