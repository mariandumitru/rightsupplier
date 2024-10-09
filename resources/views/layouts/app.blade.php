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

            gtag('config', 'G-SQKQGJ0PV7', {'page_path': window.location.pathname});

            @if(\Illuminate\Support\Facades\Auth::check())
                gtag('set', { 'user_status' : 'authenticated' });
            @else
                gtag('set', { 'user_status' : 'unauthenticated' });
            @endif
        </script>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="description" content="Right Suppliers for hotels, restaurants, coffee shops and stores owners">
        <meta name="robots" content="index, follow">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ url('/images/favicon-32x32.png') }}">

        <title>RightSupplier</title>

        @vite(['resources/css/app.css','resources/js/app.js'])
        @livewireStyles
    </head>
    <body>
        @include('layouts.navigation.index')
        <main>
            {{ $slot }}
        </main>
        @include('layouts.footer')
        @livewireScripts
    </body>
</html>
