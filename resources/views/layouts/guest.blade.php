@props([
    'metaTitle' => 'RightSupplier - Best Suppliers for HoReCa and Hospitality Businesses',
    'metaDescription' => 'Right Suppliers for hotels, restaurants, coffee shops and stores owners',
    'metaKeywords' => 'default, supplier, horeca, hotels, restaurants, cafes',
    'ogUrl' => 'https://rightsupplier.eu',
    'ogImage' => 'https://rightsupplier.fra1.cdn.digitaloceanspaces.com/logo_1.png'
])

    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <title>{!! $metaTitle !!}</title>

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

        @if(env('APP_ENV') === 'production')
            <meta name="robots" content="index, follow">
            <meta name="robots" content="max-image-preview:large">
        @else
            <meta name="robots" content="noindex, nofollow">
        @endif

        <meta name="description" content="{!! $metaDescription !!}">
        <meta name="keywords" content="{!! $metaKeywords !!}">

        <meta property="og:locale" content="ro_RO" />
        <meta property="og:locale:alternate" content="en_GB" />
        <meta property="og:locale:alternate" content="en_US" />
        <meta property="og:site_name" content="RightSupplier" />
        <meta property="og:video" content="https://rightsupplier.eu/videos/tutorial.mp4" />
        <meta property="og:title" content="{!! $metaTitle !!}">
        <meta property="og:description" content="{!! $metaDescription !!}">
        <meta property="og:type" content="website">
        <meta property="og:image" content="{!! $ogImage !!}">
        <meta property="og:image:width" content="2048">
        <meta property="og:image:height" content="1500">
        <meta property="og:url" content="{!! $ogUrl !!}">

        <link rel="canonical" href="https://rightsupplier.eu{{ request()->getPathInfo() }}">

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
        @include('layouts.navigation.index_top')
{{--        @include('layouts.navigation.index')--}}
        <main>
            {{ $slot }}
        </main>
        @include('layouts.footer')
        @livewireScripts
    </body>
</html>
