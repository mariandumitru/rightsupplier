<?php

namespace App\Services\Offerings;

use App\Events\OfferingCreatedEvent;
use App\Models\Offering;
use App\Traits\AuthUser;

class OfferingsService implements OfferingsServiceInterface
{
    use AuthUser;

    public function createOffering(array $validated): void
    {
        $companyId  = $this->authUserCompany()->id;
        $categories = $validated['subcategories_ids'];

        foreach ($categories as $categoryId) {
            $existingOffering = Offering::where(['company_id' => $companyId, 'subcategory_id' => $categoryId])->first();
            if (is_null($existingOffering)) {
                $offering = Offering::create(
                    [
                        'subcategory_id' => $categoryId,
                        'company_id'  => $companyId,
                    ]
                );

                event(new OfferingCreatedEvent($offering));
            }
        }
    }
}
