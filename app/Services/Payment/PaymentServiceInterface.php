<?php

namespace App\Services\Payment;

interface PaymentServiceInterface
{
    public function createPaymentIntent(array $validated);
}
