<?php

namespace App\Jobs;

use App\Models\TempOffering;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeleteDetachedTempOffering implements ShouldQueue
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
            $tempOffering = TempOffering::where(
                [
                    'subcategory_id' => $subcategoryId,
                    'uuid'     => $this->uuid,
                ]
            )->first();


            $tempOffering->delete();
        }
    }
}
