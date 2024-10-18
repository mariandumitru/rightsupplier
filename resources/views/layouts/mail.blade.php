<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-SQKQGJ0PV7"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }

            gtag('js', new Date());

            gtag('config', 'G-SQKQGJ0PV7', { 'page_path' : window.location.pathname });

            @if(\Illuminate\Support\Facades\Auth::check())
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
        <meta name="google-site-verification" content="et7jNwFFATul7XdKscbz7EmFuGwsTcsnR2D8DstM7FU" />
        <meta name="robots" content="index, follow">

        <meta name="description" content='Right Suppliers for hotels, restaurants, coffee shops and stores owners'>
        <meta name="keywords" content='default, supplier, horeca, hotels, restaurants, cafes'>
        <title>RightSupplier Invitation</title>

        <link rel="icon" type="image/png" sizes="48x48" href="{{ url('/images/rs.png') }}">
        @vite(['resources/css/app.css','resources/js/app.js'])
        @livewireStyles
    </head>
    <body>
        <noscript>
            <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PNPFLHJZ" height="0" width="0"
                    style="display:none;visibility:hidden">
            </iframe>
        </noscript>
        <nav class="flex flex-wrap items-center justify-center mx-auto bg-white border-gray-200 dark:bg-gray-900 m-4">
            <div class="flex items-center space-x-64">
                <a href="{{ route('pages.home') }}" class="flex items-center">
                    <img src="https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png"
                         class="w-20 h-20 md:w-48 md:h-48 m-0"
                         alt="RightSupplier Logo"
                    />
                </a>
                <ul class="flex font-medium p-2 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 flex-row space-x-4 md:space-x-8 md:mt-0 md:border-0 md:bg-white dark:bg-gray-800 md:dark:bg-gray-900 dark:border-gray-700">
                    <li>
                        <a href="{{ route('register') }}"
                           class="block py-2 pl-1 pr-1 md:pr-4 text-blue-500 rounded hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent dark:border-gray-700">
                            {{ __('messages.register') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pricing') }}"
                           class="block py-2 pl-3 pr-1 md:pr-4 text-blue-500 rounded hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent dark:border-gray-700">
                            {{ __('messages.lead_cost') }}?
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('how_it_works') }}"
                           class="block py-2 pl-3 pr-1 md:pr-4 text-blue-500 rounded hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent dark:border-gray-700">
                            {{ __('messages.how_it_works') }}?
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <main>
            {{ $slot }}
        </main>
        @livewireScripts
    </body>
</html>
