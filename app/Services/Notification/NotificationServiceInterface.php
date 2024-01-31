<?php

namespace App\Services\Notification;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;

interface NotificationServiceInterface
{
    public const MEMBERSHIP_INVITATION = 'membership_invitation';

    public const CHANNEL_EMAIL = 'email';

    public const STATUS_PENDING = 'pending';
    public const STATUS_SENT = 'sent';

    public const MEMBERSHIP_INVITATION_BATCH_LIMIT = 50;

    public const MEMBERSHIP_INVITATION_START_HOUR = 5;

    public function sendWelcomeEmail(User $user): void;
    public function createBulkNotificationsHistory(Collection $emailsChunks): void;
    public function sendMembershipInvitations(): void;
}
