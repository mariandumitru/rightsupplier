<?php

namespace App\Console\Commands;

use App\Enums\Currency;
use App\Enums\LeadStatus;
use App\Enums\PaymentType;
use App\Models\Company;
use App\Models\Lead;
use App\Models\Purchase;
use Illuminate\Console\Command;

class UpdatePurchases extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-purchases';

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
        $purchases = Purchase::all();

        foreach ($purchases as $purchase) {
            $buyer = Company::where('name', $purchase->lead)->first();

            if (is_null($buyer)) {
                $this->error("Buyer {$purchase->lead} not found");
                continue;
            }

            $lead = Lead::where(
                [
                    'supplier_id' => $purchase->company_id,
                    'buyer_id'    => $buyer->id,
                    'status'      => LeadStatus::Unlocked->value,
                    'updated_at'  => $purchase->purchased_at,
                ]
            )->first();

            if (is_null($lead)) {
                $this->error("Lead for buyer {$purchase->lead} not found");
                continue;
            }

            $paymentType            = $purchase->unit === 'euro' ? PaymentType::Card->value : PaymentType::Credit->value;
            $purchase->lead_id      = $lead->id;
            $purchase->payment_type = $paymentType;
            $purchase->currency     = $paymentType === PaymentType::Card->value ? Currency::Eur->value : Currency::Credit->value;

            $purchase->save();

            $this->info("Purchase {$purchase->id} updated");
        }
    }
}
