<?php

namespace Tests\Unit\Jobs;

use App\Jobs\CreateLeadFromDemand;
use App\Models\Demand;
use App\Services\Lead\LeadsServiceInterface;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class CreateLeadFromDemandTest extends TestCase
{
    public function test_it_calls_bulk_create_from_demand()
    {
        $demand       = \Mockery::mock(Demand::class);
        $leadsService = \Mockery::mock(LeadsServiceInterface::class);
        $leadsService->shouldReceive('bulkCreateFromDemand')->once()->with($demand);

        $job = new CreateLeadFromDemand($demand);
        $job->handle($leadsService);
    }

    public function test_it_logs_error_when_bulk_create_throws()
    {
        Log::shouldReceive('error')
           ->once()
           ->withArgs(function ($message) {
               return str_contains($message, 'Could not create bulk leads from demand');
           });

        $demand       = \Mockery::mock(Demand::class);
        $leadsService = \Mockery::mock(LeadsServiceInterface::class);
        $leadsService->shouldReceive('bulkCreateFromDemand')
                     ->once()
                     ->with($demand)
                     ->andThrow(new \Exception('Test failure'));

        $job = new CreateLeadFromDemand($demand);
        $job->handle($leadsService);
    }
}
