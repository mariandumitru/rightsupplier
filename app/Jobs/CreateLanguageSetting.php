<?php

namespace App\Jobs;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreateLanguageSetting implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly User $user,
        private string $language
    )
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Setting::create(['user_id' => $this->user->id, 'name' => 'language', 'value' => $this->language]);
    }
}
