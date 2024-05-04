<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LanguageMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {

            /** @var User $user */
            $user = Auth::user();
            session(['language' => $user->getLanguage()]);
        }
        if (session()->has('language')) {
            $language = session('language');
        } else {
            $language = $request->getPreferredLanguage($this->supportedLocales());
        }

        app()->setLocale($language);

        return $next($request);
    }

    protected function supportedLocales(): array
    {
        return ['en', 'ro'];
    }
}
