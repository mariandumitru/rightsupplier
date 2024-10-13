<?php

namespace App\Jobs;

use App\Models\Company;
use App\Services\Address\AddressServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreateAddress implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private array $validated,
        private int $companyId,
    )
    {
    }

    /**
     * Execute the job.
     */
    public function handle(AddressServiceInterface $addressService): void
    {
        $addressService->create($this->validated, $this->companyId);
    }
}
