<?php

namespace App\Services\Notification;

use App\Dto\NotificationHistoryDto;
use App\Models\User;
use Illuminate\Support\Collection;

interface NotificationServiceInterface
{
    public const string MEMBERSHIP_INVITATION = 'membership_invitation';
    public const string USER_COMPANY_REMINDER = 'user_company_reminder';

    public const string CHANNEL_EMAIL = 'email';

    public const string STATUS_PENDING = 'pending';
    public const string STATUS_SENT    = 'sent';

    public const int MEMBERSHIP_INVITATION_BATCH_LIMIT = 10;

    public function sendWelcomeEmail(User $user): void;
    public function createBulkMembershipInvitation(Collection $emailsChunks): void;
    public function sendAutomatedMembershipInvitations(): void;
    public function createNotificationHistory(NotificationHistoryDto $dto): void;
    public function sendManualEmail(): void;
}
