<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendEmailsRequest;
use App\Jobs\SendSignupInvitations;
use App\Services\Mail\MailServiceInterface;
use App\Services\SendgridEmailClient;
use App\Services\Settings\SettingsServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class MailController extends Controller
{
    public function showEmailForm(SettingsServiceInterface $settingsService): View
    {
        $data = $settingsService->getLanguageData();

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
        $emailsData = $mailService->getValidatedEmails($validated);

        collect($emailsData['valid_emails'])->chunk(10)->each(function ($chunk) use ($validated) {
            Bus::dispatch(new SendSignupInvitations($chunk->all(), $validated['language']));
        });

        $message = $mailService->getMessage($emailsData);

        return redirect()->back()->with('message', $message);
    }

    public function sendSendgridEmail()
    {
        try {
            $client = new SendgridEmailClient();
            $response = $client->send('test sendgrid api', 'dumitrumarian2503@gmail.com', 'test sendgrid api');

            return response()->json(['code' => $response->statusCode(), 'message' => $response->body()]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return view('errors.generic');
        }
    }
}
