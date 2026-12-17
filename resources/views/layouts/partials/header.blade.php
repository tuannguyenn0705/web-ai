{{-- Floating glass navbar: logo · sliding-indicator nav · command search · subscribe --}}
@php
    $navItems = [
        ['label' => 'News', 'route' => route('posts.index', ['type' => 'news']), 'active' => request()->routeIs('posts.index') && request('type') === 'news'],
        ['label' => 'Reviews', 'route' => route('posts.index', ['type' => 'review']), 'active' => (request()->routeIs('posts.index') && request('type') === 'review') || request()->routeIs('spotlights.*')],
        ['label' => 'Tutorials', 'route' => route('posts.index', ['type' => 'tutorial']), 'active' => request()->routeIs('posts.index') && request('type') === 'tutorial'],
        ['label' => 'Deals', 'route' => route('deals.index'), 'active' => request()->routeIs('deals.*')],
        ['label' => 'About', 'route' => route('pages.show', 'about-us'), 'active' => request()->routeIs('pages.show') && request()->route('slug') === 'about-us'],
    ];
@endphp

<header data-site-header data-scrolled="false" data-hidden="false"
        class="group/header fixed inset-x-0 top-0 z-50 px-3 pt-3 transition-transform duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] data-[hidden=true]:-translate-y-[120%] sm:px-5 sm:pt-4">
    <div class="glass-light mx-auto flex h-14 max-w-7xl items-center justify-between gap-3 rounded-2xl pl-3 pr-2 shadow-[0_8px_30px_-18px_rgba(7,10,18,0.35)] transition-shadow duration-500 group-data-[scrolled=true]/header:shadow-[0_18px_50px_-24px_rgba(7,10,18,0.45)]">

        {{-- Brand --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 rounded-xl pr-2" aria-label="AI Hub Insider home">
            @include('layouts.partials.logo-mark', ['tone' => 'ink', 'class' => 'size-8'])
            <span class="font-display text-[15px] font-semibold tracking-[-0.02em] text-ink">AI Hub Insider</span>
        </a>

        {{-- Primary navigation --}}
        <nav data-nav aria-label="Primary" class="relative hidden items-center lg:flex">
            <span data-nav-indicator aria-hidden="true"
                  class="pointer-events-none absolute left-0 top-0 h-full rounded-full bg-ink/[0.06] opacity-0"></span>
            @foreach($navItems as $item)
                <a href="{{ $item['route'] }}"
                   data-nav-item
                   data-active="{{ $item['active'] ? 'true' : 'false' }}"
                   @if($item['active']) aria-current="page" @endif
                   class="relative z-10 rounded-full px-4 py-2 text-[13px] font-medium transition-colors duration-200 {{ $item['active'] ? 'text-ink' : 'text-[#5a6275] hover:text-ink' }}">
                    {{ $item['label'] }}
                    @if($item['active'])
                        <span class="absolute inset-x-4 -bottom-0.5 h-px bg-gradient-to-r from-signal to-cyan-signal"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Actions --}}
        <div class="flex items-center gap-1.5">
            <button type="button" data-dialog-open="search"
                    class="group/search flex h-9 items-center gap-2 rounded-full border border-line bg-white/70 pl-3 pr-2 text-[13px] text-[#6b7385] transition hover:border-[#c7cbff] hover:text-ink"
                    aria-label="Search articles (Ctrl+K)">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                <span class="hidden sm:inline">Search</span>
                <kbd class="key hidden sm:inline-flex">Ctrl K</kbd>
            </button>

            <button type="button" data-dialog-open="newsletter" data-magnetic
                    class="btn btn-primary hidden h-9 px-4 py-0 text-[13px] sm:inline-flex">
                Subscribe
            </button>

            <button type="button" data-mobile-toggle aria-expanded="false" aria-controls="mobile-sheet"
                    class="grid size-9 place-items-center rounded-full text-ink transition hover:bg-ink/5 lg:hidden"
                    aria-label="Toggle menu">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M4 8h16M4 16h10"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile sheet --}}
    <div id="mobile-sheet" data-mobile-sheet data-open="false"
         class="glass-light mx-auto mt-2 max-w-7xl origin-top rounded-2xl p-2 shadow-[0_30px_60px_-30px_rgba(7,10,18,0.45)] transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] data-[open=false]:pointer-events-none data-[open=false]:-translate-y-2 data-[open=false]:scale-[0.98] data-[open=false]:opacity-0 lg:hidden">
        <nav aria-label="Mobile" class="grid gap-1">
            @foreach($navItems as $item)
                <a href="{{ $item['route'] }}"
                   class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-medium {{ $item['active'] ? 'bg-ink text-white' : 'text-ink hover:bg-ink/5' }}">
                    {{ $item['label'] }}
                    <span class="font-mono text-[10px] opacity-50">→</span>
                </a>
            @endforeach
            <button type="button" data-dialog-open="newsletter" class="btn btn-primary mt-1 w-full">Subscribe to the weekly brief</button>
        </nav>
    </div>
</header>
