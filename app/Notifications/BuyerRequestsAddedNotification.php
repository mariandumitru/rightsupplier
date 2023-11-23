<?php

namespace App\Notifications;

use App\Models\Category;
use App\Models\Company;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BuyerRequestsAddedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public int $categoryId, public string $companyName)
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
        $categoryName = Category::find($this->categoryId)->name;

        return (new MailMessage)
            ->subject("Opportunity for {$this->companyName}")
            ->greeting("Hello {$this->companyName},")
            ->line(sprintf("We have identified a potential buyer interest in several products from %s category.", $categoryName))
            ->line("We encourage you to review these leads opportunities and engage with potential buyers at your earliest convenience.")
            ->line('Thank you for using RightSupplier.');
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
