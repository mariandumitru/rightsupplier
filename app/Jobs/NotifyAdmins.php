<?php

namespace App\Jobs;

use App\Mail\ContactMessageReceived;
use App\Mail\NewDemand;
use App\Mail\NewUser;
use App\Mail\PendingSubcategoryCreated;
use App\Models\User;
use App\Services\Mail\MailServiceInterface;
use App\Services\Notification\MailNotificationServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use SendGrid\Mail\TypeException;

class NotifyAdmins implements ShouldQueue
{
    use Queueable;

    public function __construct(private string $template, private array $params = [])
    {
    }

    /**
     * @throws TypeException
     */
    public function handle(MailNotificationServiceInterface $maiService): void
    {
//        if (env('APP_ENV') === 'local' && $this->subject === 'We have a new user') {
//            return;
//        }

        /** @var User $admin */
        $admin = User::where('email', env('ADMIN_EMAIL'))->first();

        try {
            switch ($this->template) {
                case MailServiceInterface::CONTACT_MESSAGE_RECEIVED:
                    Mail::to($admin->email)->send(new ContactMessageReceived($this->params['message']));
                    break;
                case MailServiceInterface::PENDING_OFFER_CREATED:
                    Mail::to($admin->email)->send(new PendingSubcategoryCreated($this->params['pending_subcategory']));
                    break;
                case MailServiceInterface::NEW_USER:
                    Mail::to($admin->email)->send(new NewUser($this->params['user']));
                    break;
                case MailServiceInterface::NEW_DEMAND:
                    Mail::to($admin->email)->send(new NewDemand($this->params['demand']));
                    break;
                default:
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }
}
