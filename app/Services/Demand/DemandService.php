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
    public function createDemand(array $validated): Demand
    {
        $data = $this->getDemandData($validated);

        return Demand::create($data);
    }

    private function getDemandData(array $validated): array
    {
        $companyId  = $this->authUserCompany()->id;
        $categoryId = $validated['category_id'];
        $description = $validated['description'];
        $products = implode(', ', $validated['products']);
        $description .= sprintf(' | Needed products: %s', $products);

        return [
            'category_id' => $categoryId,
            'company_id' => $companyId,
            'establishment_status' => $validated['establishment_status'],
            'description' => $description,
        ];
    }
}
