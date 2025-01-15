<?php

namespace App\Jobs;

use App\Models\TempDemand;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeleteDetachedTempDemand implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private array $existingSubcategoriesIds,
        private array $subCategoriesIds,
        private string $uuid,
    )
    {
    }

    public function handle(): void
    {
        $subcategoriesIdsToDetach = array_diff($this->existingSubcategoriesIds, $this->subCategoriesIds);

        foreach ($subcategoriesIdsToDetach as $key => $subcategoryId) {
            $tempDemand = TempDemand::where(
                [
                    'subcategory_id' => $subcategoryId,
                    'uuid'     => $this->uuid,
                ]
            )->first();


            $tempDemand->delete();
        }
    }
}
