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
    public function __construct(public array $companyOfferedCategoriesIds, public int $companyId)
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
        $buyer = Company::find($this->companyId);
        $categoryNames = collect([]);
        foreach ($this->companyOfferedCategoriesIds as $id) {
            $category = Category::find($id);
            if ($category) {
                $categoryNames->push($category->name);
            }
        }

        $companyName = $notifiable->company->name;

        return (new MailMessage)
            ->subject("Opportunity for {$companyName}")
            ->greeting("Hello {$companyName},")
            ->line("We have identified potential buyer interest in several product categories that match your offerings.")
            ->line("The categories in demand are: {$categoryNames->implode(', ')}.")
            ->line("We encourage you to review these opportunities and engage with potential buyers at your earliest convenience.")
            ->line(
                sprintf(
                    "These are the company details: %s, %s, %s, %s, %s, %s",
                    $buyer->phone,
                    $buyer->email,
                    $buyer->address->country,
                    $buyer->address->state,
                    $buyer->address->city,
                    $buyer->address->address,
                )
            )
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
