<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayWithCreditsRequest;
use App\Services\Credit\CreditServiceInterface;
use Exception;
use Illuminate\Http\RedirectResponse;

class CreditController extends Controller
{
    public function pay(PayWithCreditsRequest $request, CreditServiceInterface $service): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $service->pay($validated);

            return redirect()->route('leads.index');
        } catch (Exception $e) {
            return redirect()->route('process-payment.fail')->withErrors(['error' => $e->getMessage() . $e->getTraceAsString()]);
        }
    }
}
