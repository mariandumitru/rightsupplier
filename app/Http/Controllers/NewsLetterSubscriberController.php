<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsLetterSubscriberRequest;
use App\Models\NewsLetterSubscriber;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class NewsLetterSubscriberController extends Controller
{
    public function storeSubscriber(StoreNewsLetterSubscriberRequest $request)
    {
        $validated = $request->validated();
        try {
            if (NewsLetterSubscriber::where('email', $validated['email'])->exists()) {
                return redirect()->route('newsletter.subscribe.success')
                                 ->with('success', __('newsletter.already_subscribed'));
            }

            NewsLetterSubscriber::create($validated);

            return redirect()->route('newsletter.subscribe.success')
                             ->with('success', __('newsletter.confirmation'));
        } catch (\Exception $e) {
            Log::error(sprintf('Error subscribing to newsletter: %s', $e->getMessage()));

            return redirect()->route('error.generic');
        }
    }

    public function showSubscribedSuccess(): View
    {
        return view('newsletter.subscribe-success');
    }
}
