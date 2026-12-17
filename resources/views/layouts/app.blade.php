<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-282N4KZ1Z7"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-282N4KZ1Z7');
    </script>

    <!-- AvantLink Affiliate Website Verification -->
    <script type="text/javascript" src="http://classic.avantlink.com/affiliate_app_confirm.php?mode=js&authResponse=c077a66288a591f342ae9a7adadf075bf958dcd8"></script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $appName = config('app.name', 'AI Hub Insider');
        $rawFullTitle = html_entity_decode(trim($__env->yieldContent('full_title')), ENT_QUOTES, 'UTF-8');
        $rawTitle = html_entity_decode(trim($__env->yieldContent('title', $appName)), ENT_QUOTES, 'UTF-8');
        $cleanTitle = preg_replace('/\s*[-—|]\s*' . preg_quote($appName, '/') . '$/u', '', $rawTitle) ?: $rawTitle;

        $resolvedTitle = $rawFullTitle !== ''
            ? $rawFullTitle
            : (str_contains($cleanTitle, $appName) || mb_strlen($cleanTitle) > 65
                ? $cleanTitle
                : ($cleanTitle . ' - ' . $appName));
        $rawDescription = html_entity_decode(trim($__env->yieldContent('meta_description')), ENT_QUOTES, 'UTF-8');
        $resolvedDescription = $rawDescription !== ''
            ? $rawDescription
            : 'AI Hub Insider — Independent AI news, hands-on software reviews, tutorials, and verified AI tool deals.';
        $resolvedCanonical = html_entity_decode(trim($__env->yieldContent('canonical')), ENT_QUOTES, 'UTF-8') ?: url()->current();
        $resolvedOgType = trim($__env->yieldContent('og_type')) ?: 'website';
        $resolvedOgImage = html_entity_decode(trim($__env->yieldContent('og_image')), ENT_QUOTES, 'UTF-8') ?: asset('favicon.png?v=2');
        $resolvedRobots = trim($__env->yieldContent('meta_robots')) ?: 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    @endphp
    <title>{{ $resolvedTitle }}</title>
    <meta name="description" content="{{ $resolvedDescription }}">
    <meta name="robots" content="{{ $resolvedRobots }}">
    <link rel="canonical" href="{{ $resolvedCanonical }}">

    <!-- Open Graph & Social SEO -->
    <meta property="og:site_name" content="AI Hub Insider">
    <meta property="og:type" content="{{ $resolvedOgType }}">
    <meta property="og:title" content="{{ $resolvedTitle }}">
    <meta property="og:description" content="{{ $resolvedDescription }}">
    <meta property="og:url" content="{{ $resolvedCanonical }}">
    <meta property="og:image" content="{{ $resolvedOgImage }}">

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $resolvedTitle }}">
    <meta name="twitter:description" content="{{ $resolvedDescription }}">
    <meta name="twitter:image" content="{{ $resolvedOgImage }}">

    @stack('structured_data')

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon & App Icons -->
    <link rel="icon" type="image/png" sizes="128x128" href="{{ asset('favicon.png?v=2') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico?v=2') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png?v=2') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">


    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">

    {{-- Header / Navigation --}}
    @include('layouts.partials.header')

    {{-- Main Content --}}
    <main class="min-h-screen {{ !request()->routeIs('home') ? 'pt-24 sm:pt-28' : '' }}">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 {{ request()->routeIs('home') ? 'pt-24' : '' }} mb-6">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative" role="alert">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 {{ request()->routeIs('home') ? 'pt-24' : '' }} mb-6">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative" role="alert">
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layouts.partials.footer')

    @stack('scripts')
</body>
</html>
