<?php

namespace App\Services\Demand;

use App\Jobs\CreateLeadFromDemand;
use App\Jobs\DeleteTempDemands;
use App\Jobs\NotifyAdmins;
use App\Models\Demand;
use App\Models\TempDemand;
use App\Traits\AuthUser;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class DemandService implements DemandServiceInterface
{
    use AuthUser;

    /**
     * @throws Exception
     */
    public function createDemand(array $validated): Demand
    {
        try {
            $demand = Demand::where(
                [
                    'company_id'     => $validated['company_id'],
                    'subcategory_id' => $validated['subcategory_id'],
                ]
            )->first();

            if (is_null($demand)) {
                $demand      = Demand::create($validated);
                $company     = $demand->buyer->name;
                $subcategory = $demand->subcategory->name;
                $description = $demand->description;
                Bus::chain(
                    [
                        new CreateLeadFromDemand($demand),
                        new NotifyAdmins(
                            subject: 'New demand added',
                            content: sprintf('%s company just added a demand for %s with this description: %s', $company, $subcategory, $description)
                        ),
                    ]
                )->dispatch();
            }
        } catch (\Exception $e) {
            Log::error(sprintf('ERROR: could not create demand. Got: %s', $e->getMessage()));

            throw new Exception($e->getMessage());
        }

        return $demand;
    }

    public function getDemandsGroupedByCategory(): Collection
    {
        $company = $this->authUserCompany();

        return $company->demands
            ->mapToGroups(function ($demand) {
                $categoryId = $demand->subcategory->category->id;

                return [$categoryId => $demand];
            });
    }

    public function getDemands(array $demandsIds): Collection
    {
        return Demand::whereIn('id', $demandsIds)->get();
    }

    public function getExistingTempSubcategoryIds(int $categoryId): array
    {
        return TempDemand::where(
            [
                'uuid'        => Session::get(self::TEMP_DEMAND_SESSION_KEY),
                'category_id' => $categoryId,
            ]

        )->pluck('subcategory_id')->toArray();
    }

    public function createTempDemand(array $validated): void
    {
        $uuid       = Session::get(self::TEMP_DEMAND_SESSION_KEY);
        $tempDemand = TempDemand::where(['uuid' => $uuid, 'subcategory_id' => $validated['subcategory_id']])->first();

        if (is_null($tempDemand)) {
            $data = array_merge($validated, ['uuid' => $uuid]);
            TempDemand::create($data);
        }
    }

    public function getTempDemands(): Collection
    {
        return TempDemand::where('uuid', Session::get(self::TEMP_DEMAND_SESSION_KEY))->get();
    }

    /**
     * @throws Exception
     */
    public function createDemandsFromTemp(int $companyId): void
    {
        $tempDemands = $this->getTempDemands();

        /** @var TempDemand $tempDemand */
        foreach ($tempDemands as $tempDemand) {
            $temp               = $tempDemand->toArray();
            $temp['company_id'] = $companyId;
            $this->createDemand($temp);
        }

        DeleteTempDemands::dispatch();

        Session::remove(self::TEMP_DEMAND_SESSION_KEY);
    }
}
