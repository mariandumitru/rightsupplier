<?php

namespace App\Services\Log;

use Exception;
use Stripe\Exception\CardException;

interface PaymentLoggerInterface
{
    public function logCardExceptionError(CardException $ce, array $data, int $userId): void;

    public function getCardDeclinedErrorMessage(CardException $ce): string;

    public function logPaymentError(Exception $e, array $data, int $userId): void;
}
