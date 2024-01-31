<?php

namespace App\Services\Lead;

use App\Models\Company;
use App\Models\Demand;
use App\Models\Lead;
use App\Models\Offering;
use App\Traits\AuthUser;
use Illuminate\Support\Collection;

class LeadsService implements LeadsServiceInterface
{
    use AuthUser;

    public function getLeads(array $offeringsIds): Collection
    {
        return Company::whereHas('demands', function ($query) use ($offeringsIds) {
            $query->whereIn('category_id', $offeringsIds);
        })->get();
    }

    public function create(int $supplierId, int $demandId): void
    {
        Lead::create(
            [
                'company_id' => $supplierId,
                'demand_id'  => $demandId,
                'status'     => LeadsServiceInterface::STATUS_LEAD_LOCKED,
            ]
        );
    }

    public function bulkCreateFromDemand(Demand $demand): void
    {
        $subcategoryId = $demand->subcategory->id;
        Company::whereHas('offerings', function ($query) use ($subcategoryId) {
            $query->where('subcategory_id', $subcategoryId);
        })->with(['offerings'])
               ->chunk(self::MAX_COMPANIES_LIMIT, function ($suppliers) use ($demand) {
                   foreach ($suppliers as $supplier) {
                       if ($supplier->id === $demand->buyer->id) {
                           continue;
                       }

                       $this->create($supplier->id, $demand->id);
                   }
               });
    }

    public function bulkCreateFromOffering(Offering $offering): void
    {
        $companyId = $offering->company->id;
        $demands   = Demand::where('subcategory_id', $offering->subcategory->id)
                           ->get();

        if ($demands->count() === 0) {
            return;
        }

        foreach ($demands as $demand) {
            if ($demand->buyer->id === $companyId) {
                continue;
            }

            if (!is_null(
                Lead::where('company_id', $companyId)
                    ->where('demand_id', $demand->id)
                    ->first()
            )) {
                continue;
            }

            $this->create($companyId, $demand->id);
        }
    }

    public function getLeadsGroupedByCompany(): Collection
    {
        $company = $this->authUserCompany();
        $leads   = $company->leads()->with('demand.buyer', 'demand.subcategory')->get();

        return $leads->groupBy(function (Lead $lead) {
            return $lead->demand->buyer->id;
        })->map(function (Collection $groupedLeads, int $buyerId) {
            $buyer = Company::find($buyerId);

            $demands = $groupedLeads->map(function ($lead) {
                return $lead->demand;
            })->unique('id');

            return [
                'leads'          => $groupedLeads->pluck('id'),
                'buyer'          => $buyer,
                'demands'        => $demands,
                'categories_ids' => $demands->pluck('subcategory_id')->toArray(),
                'isUnlocked'     => $this->isLocked($groupedLeads),
                'price'          => $this->getPricePerTier($demands->count()),
                'creditsCost'    => $this->getPricePerTier($demands->count()),
            ];
        });
    }

    public function updateStatus(array $leadsIds): void
    {
        foreach ($leadsIds as $leadId) {
            $lead = Lead::find($leadId);
            $lead->update(['status' => LeadsServiceInterface::STATUS_LEAD_UNLOCKED]);
        }
    }

    public function deleteOrphanedLeads(Collection $leads): void
    {
        if ($leads->count() > 0) {
            /** @var Lead $lead */
            foreach ($leads as $lead) {
                $lead->delete();
            }
        }
    }

    private function isLocked(Collection $groupedLeads): bool
    {
        return $groupedLeads->every(function (Lead $lead) {
            return $lead->status === self::STATUS_LEAD_UNLOCKED;
        });
    }

    private function getPricePerTier(int $categoriesCount): int
    {
        return match (true) {
            $categoriesCount >= 1 && $categoriesCount <= 2 => 10,
            $categoriesCount >= 3 && $categoriesCount <= 5 => 20,
            $categoriesCount >= 6 => 30,
            default => 0,
        };
    }
}
