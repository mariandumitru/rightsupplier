<?php

namespace App\Dto\Invoice;

class OblioAuthTokenDto
{
    public function __construct(
        private string $access_token,
        private int    $expires_in,
        private string $token_type,
        private string $scope,
        private int    $request_time
    )
    {
    }

    public function getAccessToken(): string
    {
        return $this->access_token;
    }

    public function getExpiresIn(): int
    {
        return (int) $this->expires_in;
    }

    public function getTokenType(): string
    {
        return $this->token_type;
    }

    public function getScope(): string
    {
        return $this->scope;
    }

    public function getRequestTime(): string
    {
        return $this->request_time;
    }

    public function isExpired(): bool
    {
        return now() > ($this->request_time + $this->expires_in);
    }
}
