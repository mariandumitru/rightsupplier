<?php

namespace App\Jobs;

use App\Dto\NotifyAdminsDto;
use App\Models\User;
use App\Services\SendgridEmailClient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use SendGrid\Mail\TypeException;

class NotifyAdmins implements ShouldQueue
{
    use Queueable;

    public function __construct(private NotifyAdminsDto $dto)
    {
    }

    /**
     * @throws TypeException
     */
    public function handle(): void
    {
        $admins     = User::where('is_admin', true)->get();
        $mailClient = new SendgridEmailClient();

        /** @var User $admin */
        foreach ($admins as $admin) {
            try {
                $mailClient->send($this->dto->getSubject(), $admin->email, $this->dto->getContent());
            } catch (\Exception $e) {
                Log::error($e->getMessage());
            }
        }
    }
}
