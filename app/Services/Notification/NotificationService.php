<?php

namespace App\Services\Notification;

use App\Dto\MembershipInvitationDto;
use App\Dto\NotificationHistoryDto;
use App\Jobs\SendSignupInvitations;
use App\Models\MembershipInvitation;
use App\Models\MembershipInvitation as MembershipInvitationHistory;
use App\Models\NotificationHistory;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;

class NotificationService implements NotificationServiceInterface
{
    public function createBulkMembershipInvitation(Collection $emailsChunks): void
    {
        try {
            foreach ($emailsChunks as $chunk) {
                foreach ($chunk as $emailData) {
                    if (is_null($emailData['email'])) {
                        continue;
                    }

                    $existingInvitation = MembershipInvitation::where(
                        [
                            'name'           => self::MEMBERSHIP_INVITATION,
                            'receiver_email' => $emailData['email'],
                        ]
                    )->first();

                    if (!is_null($existingInvitation)) {
                        continue;
                    }

                    $notificationDto = new MembershipInvitationDto(
                        emailData:        $emailData,
                        notificationName: 'user_company_reminder',
                    );

                    $this->createMembershipInvitation($notificationDto);
                }
            }
        } catch (\Exception $e) {
            Log::error(sprintf('Could not create bulk membership invitations: %s', $e->getMessage()));
        }

    }

    public function sendAutomatedMembershipInvitations(): void
    {
        try {
            MembershipInvitation::where(
                [
                    'name'    => self::MEMBERSHIP_INVITATION,
                    'channel' => self::CHANNEL_EMAIL,
                    'status'  => self::STATUS_PENDING,
                ]
            )->chunk(self::MEMBERSHIP_INVITATION_BATCH_LIMIT, function ($unsentInvitations) {
                $emails = $unsentInvitations->pluck('email')->toArray();
                Bus::dispatch(new SendSignupInvitations($emails, 'ro'));
                foreach ($unsentInvitations as $invitation) {
                    $invitation->update(['status' => self::STATUS_SENT]);
                }
            });
        } catch (\Exception $e) {
            Log::error(sprintf('Could not send automated memebership invitations: %s', $e->getMessage()));
        }
    }

    public function createNotificationHistory(NotificationHistoryDto $dto): void
    {
        try {
            $existingNotification = NotificationHistory::where(
                [
                    'user_id' => $dto->getUser()->id,
                    'name'    => $dto->getNotificationName(),
                ]
            )->first();

            if ($existingNotification instanceof NotificationHistory) {
                $existingNotification->updated_at = Carbon::now();
                $existingNotification->save();
            } else {
                NotificationHistory::create(
                    [
                        'user_id'    => $dto->getUser()->id,
                        'name'       => $dto->getNotificationName(),
                        'country'    => $dto->getCountry(),
                        'channel'    => $dto->getChannel(),
                        'status'     => $dto->getStatus(),
                        'start_at'   => $dto->getStartAt(),
                        'end_at'     => $dto->getEndAt(),
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::error(sprintf('Notification history create error: %s', $e->getMessage()));
        }

    }

    public function sendManualEmail(): void
    {

    }

    private function createMembershipInvitation(MembershipInvitationDto $dto): void
    {
        MembershipInvitationHistory::create(
            [
                'name'           => $dto->getNotificationName(),
                'channel'        => $dto->getChannel(),
                'receiver_name'  => $dto->getReceiverName(),
                'receiver_email' => $dto->getReceiverEmail(),
                'country'        => $dto->getCountry(),
                'phone'          => $dto->getPhone(),
                'status'         => $dto->getStatus(),
            ]
        );
    }
}
