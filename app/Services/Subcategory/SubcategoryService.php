<?php

namespace App\Services\Subcategory;

use App\Models\Company;
use App\Models\Offering;
use App\Models\PendingSubcategory;
use App\Models\Subcategory;
use App\Models\User;
use App\Notifications\PendingDemandApprovedNotification;
use App\Notifications\OfferCreatedNotification;
use App\Services\Demand\DemandServiceInterface;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Offerings\OfferingsServiceInterface;

readonly class SubcategoryService implements SubcategoryServiceInterface
{
    public function __construct(
        private LeadsServiceInterface     $leadsService,
        private DemandServiceInterface    $demandService,
        private OfferingsServiceInterface $offeringsService
    ){}

    public function create(array $validated): void
    {
        $subcategory = $this->createSubcategory($validated);
        $this->deletePendingSubcategory($validated['pending_subcategory_id']);

        if ($validated['type'] === 'demand') {
            $this->createDemand($validated, $subcategory->id);
        }

        if ($validated['type'] === 'offer') {
            $this->createOffer($validated, $subcategory->id);
        }
    }

    public function update(int $id, array $data): void
    {
        $product = Subcategory::findOrFail($id);
        $product->update($data);
    }

    private function createSubcategory(array $validated): Subcategory
    {
        return Subcategory::create(
            [
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'name_ro' => $validated['name_ro'],
                'image_url' => 'https://t3.ftcdn.net/jpg/03/93/62/70/240_F_393627094_dXnC5nK40Oh0XlFTujQ48FnCikXeskAL.jpg'
            ]
        );
    }

    private function deletePendingSubcategory(int $id): void
    {
        $pendingSubcategory = PendingSubcategory::find($id);
        $pendingSubcategory->delete();
    }

    private function createDemand(array $validated, int $subcategoryId): void
    {
        $companyId = $validated['company_id'];
        $demandData = [
            'company_id' => $companyId,
            'category_id' => $validated['category_id'],
            'subcategory_id' => $subcategoryId,
            'description' => $validated['type_description'],
        ];
        $demand = $this->demandService->createDemand($this->leadsService, $demandData);

        /** @var User $user */
        $user = Company::find($companyId)->user;
        $user->notify(new PendingDemandApprovedNotification($demand));
    }

    private function createOffer(array $validated, int $subcategoryId): void
    {
        $companyId = $validated['company_id'];
        $offerData = [
            'category_id' => $validated['category_id'],
            'company_id' => $companyId,
            'subcategories_ids' => [$subcategoryId],
        ];

        $this->offeringsService->createOffering($this->leadsService, $offerData);

        $offering = Offering::where(['company_id' => $companyId, 'subcategory_id' => $subcategoryId])->first();

        /** @var User $user */
        $user = Company::find($companyId)->user;
        $user->notify(new OfferCreatedNotification($offering));
    }
}
