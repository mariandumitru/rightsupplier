<?php

namespace App\Console\Commands;

use App\Services\Notification\NotificationServiceInterface;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendMembershipInvitationsCommand extends Command
{
    private NotificationServiceInterface $notificationService;
    protected                            $signature   = 'send:membership-invitations';
    protected                            $description = 'Send membership invitation emails in batches';

    public function handle(NotificationServiceInterface $notificationService): void
    {
        try {
            $notificationService->sendAutomatedMembershipInvitations();
            $this->info('Membership invitations sent.');

        } catch (Exception $e) {
            Log::error(sprintf('ERROR sending membership invitation email. Got: %s', $e->getMessage()));
        }
    }
}
