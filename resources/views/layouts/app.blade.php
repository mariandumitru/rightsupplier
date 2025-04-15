@php
    use Illuminate\Support\Facades\Auth;

    $user = Auth::user();
@endphp
    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-SQKQGJ0PV7"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }

            gtag('js', new Date());

            gtag('config', 'G-SQKQGJ0PV7', { 'page_path' : window.location.pathname });

            @if(Auth::check())
            gtag('set', { 'user_status' : 'authenticated' });
            @else
            gtag('set', { 'user_status' : 'unauthenticated' });
            @endif
        </script>
        <!-- Google Tag Manager -->
        <script>(function (w, d, s, l, i) {
                w[ l ] = w[ l ] || [];
                w[ l ].push({
                                'gtm.start' :
                                    new Date().getTime(),
                                event       : 'gtm.js'
                            });
                var f                          = d.getElementsByTagName(s)[ 0 ],
                    j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async                        = true;
                j.src                          =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', 'GTM-PNPFLHJZ');</script>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="description" content="Right Suppliers for hotels, restaurants, coffee shops and stores owners">
        <meta name="robots" content="index, follow">
        <link rel="icon" type="image/png" sizes="48x48" href="{{ url('/images/rs.png') }}">

        <title>RightSupplier</title>

        @vite(['resources/css/app.css','resources/js/app.js'])
        @livewireStyles
    </head>
    <body>
        <noscript>
            <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PNPFLHJZ" height="0" width="0"
                    style="display:none;visibility:hidden">
            </iframe>
        </noscript>
{{--        @include('layouts.navigation.index')--}}
        @include('layouts.navigation.index_top')
        <main>
            @if(session()->has('impersonator_id'))
                <div class="bg-red-300 text-yellow-800 px-4 py-2 text-center">
                    <strong class="text-white">Impersonating: {{ $user->getFullName() }}</strong> |
                    <form action="{{ route('impersonate.stop') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="underline">Return to Admin</button>
                    </form>
                </div>
            @endif
            {{ $slot }}
        </main>
        @include('layouts.footer')
        @livewireScripts
    </body>
</html>
