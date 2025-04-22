<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Notification\MailNotificationServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use Illuminate\Support\Facades\View as ViewFacade;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request, MailNotificationServiceInterface $maiService): RedirectResponse
    {
        $request->validate([
                               'email' => ['required', 'email'],
                           ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        $template = 'mail.reset_password';
        $content  = ViewFacade::make($template)->render();
        $status   = 'passwords.sent';

        try {
            $maiService->send(__('auth.password_reset_mail_subject'), $request->get('email'), $content);
        } catch (\Exception $e) {
            Log::error(sprintf('Error sending email template %s, got: %s', $template, $e->getMessage()));
            $status = 'passwords.not.sent';
        }

        return $status == Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withInput($request->only('email'))
                    ->withErrors(['email' => __($status)]);
    }
}
