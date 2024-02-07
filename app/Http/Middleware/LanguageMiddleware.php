<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LanguageMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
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
