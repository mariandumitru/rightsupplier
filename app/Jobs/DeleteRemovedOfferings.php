<?php

namespace App\Jobs;

use App\Models\Offering;
use App\Services\Lead\LeadsServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeleteRemovedOfferings implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly LeadsServiceInterface $leadsService,
        private array $subCategoriesIds,
        private int $companyId
    )
    {
    }

    public function handle(): void
    {
        foreach ($this->subCategoriesIds as $subcategoryId) {
            $offering = Offering::where(
                [
                    'subcategory_id' => $subcategoryId,
                    'company_id'     => $this->companyId,
                ]
            )->first();

            DeleteOfferings::dispatch($offering, $this->leadsService);
        }
    }
}
