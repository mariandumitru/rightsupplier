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
    public function __construct(private readonly User $user)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $languageCode = session('language') ?? request()->getPreferredLanguage(['en', 'ro']);
        Setting::create(['user_id' => $this->user->id, 'name' => 'language', 'value' => $languageCode]);
    }
}
