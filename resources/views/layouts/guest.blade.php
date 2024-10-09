<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-SQKQGJ0PV7"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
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
        <meta name="google-site-verification" content="et7jNwFFATul7XdKscbz7EmFuGwsTcsnR2D8DstM7FU" />
        <meta name="robots" content="index, follow">

        <meta name="description" content="Right Suppliers for hotels, restaurants, coffee shops and stores owners">
        <title>RightSupplier</title>
        @vite(['resources/css/app.css','resources/js/app.js'])
        @livewireStyles
    </head>
    <!-- Google tag (gtag.js) -->
    <body>
        @include('layouts.navigation.index')
        <main>
            {{ $slot }}
        </main>
        @include('layouts.footer')
        @livewireScripts
    </body>
</html>
