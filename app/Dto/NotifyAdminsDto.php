<?php

namespace App\Dto;

class NotifyAdminsDto
{
    public function __construct(private string $subject, private string $content)
    {
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    public function getContent(): string
    {
        return $this->content;
    }
}
