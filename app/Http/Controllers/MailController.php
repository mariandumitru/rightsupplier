<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendEmailsRequest;
use App\Jobs\SendSignupInvitations;
use App\Services\Mail\MailServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Bus;
use Illuminate\View\View;

class MailController extends Controller
{
    public function showEmailForm(MailServiceInterface $mailService): View
    {
        $data = $mailService->getLanguageData();

        return view(
            'admin.emails.send',
            [
                'codeToLanguageMap' => $data['language_map'],
                'flags' => $data['flags'],
            ]
        );
    }

    public function sendEmail(
        MailServiceInterface $mailService,
        SendEmailsRequest $request
    ): RedirectResponse {
        $validated = $request->validated();
        $emailsData = $mailService->getEmails($validated);

        collect($emailsData['valid_emails'])->chunk(10)->each(function ($chunk) use ($validated) {
            Bus::dispatch(new SendSignupInvitations($chunk->all(), $validated['language']));
        });

        $message = $mailService->getMessage($emailsData);

        return redirect()->back()->with('message', $message);
    }
}
