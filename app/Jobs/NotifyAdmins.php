<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\Notification\MailNotificationServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use SendGrid\Mail\TypeException;

class NotifyAdmins implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private string  $subject,
        private string  $content = '',
        private ?array  $params = null,
        private ?string $template = null
    )
    {
    }

    /**
     * @throws TypeException
     */
    public function handle(MailNotificationServiceInterface $maiService): void
    {
        if (env('APP_ENV') === 'local' && $this->subject === 'We have a new user') {
            return;
        }

        /** @var User $admin */
        $admin   = User::where('email', env('MAIL_FROM_ADDRESS'))->first();
        $content = !is_null($this->template) ? View::make($this->template, $this->params)->render() : $this->content;

        try {
            //$maiService->send($this->subject, $admin->email, $content);
            $maiService->send($this->subject, 'dumitrumarian2503@gmail.com', $content);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }
}
