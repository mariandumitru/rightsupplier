<?php

namespace App\Console\Commands;

use App\Models\Lead;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrateDemandsIdsToNewPivotTable extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-demands-ids-to-new-pivot-table';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $leads = Lead::all();

        foreach ($leads as $lead) {
            $demandsIds = $lead->demands_ids;
            foreach ($demandsIds as $demandId) {
                try {
                    DB::table('demand_lead')->insert(['demand_id' => $demandId, 'lead_id' => $lead->id]);
                    $this->info("Inserted demand_id {$demandId} for lead_id {$lead->id}");
                } catch (\Exception $e) {
                    $this->error("Failed to insert demand_id {$demandId} for lead_id {$lead->id}: " . $e->getMessage());
                }
            }
        }
    }
}
