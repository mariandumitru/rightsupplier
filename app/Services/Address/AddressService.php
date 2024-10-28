<?php

namespace App\Services\Address;

use App\Models\Address;
use App\Models\Country;

class AddressService implements AddressServiceInterface
{
    public function create(array $validated, int $companyId): void
    {
        try {
            $country = Country::where('name', $validated['country'])->first();

            Address::create(
                [
                    'company_id'   => $companyId,
                    'country'      => $validated['country'],
                    'country_code' => $country->iso2,
                    'state'        => $validated['state'] ?? null,
                    'city'         => $validated['city'] ?? null,
                    'continent'    => $country->region,
                    'region'       => $country->subregion ?? null,
                    'address'      => $validated['address'] ?? null,
                ]
            );
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function update(Address $address, array $validated): Address
    {
        $validated['state'] = $validated['state'] ?? null;
        $validated['city']  = $validated['city'] ?? null;
        $address->update($validated);

        return $address;
    }
}
