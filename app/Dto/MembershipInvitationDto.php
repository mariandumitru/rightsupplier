<?php

namespace App\Dto;

class MembershipInvitationDto
{
    public function __construct(
        private array   $emailData,
        private string  $notificationName,
        private string  $channel = 'email',
        private string  $status = 'pending',
    )
    {
    }

    public function getNotificationName(): string
    {
        return $this->notificationName;
    }

    public function getChannel(): string
    {
        return $this->channel;
    }

    public function getReceiverName(): string
    {
        return $this->emailData['name'];
    }

    public function getReceiverEmail(): string
    {
        return $this->emailData['email'];
    }

    public function getPhone(): ?string
    {
        return $this->emailData['phone'] ?? null;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCountry(): ?string
    {
        return $this->emailData['country'] ?? null;
    }
}
