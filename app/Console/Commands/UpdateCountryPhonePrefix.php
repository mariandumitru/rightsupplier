<?php

namespace App\Console\Commands;

use App\Models\Country;
use Illuminate\Console\Command;

class UpdateCountryPhonePrefix extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:country-phone-prefix';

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
        $countries = Country::all();
        foreach ($countries as $country) {
            $country->phone_code = sprintf('+%s', $country->phone_code);
            $country->save();
        }
    }
}
