<?php

namespace App\Services\Notification;

use App\Dto\SaveNotificationHistoryDto;
use Illuminate\Support\Collection;

interface NotificationServiceInterface
{
    public const string MEMBERSHIP_INVITATION = 'membership_invitation';

    public const string CHANNEL_EMAIL = 'email';

    public const string STATUS_PENDING = 'pending';
    public const string STATUS_SENT    = 'sent';

    public const int MEMBERSHIP_INVITATION_BATCH_LIMIT = 10;

    public function saveBulkMembershipInvitations(Collection $emailsChunks): void;
    public function sendAutomatedMembershipInvitations(): void;

    public function saveNotificationHistory(SaveNotificationHistoryDto $dto): void;
}
