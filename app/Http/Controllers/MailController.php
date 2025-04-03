<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendEmailsRequest;
use App\Jobs\SendSignupInvitations;
use App\Mail\SignupInvitation;
use App\Services\Mail\MailServiceInterface;
use App\Services\Settings\SettingsServiceInterface;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class MailController extends Controller
{
    public function showEmailForm(SettingsServiceInterface $settingsService): View
    {
        $data = $settingsService->getLanguageData();

        return view('admin.emails.send', ['codeToLanguageMap' => $data['language_map'], 'flags' => $data['flags']]);
    }

    public function sendEmail(MailServiceInterface $mailService, SendEmailsRequest $request): RedirectResponse
    {
        $validated  = $request->validated();
        $emailsData = $mailService->getValidatedEmails($validated);

        collect($emailsData['valid_emails'])->chunk(10)->each(function ($chunk) use ($validated) {
            Bus::dispatch(new SendSignupInvitations($chunk->all(), $validated['language']));
        });

        $message = $mailService->getMessage($emailsData);

        return redirect()->back()->with('message', $message);
    }


    /** ADMIN EMAILS */
    public function adminEmailsIndex(): View
    {
        return view('admin.emails.index');
    }

    public function previewEmail(string $emailName): View
    {
        $name = $emailName;
        $user = $this->authUser();

        return view(sprintf('mail.%s', $name), ['user' => $user]);
    }

    public function testEmail(): View|RedirectResponse
    {
        $user = $this->authUser();

        try {
            Mail::to($user->email)->send(new SignupInvitation('ro'));
        } catch (Exception $e) {
            return view('error', ['error' => $e->getMessage()]);
        }

        return redirect()->route('dashboard');
    }
}
