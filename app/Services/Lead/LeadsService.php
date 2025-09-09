<?php

namespace App\Services\Lead;

use App\Dto\CreateNotificationDto;
use App\Jobs\CreateNotification;
use App\Jobs\DeleteDemandFromLeads;
use App\Jobs\SendEmail;
use App\Models\Company;
use App\Models\Demand;
use App\Models\Lead;
use App\Models\Offering;
use App\Services\Mail\MailServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LeadsService implements LeadsServiceInterface
{
    use AuthUser;

    public function create(Demand $demand, int $supplierId): Lead
    {
        $lead = Lead::where(['supplier_id' => $supplierId, 'buyer_id' => $demand->buyer->id])->first();

        if ($lead instanceof Lead) {
            DB::table('demand_lead')->insert(['demand_id' => $demand->id, 'lead_id' => $lead->id]);
        } else {
            $lead = Lead::create(
                [
                    'supplier_id' => $supplierId,
                    'buyer_id'    => $demand->buyer->id,
                    'status'      => LeadsServiceInterface::STATUS_LEAD_LOCKED,
                ]
            );

            DB::table('demand_lead')->insert(['demand_id' => $demand->id, 'lead_id' => $lead->id]);
        }

        return $lead;
    }

    public function bulkCreateFromDemand(Demand $demand): void
    {
        try {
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
                           $notificationDto = new CreateNotificationDto(
                               userId:      $supplier->user->id,
                               title:       __('lead_notification.subject', ['company' => $supplier->name]),
                               description: __('lead_notification.buyer_identified'),
                               url:         'leads.locked.index',
                               type:        'New lead',
                           );

                           $language = App::getLocale();

                           Bus::chain(
                               [
                                   new SendEmail(
                                       user:     $supplier->user,
                                       params:   ['user' => $supplier->user, 'language' => $language],
                                       template: MailServiceInterface::NEW_LEAD_TEMPLATE,

                                   ),
                                   new CreateNotification($notificationDto),
                               ]
                           )->dispatch();
                       }
                   });
        } catch (\Exception $e) {
            throw $e;
        }

    }

    public function bulkCreateFromOffering(Offering $offering): void
    {
        $company = $offering->company;

        $demands = Demand::query()
                         ->where('subcategory_id', $offering->subcategory->id)
                         ->with('buyer:id')
                         ->get();

        if ($demands->isEmpty()) {
            return;
        }

        foreach ($demands as $demand) {
            if ($demand->buyer?->id === $company->id) {
                continue;
            }

            $alreadyExists = Lead::query()
                                 ->where('supplier_id', $company->id)
                                 ->where('buyer_id', $demand->buyer->id)
                                 ->whereHas('demands', fn($q) => $q->where('demands.id', $demand->id))
                                 ->exists();

            if ($alreadyExists) {
                continue;
            }

            $this->create($demand, $company->id);
        }

        if (env('APP_ENV') === 'local' && $company->user->email !== env('ADMIN_EMAIL')) {
            return;
        }

        $language = App::getLocale();

        $notificationDto = new CreateNotificationDto(
            userId:      $company->user->id,
            title:       __('lead_notification.subject', ['company' => $company->name]),
            description: __('lead_notification.buyer_identified'),
            url:         'leads.locked.index',
            type:        'New lead',
        );

        Bus::chain([
                       new SendEmail(
                           user:     $company->user,
                           params:   ['user' => $company->user, 'language' => $language],
                           template: MailServiceInterface::NEW_LEAD_TEMPLATE,
                       ),
                       new CreateNotification($notificationDto),
                   ])->dispatch();
    }

    public function getLeadsByStatus(Company $company, string $status): LengthAwarePaginator
    {
        $leads = $company->leads()
                         ->where('status', $status)
                         ->with(['demands.subcategory'])
                         ->withCount('demands')
                         ->latest()
                         ->paginate(20);

        $leads->getCollection()->transform(function (Lead $lead) {
            $cost              = $this->getPricePerTier($lead->demands_count);
            $lead->price       = $cost;
            $lead->creditsCost = $cost;

            return $lead;
        });

        return $leads;
    }

    public function updateStatus(int $leadId): void
    {
        $lead = Lead::find($leadId);
        $lead->update(['status' => LeadsServiceInterface::STATUS_LEAD_UNLOCKED]);
    }

    public function deleteDemandFromLeads(int $demandId): void
    {
        try {
            $leads = $this->getLeadsByDemandId($demandId);

            $leads->chunk(10)->each(function ($chunk) use ($demandId) {
                Bus::dispatch(new DeleteDemandFromLeads($chunk, $demandId));
            });

        } catch (\Exception $e) {
            Log::error('Unable to delete demands from leads: ' . $e->getMessage());
        }

    }

    public function getPricePerTier(int $categoriesCount): int
    {
        return match (true) {
            $categoriesCount >= 1 && $categoriesCount <= 3 => 10,
            $categoriesCount >= 4 && $categoriesCount <= 6 => 18,
            $categoriesCount >= 7 && $categoriesCount <= 10 => 25,
            $categoriesCount >= 11 => 30,
            default => 0,
        };
    }

    public function checkIfTempOfferingCouldHaveLeads(Collection $tempOfferings): bool
    {
        foreach ($tempOfferings as $offering) {
            $demand = Demand::where('subcategory_id', $offering->subcategory->id)
                            ->first();

            if ($demand instanceof Demand) {
                return true;
            }
        }

        return false;
    }

    public function getPurchasedLeadType(int $amount): string
    {
        return self::PRICE_NAME_MAP[$amount];
    }

    private function getLeadsByDemandId(int $demandId): ?Collection
    {
        try {
            return Lead::query()
                       ->whereHas('demands', fn($q) => $q->where('demands.id', $demandId))
                       ->get();

        } catch (\Throwable $e) {
            Log::error('Unable to get leads by demand id: ' . $e->getMessage());

            return null;
        }
    }
}
