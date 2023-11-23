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
        $categories = $validated['categories'];

        foreach ($categories as $categoryId) {
            $offering = Offering::create(
                [
                    'category_id' => $categoryId,
                    'company_id'  => $companyId,
                ]
            );

            event(new OfferingCreatedEvent($offering));
        }

    }
}
