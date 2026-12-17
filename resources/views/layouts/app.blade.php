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
        $resolvedOgImage = html_entity_decode(trim($__env->yieldContent('og_image')), ENT_QUOTES, 'UTF-8') ?: asset('favicon.png?v=3');
        $resolvedRobots = trim($__env->yieldContent('meta_robots')) ?: 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    @endphp
    <title>{{ $resolvedTitle }}</title>
    <meta name="description" content="{{ $resolvedDescription }}">
    <meta name="robots" content="{{ $resolvedRobots }}">
    <link rel="canonical" href="{{ $resolvedCanonical }}">
    <meta name="theme-color" content="#070a12">
    <meta name="color-scheme" content="light">

    <!-- Open Graph & Social SEO -->
    <meta property="og:site_name" content="AI Hub Insider">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="{{ $resolvedOgType }}">
    <meta property="og:title" content="{{ $resolvedTitle }}">
    <meta property="og:description" content="{{ $resolvedDescription }}">
    <meta property="og:url" content="{{ $resolvedCanonical }}">
    <meta property="og:image" content="{{ $resolvedOgImage }}">
    @stack('meta')

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $resolvedTitle }}">
    <meta name="twitter:description" content="{{ $resolvedDescription }}">
    <meta name="twitter:image" content="{{ $resolvedOgImage }}">

    <!-- Feeds & AI-crawler discovery -->
    <link rel="alternate" type="application/rss+xml" title="AI Hub Insider — Latest AI News &amp; Reviews" href="{{ route('feed') }}">
    <link rel="alternate" type="text/plain" title="LLM-readable site summary" href="{{ route('llms') }}">

    @php
        $organizationSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => route('home').'#organization',
                    'name' => 'AI Hub Insider',
                    'legalName' => 'AI Hub Insider LLC',
                    'url' => route('home'),
                    'email' => 'aihubinsider@gmail.com',
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => asset('favicon.png?v=3'),
                    ],
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => '1200 17th St NW, Suite 500',
                        'addressLocality' => 'Washington',
                        'addressRegion' => 'DC',
                        'postalCode' => '20036',
                        'addressCountry' => 'US',
                    ],
                    'publishingPrinciples' => route('pages.show', 'about-us'),
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => route('home').'#website',
                    'url' => route('home'),
                    'name' => 'AI Hub Insider',
                    'inLanguage' => 'en',
                    'description' => 'Independent artificial intelligence news, hands-on AI tool reviews, practical tutorials, and verified software discounts.',
                    'publisher' => ['@id' => route('home').'#organization'],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => route('posts.index').'?search={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('structured_data')

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon & App Icons -->
    <link rel="icon" href="{{ asset('favicon.ico?v=3') }}" sizes="48x48">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg?v=3') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon.png?v=3') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png?v=3') }}">

    <!-- Progressive-enhancement flag: motion styles only apply once JS is confirmed -->
    <script>document.documentElement.classList.add('js');</script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    @stack('preload')

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="font-sans antialiased bg-paper text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-sm focus:text-white">Skip to content</a>

    @yield('before_header')

    {{-- Header / Navigation --}}
    @include('layouts.partials.header')

    {{-- Main Content --}}
    <main id="main-content" class="min-h-screen @hasSection('flush_top') @else pt-24 sm:pt-28 @endif">
        {{-- Flash Messages --}}
        @foreach(['success' => 'border-emerald-200 bg-emerald-50 text-emerald-800', 'error' => 'border-rose-200 bg-rose-50 text-rose-800'] as $flashKey => $flashStyle)
            @if(session($flashKey))
                <div class="shell @hasSection('flush_top') pt-24 @endif mb-6">
                    <div class="rounded-2xl border px-4 py-3 text-sm {{ $flashStyle }}" role="alert">
                        {{ session($flashKey) }}
                    </div>
                </div>
            @endif
        @endforeach

        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layouts.partials.footer')

    {{-- Global dialogs: command-palette search & newsletter --}}
    @include('layouts.partials.dialogs')

    @stack('scripts')
</body>
</html>
