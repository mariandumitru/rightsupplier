<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\SendToMarianNotification;
use Illuminate\Console\Command;

class SendToMarian extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-to-marian';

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
        $marian = User::where('email', 'd.mariandev@gmail.com')->first();
        $marian->notify(new SendToMarianNotification());
    }
}
