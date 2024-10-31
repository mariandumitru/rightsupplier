<?php

namespace App\Jobs;

use App\Models\TempOffering;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeleteRemovedTempOfferings implements ShouldQueue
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
            $offering = TempOffering::where(
                [
                    'subcategory_id' => $subcategoryId,
                    'uuid'     => $this->uuid,
                ]
            )->first();

            $offering->delete();
        }
    }
}
