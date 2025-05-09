<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Jobs\NotifyAdmins;
use App\Models\ContactMessage;
use App\Notifications\SendContactMessageCreatedNotification;
use App\Services\Contact\ContactServiceInterface;
use App\Services\Mail\MailServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function show(): View
    {
        return view('pages.contact');
    }

    public function index(): View
    {
        $messages = ContactMessage::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.contact_messages.index', ['messages' => $messages]);
    }

    public function showMessageSent(): \Illuminate\Contracts\View\View
    {
        return view('pages.contact-message-sent');
    }

    public function store(StoreContactMessageRequest $request, ContactServiceInterface $service): RedirectResponse
    {
        try {
            $validated = $request->validated();

            // honeypot input. if this is filled, the message is sent by bots
            if (!is_null($validated['favourite_restaurant'])) {
                return redirect()->route('contact.message.sent');
            }

            if (!$service->shouldStoreMessage($validated)) {
                return redirect()->route('contact.message.sent');
            }

            $message = ContactMessage::create($validated);
            NotifyAdmins::dispatch(
                subject: 'New contact message',
                template: MailServiceInterface::CONTACT_MESSAGE_RECEIVED,
                params: ['message' => $message]
            );

            return redirect()->route('contact.message.sent');
        } catch (\Exception $e) {
            Log::error(sprintf('ERROR: contact message could not be stored. Got: %s', $e->getMessage()));

            return redirect()->route('error.generic');
        }
    }
}
