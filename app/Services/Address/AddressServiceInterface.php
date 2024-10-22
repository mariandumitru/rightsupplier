<?php

namespace App\Services\Address;

use App\Models\Address;

interface AddressServiceInterface
{
    public function create(array $validated, int $companyId): void;
    public function update(Address $address, array $validated): Address;
}
