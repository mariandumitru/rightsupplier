<?php

namespace App\Services\Subcategory;

use App\Jobs\SendEmail;
use App\Models\Company;
use App\Models\Offering;
use App\Models\PendingSubcategory;
use App\Models\Subcategory;
use App\Models\User;
use App\Notifications\PendingDemandApprovedNotification;
use App\Services\Demand\DemandServiceInterface;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Mail\MailServiceInterface;
use App\Services\Offerings\OfferingsServiceInterface;
use Illuminate\Support\Facades\Log;

readonly class SubcategoryService implements SubcategoryServiceInterface
{
    public function __construct(
        private LeadsServiceInterface     $leadsService,
        private DemandServiceInterface    $demandService,
        private OfferingsServiceInterface $offeringsService
    )
    {
    }

    /**
     * @throws \Exception
     */
    public function createOfferOrDemand(array $validated, int $subcategoryId): void
    {
        try {
            if ($validated['type'] === 'demand') {
                $validated['subcategory_id'] = $subcategoryId;
                $this->createDemand($validated);
            }

            if ($validated['type'] === 'offer') {
                $this->createOffer($validated, $subcategoryId);
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            throw $e;
        }

        try {
            $this->deletePendingSubcategory($validated['pending_subcategory_id']);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    public function update(int $id, array $data): void
    {
        $product = Subcategory::findOrFail($id);
        $product->update($data);
    }

    /**
     * @throws \Exception
     */
    public function createSubcategory(array $validated): Subcategory
    {
        try {
            return Subcategory::create(
                [
                    'category_id'    => $validated['category_id'],
                    'name'           => $validated['name'],
                    'name_ro'        => $validated['name_ro'],
                    'description'    => $validated['description'],
                    'description_ro' => $validated['description_ro'] ?? null,
                ]
            );
        } catch (\Exception $e) {
            Log::error(sprintf('ERROR: could not create subcategory. Got: %s', $e->getMessage()));
            throw $e;
        }
    }

    private function deletePendingSubcategory(int $id): void
    {
        $pendingSubcategory = PendingSubcategory::find($id);
        $pendingSubcategory->delete();
    }

    /**
     * @throws \Exception
     */
    private function createDemand(array $validated): void
    {
        try {
            $companyId = $validated['company_id'];
            $demand    = $this->demandService->createDemand($this->leadsService, $validated);
        } catch (\Exception $e) {
            Log::error(sprintf('ERROR: could not create demand. Got: %s', $e->getMessage()));

            throw $e;
        }

        /** @var User $user */
        $user = Company::find($companyId)->user;
        $user->notify(new PendingDemandApprovedNotification($demand));
    }

    private function createOffer(array $validated, int $subcategoryId): void
    {
        try {
            $companyId = $validated['company_id'];
            $offerData = [
                'category_id'       => $validated['category_id'],
                'company_id'        => $companyId,
                'subcategories_ids' => [$subcategoryId],
            ];

            $this->offeringsService->createOffering($offerData);

            $offering = Offering::where(['company_id' => $companyId, 'subcategory_id' => $subcategoryId])->first();

            /** @var User $user */
            $user = $offering->company->user;

            SendEmail::dispatch(
                recipient: $user->email,
                params:    ['user' => $user, 'offering' => $offering],
                template:  MailServiceInterface::PENDING_OFFER_CREATED,
            );
        } catch (\Exception $e) {
            throw $e;
        }
    }
}
