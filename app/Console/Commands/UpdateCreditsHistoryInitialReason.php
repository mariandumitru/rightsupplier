<?php

namespace App\Console\Commands;

use App\Enums\CreditsHistoryReasonType;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateCreditsHistoryInitialReason extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:credits-history-initial-reason';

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
        try {
            DB::table('credits_history')
              ->where('reason', CreditsHistoryReasonType::Initial->value)
              ->update(['reason' => 'Balance at 19.09.2025']);
            $this->info('Successfully updated credits history initial reason.');
        } catch (\Exception $e) {
            $this->error('Failed to update credits history initial reason: ' . $e->getMessage());

            return;
        }

    }
}
