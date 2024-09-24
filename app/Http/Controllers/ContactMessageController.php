<?php

namespace App\Http\Controllers;

use App\Events\ContactMessageCreated;
use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(): View
    {
        return view('pages.contact');
    }

    public function adminIndex(): View
    {
        $messages = ContactMessage::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.contact_messages.index', ['messages' => $messages]);
    }

    public function showMessageSent(): \Illuminate\Contracts\View\View
    {
        return view('pages.contact-message-sent');
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse|View
    {
        try {
            $validated = $request->validated();
            ContactMessage::create($validated);

            event(new ContactMessageCreated());

            return redirect()->route('contact.message.sent');
        } catch (\Exception $e) {
            Log::error(sprintf('ERROR: contact message could not be stored. Got: %s', $e->getMessage()));

            return view('errors.generic');
        }
    }
}
