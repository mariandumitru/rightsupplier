<?php

namespace App\Console\Commands;

use App\Enums\CreditsHistoryReasonType;
use App\Models\Company;
use App\Models\CreditsHistory;
use Illuminate\Console\Command;

class UpdateCreditsHistoryTable extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-credits-history-table';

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
        $companies = Company::where('credits', '>', 0)->get();
        foreach ($companies as $company) {
            try {
                $history = CreditsHistory::create(
                    [
                        'user_id'       => $company->user->id,
                        'lead_id'       => null,
                        'amount'        => $company->credits,
                        'reason'        => CreditsHistoryReasonType::Initial->value,
                        'balance_after' => $company->credits,
                    ]
                );
                $this->info("Created credits history record for Company ID {$company->id} with History ID {$history->id} and Amount {$company->credits}");
            } catch (\Exception $e) {
                $this->error("Failed to create credits history record for Company ID {$company->id}: " . $e->getMessage());
                continue;
            }
        }
    }
}
