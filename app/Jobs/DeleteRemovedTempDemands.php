<?php

namespace App\Jobs;

use App\Models\TempDemand;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeleteRemovedTempDemands implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private array $existingSubcategoriesIds,
        private string $uuid
    )
    {
    }

    public function handle(): void
    {
        foreach ($this->existingSubcategoriesIds as $subcategoryId) {
            $demand = TempDemand::where(
                [
                    'subcategory_id' => $subcategoryId,
                    'uuid'     => $this->uuid,
                ]
            )->first();

            $demand->delete();
        }
    }
}
