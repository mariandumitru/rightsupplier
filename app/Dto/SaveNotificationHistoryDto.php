<?php

namespace App\Dto;

class SaveNotificationHistoryDto
{
    public function __construct(
        private readonly int    $userId,
        private readonly string $title,
        private readonly string $description,
        private readonly string $url,
        private readonly string $type,
    )
    {
    }

    public function toArray(): array
    {
        return [
            'user_id'     => $this->userId,
            'title'       => $this->title,
            'description' => $this->description,
            'url'         => $this->url,
            'type'        => $this->type,
        ];
    }
}
