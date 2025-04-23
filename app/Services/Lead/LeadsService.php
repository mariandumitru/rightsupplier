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
use Illuminate\Support\Facades\Log;

class LeadsService implements LeadsServiceInterface
{
    use AuthUser;

    public function create(Demand $demand, int $supplierId): Lead
    {
        $lead = Lead::where(['supplier_id' => $supplierId, 'buyer_id' => $demand->buyer->id])->first();

        if ($lead instanceof Lead) {
            $demandsIds        = $lead->demands_ids ?? [];
            $demandsIds[]      = $demand->id;
            $lead->demands_ids = $demandsIds;
            $lead->save();
        } else {
            $lead = Lead::create(
                [
                    'supplier_id' => $supplierId,
                    'buyer_id'    => $demand->buyer->id,
                    'demands_ids' => [$demand->id],
                    'status'      => LeadsServiceInterface::STATUS_LEAD_LOCKED,
                ]
            );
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

        $demands = Demand::where('subcategory_id', $offering->subcategory_id)
                         ->whereHas('buyer', fn($q) => $q->where('id', '!=', $company->id))
                         ->with('buyer')
                         ->get();

        if ($demands->isEmpty()) {
            return;
        }

        $existingLeads = Lead::where('supplier_id', $company->id)
                             ->whereIn('buyer_id', $demands->pluck('buyer_id')->unique())
                             ->get(['buyer_id', 'demands_ids']);

        $existingMap = $existingLeads->flatMap(function ($lead) {
            return collect($lead->demands_ids)->mapWithKeys(fn($id) => [$lead->buyer_id . ':' . $id => true]);
        });

        foreach ($demands as $demand) {
            $key = $demand->buyer_id . ':' . $demand->id;

            if (!isset($existingMap[$key])) {
                $this->create($demand, $company->id);
            }
        }

        if (env('APP_ENV') !== 'local' || $company->user->email === env('MAIL_FROM_ADDRESS')) {
            $notificationDto = new CreateNotificationDto(
                userId:      $company->user->id,
                title:       __('lead_notification.subject', ['company' => $company->name]),
                description: __('lead_notification.buyer_identified'),
                url:         'leads.locked.index',
                type:        'New lead',
            );

            Bus::chain([
                           SendEmail::dispatch(
                               user:     $company->user,
                               params:   ['user' => $company->user, 'language' => App::getLocale()],
                               template: MailServiceInterface::NEW_LEAD_TEMPLATE,
                           ),
                           new CreateNotification($notificationDto),
                       ])->dispatch();
        }
    }

    public function getLockedLeads(): LengthAwarePaginator
    {
        $leads = $this->authUserCompany()->leads()->where('status', 'locked')->orderBy('created_at', 'desc')->paginate(10);
        $leads->getCollection()->transform(function ($lead) {
            $cost              = $this->getPricePerTier(count($lead->demands_ids));
            $lead->price       = $cost;
            $lead->creditsCost = $cost;
            $lead->demands     = Demand::whereIn('id', $lead->demands_ids)->get();

            return $lead;
        });

        return $leads;
    }

    public function getUnlockedLeads(): LengthAwarePaginator
    {
        $leads = $this->authUserCompany()->leads()->where('status', 'unlocked')->orderBy('created_at', 'desc')->paginate(5);
        $leads->getCollection()->transform(function ($lead) {
            $cost              = $this->getPricePerTier(count($lead->demands_ids));
            $lead->price       = $cost;
            $lead->creditsCost = $cost;
            $lead->demands     = Demand::whereIn('id', $lead->demands_ids)->get();

            return $lead;
        });

        return $leads;
    }

    public function getLeadsByStatus(string $status): LengthAwarePaginator
    {
        $leads = $this->authUserCompany()
                      ->leads()
                      ->where('status', $status)
                      ->orderBy('created_at', 'desc')
                      ->paginate(20);

        $allDemandIds = $leads->getCollection()
                              ->pluck('demands_ids')
                              ->flatten()
                              ->unique()
                              ->values();

        $demands = Demand::with('subcategory')
                         ->whereIn('id', $allDemandIds)
                         ->get()
                         ->keyBy('id');

        $leads->getCollection()->transform(function ($lead) use ($demands) {
            $cost              = $this->getPricePerTier(count($lead->demands_ids));
            $lead->price       = $cost;
            $lead->creditsCost = $cost;

            $lead->demands = collect($lead->demands_ids)->map(fn($id) => $demands->get($id))->filter();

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

    private function getLeadsByDemandId(int $demandId): ?Collection
    {
        try {
            return Lead::whereJsonContains('demands_ids', $demandId)->get();

        } catch (\Exception $e) {
            Log::error('Unable to get leads by demand id: ' . $e->getMessage());

            return null;
        }
    }
}
