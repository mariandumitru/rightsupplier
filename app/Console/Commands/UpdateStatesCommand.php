<?php

namespace App\Console\Commands;

use App\Models\Country;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class UpdateStatesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:states-names';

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
        $country = Country::where('iso2', 'RO')->first();
        foreach ($country->states as $state) {
            if (Str::contains($state->name, 'County')) {
                $name = Str::replace('County', '', $state->name);
                $state->name = trim($name);
                $state->save();
            }
        }
    }
}
