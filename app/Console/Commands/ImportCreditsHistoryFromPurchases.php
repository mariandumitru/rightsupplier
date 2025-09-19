<?php

namespace App\Console\Commands;

use App\Enums\CreditsHistoryReasonType;
use App\Enums\PaymentType;
use App\Models\CreditsHistory;
use App\Models\Purchase;
use App\Services\Credit\CreditServiceInterface;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ImportCreditsHistoryFromPurchases extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:credits-history';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $purchases = Purchase::where('payment_type', PaymentType::Credit->value)->get();

        /** @var Purchase $purchase */
        foreach ($purchases as $purchase) {
            try {
                $company = $purchase->company;
                $user    = $company->user;
                $amount  = $purchase->price;
                $reason  = CreditsHistoryReasonType::Spend->value;
                $leadId  = $purchase->lead_id ?? null;

                DB::table('credits_history')->insert(
                    [
                        'user_id'       => $user->id,
                        'lead_id'       => $leadId,
                        'amount'        => -$amount,
                        'reason'        => $reason,
                        'balance_after' => $company->credits,
                        'created_at'    => $purchase->purchased_at,
                        'updated_at'    => $purchase->purchased_at,
                    ]
                );
                $this->info('Imported credits history for purchase ID ' . $purchase->id);
            } catch (\Exception $e) {
                $this->error('Failed to import credits history for purchase ID ' . $purchase->id . ': ' . $e->getMessage());
                continue;
            }
        }
    }
}
