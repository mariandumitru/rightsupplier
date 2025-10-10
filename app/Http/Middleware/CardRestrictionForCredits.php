<?php

namespace App\Http\Middleware;

use App\Models\PaymentRestriction;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CardRestrictionForCredits
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (PaymentRestriction::hasCardRestrictionForCredits()) {
            return back();
        }

        return $next($request);
    }
}
