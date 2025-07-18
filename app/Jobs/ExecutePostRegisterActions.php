<?php

namespace App\Jobs;

use App\Mail\NewUser;
use App\Mail\Welcome;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ExecutePostRegisterActions implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private User $user, private string $language = 'en')
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            /** @var User $admin */
            $admin = User::where('email', env('ADMIN_EMAIL'))->first();
            Mail::to($admin->email)->send(new NewUser($this->user));
        } catch (\Exception $e) {
            Log::error('ERROR trying to notify admins about new user: ' . $e->getMessage());
        }

        try {
            Mail::to($this->user->email)->send(new Welcome(['user' => $this->user, 'language' => $this->language]));
        } catch (\Exception $e) {
            Log::error('ERROR trying to send welcome email: ' . $e->getMessage());
        }

        try {
            Setting::create(['user_id' => $this->user->id, 'name' => 'language', 'value' => $this->language]);
        } catch (\Exception $e) {
            Log::error('ERROR trying to create language settings: ' . $e->getMessage());
        }
    }
}
