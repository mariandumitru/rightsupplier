<?php

namespace App\Services\Notification;

use App\Dto\NotificationHistoryDto;
use App\Models\User;
use Illuminate\Support\Collection;

interface NotificationServiceInterface
{
    public const MEMBERSHIP_INVITATION = 'membership_invitation';
    public const USER_COMPANY_REMINDER = 'user_company_reminder';

    public const CHANNEL_EMAIL = 'email';

    public const STATUS_PENDING = 'pending';
    public const STATUS_SENT = 'sent';

    public const MEMBERSHIP_INVITATION_BATCH_LIMIT = 50;

    public function sendWelcomeEmail(User $user): void;
    public function createBulkMembershipInvitation(Collection $emailsChunks): void;
    public function sendMembershipInvitations(): void;
    public function createNotificationHistory(NotificationHistoryDto $dto): void;
}
