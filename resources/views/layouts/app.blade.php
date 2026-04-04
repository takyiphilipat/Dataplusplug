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
                https://cdn.jsdelivr.net
                https://cdnjs.cloudflare.com;
            style-src 'self' 'unsafe-inline'
                https://fonts.googleapis.com
                https://cdn.jsdelivr.net
                https://cdnjs.cloudflare.com;
            font-src 'self'
                https://fonts.gstatic.com
                https://cdnjs.cloudflare.com
                data:;
            img-src 'self' data: https:;
            connect-src 'self'
                https://www.google-analytics.com
                https://vjaydataplus.store;
            frame-src 'none';
            object-src 'none';
        ">

        <title>@yield('title', 'VjayDataPlus - Affordable Data Bundles in Ghana')</title>

        <meta name="description" content="VjayDataPlus - Buy affordable data bundles in Ghana. Fast, reliable and secure data top-up for MTN, Vodafone, AirtelTigo and more.">
        <meta name="keywords" content="data bundles Ghana, buy data Ghana, MTN data, Vodafone data, AirtelTigo data, cheap data Ghana, VjayDataPlus">
        <meta name="author" content="VjayDataPlus">
        <meta name="robots" content="index, follow">

        <meta property="og:title" content="VjayDataPlus - Affordable Data Bundles in Ghana">
        <meta property="og:description" content="Buy affordable data bundles in Ghana. Fast, reliable and secure.">
        <meta property="og:url" content="https://vjaydataplus.store">
        <meta property="og:type" content="website">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link rel="stylesheet" href="{{ asset('assets/fonts/icomoon/style.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/fonts/flaticon/font/flaticon.css') }}" />

        <!-- Other CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/tiny-slider.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />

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
    <body>
        <div id="overlayer"></div>
        <div class="loader">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

        @include('ui.mainnav')
        @include('ui.mobnav')
        @include('ui.widget')
        @include('ui.agent-modal')

        <main>
            {{ $slot }}
        </main>

        @include('ui.footer')

        <!-- Scripts -->
        <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/js/tiny-slider.js') }}"></script>
        <script src="{{ asset('assets/js/aos.js') }}"></script>
        <script src="{{ asset('assets/js/navbar.js') }}"></script>
        <script src="{{ asset('assets/js/counter.js') }}"></script>
        <script src="{{ asset('assets/js/custom.js') }}" defer></script>
    </body>
</html>
