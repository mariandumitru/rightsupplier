<?php

namespace App\Console\Commands;

use App\Models\Demand;
use Illuminate\Console\Command;

class AddUserIdToExistingDemands extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:add-user-id-to-existing-demands';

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
        /** @var Demand $demand */
        foreach (Demand::all() as $demand) {
            $demand->user_id = $demand->buyer->user->id;
            $demand->save();
        }
    }
}
