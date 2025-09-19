<?php

namespace App\Services\Log;

use Illuminate\Support\Facades\Log;
use Stripe\Exception\CardException;
use Exception;

class PaymentLogger implements PaymentLoggerInterface
{
    public function logCardExceptionError(CardException $ce, array $data, int $userId): void
    {
        $error = [
            'error'         => $this->getCardDeclinedErrorMessage($ce),
            'user_id'       => $userId,
            'request_data'  => $data,
            'purchase_type' => 'leads',
        ];

        Log::error('Payment failed : ' . json_encode($error));
    }

    public function getCardDeclinedErrorMessage(CardException $ce): string
    {
        if ($ce->getStripeCode() === 'card_declined') {
            return match ($ce->getDeclineCode()) {
                'generic_decline' => __('payment.generic_decline'),
                'insufficient_funds' => __('payment.insufficient_funds'),
                'lost_card' => __('payment.lost_card'),
                'stolen_card' => __('payment.stolen_card'),
                'expired_card' => __('payment.expired_card'),
                'incorrect_number' => __('payment.incorrect_cvc'),
                'card_velocity_exceeded' => __('payment.card_velocity_exceeded'),
                default => __('payment.card_declined'),
            };
        }

        return __('payment.card_declined');
    }

    public function logPaymentError(Exception $e, array $data, int $userId): void
    {
        $error = [
            'error'         => $e->getMessage(),
            'user_id'       => $userId,
            'request_data'  => $data,
            'purchase_type' => 'credits',
        ];

        Log::error('Payment failed : ' . json_encode($error));
    }
}
