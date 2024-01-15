<?php

namespace App\Services\Demand;

use App\Models\Demand;
use App\Traits\AuthUser;
use Exception;

class DemandService implements DemandServiceInterface
{
    use AuthUser;

    /**
     * @throws Exception
     */
    public function createDemands(array $validated): array
    {
        $demands = [];
        foreach ($validated['subcategories_ids'] as $id) {
            $demands[] = Demand::create(
                [
                    'subcategory_id'       => $id,
                    'company_id'           => $this->authUserCompany()->id,
                    'description'          => $validated['description'],
                    'quantity'             => $validated['quantity'] ?? null,
                    'establishment_status' => $validated['establishment_status'],
                ]
            );
        }

        return $demands;
    }

}
