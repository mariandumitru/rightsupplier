<?php

namespace App\Services\Notification;

use App\Models\Notification;
use App\Models\Notification as NotificationsHistory;
use App\Models\User;
use App\Notifications\MembershipInvitation;
use App\Notifications\WelcomeEmail;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Collection;

class NotificationService implements NotificationServiceInterface
{
    public function sendWelcomeEmail(User $user): void
    {
        $user->notify(new WelcomeEmail($user));
    }

    public function createBulkNotificationsHistory(Collection $emailsChunks): void
    {
        foreach ($emailsChunks as $chunk) {
            foreach ($chunk as $emailData) {
                if (is_null($emailData['email'])) {
                    continue;
                }

                $existingNotification = Notification::where(
                    [
                        'name'           => self::MEMBERSHIP_INVITATION,
                        'receiver_email' => $emailData['email'],
                    ]
                )->first();

                if (!is_null($existingNotification)) {
                    continue;
                }

                $this->createNotificationHistory($emailData);
            }
        }
    }

    public function sendMembershipInvitations(): void
    {
        Notification::where(
            [
                'name'    => self::MEMBERSHIP_INVITATION,
                'channel' => self::CHANNEL_EMAIL,
                'status'  => self::STATUS_PENDING,
            ]
        )->chunk(self::MEMBERSHIP_INVITATION_BATCH_LIMIT, function ($unsentInvitations) {
            foreach ($unsentInvitations as $invitation) {
                $notifiable = new AnonymousNotifiable;
                $notifiable->route('mail', $invitation->receiver_email);
                $notifiable->notify(new MembershipInvitation($invitation->receiver_name));

                $invitation->update(['status' => self::STATUS_SENT]);
            }
        });
    }

    private function createNotificationHistory(array $data): void
    {
        NotificationsHistory::create(
            [
                'company_id'     => null,
                'name'           => self::MEMBERSHIP_INVITATION,
                'channel'        => 'email',
                'receiver_name'  => $data['name'],
                'receiver_email' => $data['email'],
                'country'        => $data['country'] ?? null,
                'phone'          => $data['phone'] ?? null,
                'status'         => self::STATUS_PENDING,
            ]
        );
    }
}
