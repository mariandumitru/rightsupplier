<?php

namespace App\Services\Offerings;

interface OfferingsServiceInterface
{
    public function createOffering(array $validated): void;
}
