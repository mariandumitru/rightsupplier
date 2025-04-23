<?php

namespace App\Console\Commands;

use App\Models\Demand;
use App\Models\Lead;
use App\Models\Offering;
use App\Models\Opportunity;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MigrateLeadsToOpportunitiesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:leads-to-opportunities';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting migration at: ' . Carbon::now()->format('Y-m-d H:i:s'));

        $count = 0;

        Lead::chunk(100, function ($leads) use (&$count) {
            foreach ($leads as $lead) {
                foreach ($lead->demands_ids as $demandId) {
                    $demand = Demand::with('subcategory.category')->find($demandId);

                    if (!$demand) {
                        $this->warn("Demand ID {$demandId} not found. Skipping.");
                        continue;
                    }

                    $offering = Offering::where('subcategory_id', $demand->subcategory_id)
                                        ->where('company_id', $lead->supplier_id)
                                        ->first();

                    if (!$offering) {
                        $this->warn("No offering found for demand {$demand->id} and supplier {$lead->supplier_id}. Skipping.");
                        continue;
                    }

                    Opportunity::create(
                        [
                            'supplier_id' => $lead->supplier_id,
                            'offering_id' => $offering->id,
                            'demand_id'   => $demand->id,
                            'category_id' => $demand->subcategory->category->id ?? null,
                            'is_locked'   => $lead->status === 'locked',
                        ]
                    );

                    $count++;
                }
            }
        });

        $this->info("Done. Migrated {$count} opportunities at " . Carbon::now()->format('Y-m-d H:i:s'));

        return Command::SUCCESS;
    }
}
