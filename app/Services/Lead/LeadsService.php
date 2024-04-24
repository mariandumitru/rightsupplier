<?php

namespace App\Services\Lead;

use App\Models\Company;
use App\Models\Demand;
use App\Models\Lead;
use App\Models\Offering;
use App\Notifications\LeadNotification;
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

    public function create(Demand $demand, int $supplierId): void
    {
        $lead = Lead::where(['supplier_id' => $supplierId, 'buyer_id' => $demand->buyer->id])->first();

        if ($lead instanceof Lead) {
            $demandsIds = $lead->demands_ids ?? [];
            $demandsIds[] = $demand->id;
            $lead->demands_ids = $demandsIds;
            $lead->save();
        } else {
            Lead::create(
                [
                    'supplier_id' => $supplierId,
                    'buyer_id'  => $demand->buyer->id,
                    'demands_ids'  => [$demand->id],
                    'status'     => LeadsServiceInterface::STATUS_LEAD_LOCKED,
                ]
            );
        }
    }

    public function bulkCreateFromDemand(Demand $demand): void
    {
        $subcategoryId = $demand->subcategory->id;
        Company::whereHas('offerings', function ($query) use ($subcategoryId) {
            $query->where('subcategory_id', $subcategoryId);
        })->with(['offerings'])
               ->chunk(self::MAX_COMPANIES_LIMIT, function ($suppliers) use ($demand) {
                   /** @var Company $supplier */
                   foreach ($suppliers as $supplier) {
                       if ($supplier->id === $demand->buyer->id) {
                           continue;
                       }

                       $this->create($demand, $supplier->id);

                       $supplier->user->notify(new LeadNotification($supplier->name));
                   }
               });
    }

    public function bulkCreateFromOffering(Offering $offering): void
    {
        $company = $offering->company;
        $demands = Demand::where('subcategory_id', $offering->subcategory->id)
                         ->get();

        if ($demands->count() === 0) {
            return;
        }

        foreach ($demands as $demand) {
            if ($demand->buyer->id === $company->id) {
                continue;
            }

            if (!is_null(
                Lead::where(['supplier_id' => $company->id, 'buyer_id' => $demand->buyer->id])
                    ->whereRaw('JSON_CONTAINS(demands_ids, ?)', ['"' . $demand->id . '"'])
                    ->first()
            )) {
                continue;
            }

            $this->create($demand, $company->id,);
        }

        $company->user->notify(new LeadNotification($company->name));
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
                'user_name'      => $this->authUser()->getFullName(),
                'leads_ids'          => $groupedLeads->pluck('id'),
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
