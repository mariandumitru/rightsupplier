<?php

namespace App\Dto;

use App\Models\User;

class NotificationHistoryDto
{
    public function __construct(
        private User    $user,
        private string  $notificationName,
        private string $status = 'sent',
        private string $channel = 'email',
        private ?string $country = null,
        private ?string $startAt = null,
        private ?string $endtAt = null,
    )
    {
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getNotificationName(): string
    {
        return $this->notificationName;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getChannel(): string
    {
        return $this->channel;
    }

    public function getCountry(): ?string
    {
        return $this->country ?? null;
    }

    public function getStartAt(): ?string
    {
        return $this->startAt ?? null;
    }

    public function getEndAt(): ?string
    {
        return $this->endtAt ?? null;
    }
}
