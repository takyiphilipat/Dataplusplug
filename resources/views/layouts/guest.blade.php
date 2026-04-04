<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- CSP -->
        <meta http-equiv="Content-Security-Policy" content="
            default-src 'self';
            script-src 'self' 'unsafe-inline' 'unsafe-eval'
                https://www.googletagmanager.com
                https://www.google-analytics.com
                https://cdn.jsdelivr.net;
            style-src 'self' 'unsafe-inline'
                https://fonts.bunny.net
                https://cdn.jsdelivr.net;
            font-src 'self'
                https://fonts.bunny.net
                data:;
            img-src 'self' data: https:;
            connect-src 'self'
                https://www.google-analytics.com
                https://vjaydataplus.store;
            frame-src 'none';
            object-src 'none';
        ">

        <title>@yield('title', 'VjayDataPlus - Affordable Data Bundles in Ghana')</title>

        <!-- SEO -->
        <meta name="description" content="VjayDataPlus - Login or register to buy affordable data bundles in Ghana.">
        <meta name="robots" content="noindex, nofollow">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Google Analytics -->
        @if(config('app.env') === 'production')
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-S0WQN1R62R"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', 'G-S0WQN1R62R');
        </script>
        @endif
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
