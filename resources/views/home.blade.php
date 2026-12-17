@extends('layouts.app')

@section('full_title', 'AI Hub Insider — Latest AI News, Tool Reviews & Exclusive Deals')
@section('meta_description', 'Independent artificial intelligence news, hands-on AI tool reviews, practical tutorials, and verified software discounts.')
@section('canonical', route('home'))
@section('flush_top', true)

@push('structured_data')
@php
    $homeItemList = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => 'Latest AI news and reviews on AI Hub Insider',
        'itemListElement' => $latestPosts->values()->map(fn ($post, $index) => [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'url' => route('posts.show', $post->slug),
            'name' => $post->title,
        ])->all(),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($homeItemList, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')

{{-- ============================================================ --}}
{{-- 1. HERO — interactive neural field + live signal console     --}}
{{-- ============================================================ --}}
<section class="band-dark relative overflow-hidden pb-20 pt-32 sm:pt-36 lg:pb-28 lg:pt-40" aria-labelledby="hero-title">
    <canvas data-neural-field class="absolute inset-0 -z-10 size-full opacity-0 transition-opacity duration-[1500ms] [&.is-live]:opacity-100" aria-hidden="true"></canvas>
    <div class="grid-lines-dark absolute inset-0 -z-20" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-40 top-24 -z-10 size-[520px] rounded-full bg-signal/25 blur-[140px]" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-32 bottom-0 -z-10 size-[460px] rounded-full bg-cyan-signal/15 blur-[140px]" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-b from-transparent to-ink" aria-hidden="true"></div>

    <div class="shell grid items-center gap-14 lg:grid-cols-12 lg:gap-10">
        {{-- Copy --}}
        <div class="lg:col-span-7">
            <a href="{{ route('posts.index', ['type' => 'news']) }}" data-reveal
               class="group inline-flex items-center gap-2.5 rounded-full border border-white/10 bg-white/[0.04] py-1.5 pl-2 pr-3.5 text-xs text-[#c9cfdc] backdrop-blur transition hover:border-signal/60 hover:bg-signal/10">
                <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-2 py-0.5 font-mono text-[10px] uppercase tracking-[0.14em] text-white">
                    <span class="live-dot size-1.5"></span> Live
                </span>
                Independent AI news &amp; reviews
                <span class="transition-transform group-hover:translate-x-0.5">→</span>
            </a>

            <h1 id="hero-title" data-split class="mt-7 text-[clamp(2.6rem,1.6rem+4.4vw,5.1rem)] font-semibold leading-[1.02] tracking-[-0.045em] text-white">
                Signal over noise in
                <br class="hidden sm:block">
                <span class="text-signal-gradient inline-block whitespace-nowrap" data-rotate-words='["AI news","AI tools","AI models","AI research"]'>AI news</span>
            </h1>

            <p data-reveal style="--reveal-delay: 380ms" class="mt-6 max-w-xl text-base leading-relaxed text-[#9aa3b8] sm:text-lg">
                Hands-on tool reviews, sourced reporting and verified deals for people who build with AI. Every claim cited, every partnership disclosed.
            </p>

            <div data-reveal style="--reveal-delay: 480ms" class="mt-9 flex flex-wrap items-center gap-3">
                <a href="#latest" data-magnetic class="btn btn-light">
                    Read the latest
                    <svg class="btn-arrow size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
                <a href="{{ route('posts.index', ['type' => 'review']) }}" class="btn btn-ghost-dark">Explore reviews</a>
                <button type="button" data-dialog-open="search"
                        class="hidden h-[46px] items-center gap-3 rounded-full border border-white/10 bg-white/[0.03] pl-4 pr-2 text-sm text-[#7d8599] transition hover:border-white/25 hover:text-[#c9cfdc] md:inline-flex">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                    Search models, tools, news
                    <kbd class="rounded-md border border-white/15 bg-white/5 px-1.5 py-0.5 font-mono text-[10px] text-[#9aa3b8]">Ctrl K</kbd>
                </button>
            </div>

            <dl data-reveal-group="90" class="mt-14 grid max-w-xl grid-cols-2 gap-x-8 gap-y-6 border-t border-white/10 pt-8 sm:grid-cols-4">
                @foreach([
                    ['Stories published', $stats['articles']],
                    ['Tools reviewed', $stats['reviews']],
                    ['Live deals', $stats['deals']],
                    ['Topics tracked', $stats['topics']],
                ] as [$statLabel, $statValue])
                    <div data-reveal>
                        <dt class="font-mono text-[10px] uppercase tracking-[0.16em] text-[#7d8599]">{{ $statLabel }}</dt>
                        <dd class="mt-1.5 font-display text-3xl font-semibold tracking-tight text-white" data-count="{{ $statValue }}">{{ number_format($statValue) }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        {{-- Live signal console --}}
        <div class="lg:col-span-5" data-reveal style="--reveal-delay: 300ms">
            <div data-tilt="5" class="glass-dark relative overflow-hidden rounded-3xl">
                <div class="console-scan" aria-hidden="true"></div>

                <div class="flex items-center justify-between border-b border-white/[0.07] px-5 py-3.5">
                    <div class="flex items-center gap-1.5" aria-hidden="true">
                        <span class="size-2.5 rounded-full bg-white/15"></span>
                        <span class="size-2.5 rounded-full bg-white/15"></span>
                        <span class="size-2.5 rounded-full bg-white/15"></span>
                    </div>
                    <span class="font-mono text-[11px] text-[#7d8599]">signal-feed / latest</span>
                    <span class="flex items-center gap-1.5 font-mono text-[10px] uppercase tracking-[0.14em] text-emerald-400">
                        <span class="live-dot size-1.5"></span> Live
                    </span>
                </div>

                <ol class="divide-y divide-white/[0.06]">
                    @forelse($latestPosts->take(4) as $consolePost)
                        <li class="group relative px-5 py-4 transition hover:bg-white/[0.03]">
                            <div class="flex items-center justify-between gap-3 font-mono text-[10px] uppercase tracking-[0.14em]">
                                <span class="text-[#8b8bff]">{{ $consolePost->category->name ?? $consolePost->typeLabel() }}</span>
                                <time datetime="{{ $consolePost->published_at?->toIso8601String() }}" class="text-[#5f6779]">{{ $consolePost->published_at?->diffForHumans(short: true) }}</time>
                            </div>
                            <a href="{{ route('posts.show', $consolePost->slug) }}" class="mt-1.5 block text-[15px] font-medium leading-snug text-[#e7eaf3] transition-colors after:absolute after:inset-0 group-hover:text-white">
                                <span @if($loop->first) data-typewriter="900" @endif>{{ $consolePost->title }}</span>
                            </a>
                            @if($loop->first)
                                <div class="signal-bar mt-3" aria-hidden="true"><span></span></div>
                            @endif
                        </li>
                    @empty
                        <li class="px-5 py-10 text-center text-sm text-[#7d8599]">New stories are on the way.</li>
                    @endforelse
                </ol>

                <div class="flex items-center justify-between border-t border-white/[0.07] px-5 py-3 font-mono text-[10px] uppercase tracking-[0.14em] text-[#5f6779]">
                    <span>Sources cited in every story</span>
                    <a href="{{ route('posts.index') }}" class="text-[#9aa3b8] transition hover:text-white">All stories →</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- 2. TOPIC TICKER                                              --}}
{{-- ============================================================ --}}
@if($categories->count() > 0)
<section aria-label="Browse by topic" class="border-b border-line bg-white py-5">
    <div class="marquee">
        @foreach([false, true] as $isClone)
            <ul class="marquee-track" @if($isClone) aria-hidden="true" @endif>
                @foreach($categories as $category)
                    <li class="flex items-center gap-2.5 whitespace-nowrap">
                        <a href="{{ route('categories.show', $category->slug) }}" @if($isClone) tabindex="-1" @endif
                           class="font-display text-lg font-medium tracking-tight text-[#3b4252] transition hover:text-signal">
                            {{ $category->name }}
                        </a>
                        <sup class="font-mono text-[10px] text-[#8b93a7]">{{ $category->posts_count }}</sup>
                        <span class="ml-8 text-signal/40" aria-hidden="true">✦</span>
                    </li>
                @endforeach
            </ul>
        @endforeach
    </div>
</section>
@endif

{{-- ============================================================ --}}
{{-- 3. SPOTLIGHT REVIEWS                                          --}}
{{-- ============================================================ --}}
@include('spotlights.partials._home_row', ['spotlights' => $spotlights ?? []])

{{-- ============================================================ --}}
{{-- 4. EDITOR'S PICKS — bento grid                                --}}
{{-- ============================================================ --}}
@if($featuredPosts->count() > 0)
@php
    $mainFeatured = $featuredPosts->first();
    $sideFeatured = $featuredPosts->slice(1, 3);
    $mainImage = $mainFeatured->featuredImageUrl();
@endphp
<section class="shell pt-24" aria-labelledby="picks-title">
    <div class="mb-10 flex flex-wrap items-end justify-between gap-4" data-reveal>
        <div>
            <span class="eyebrow">Editor's picks</span>
            <h2 id="picks-title" class="section-title mt-3">Stories worth your full attention</h2>
        </div>
        <a href="{{ route('posts.index') }}" class="btn btn-ghost">
            All stories
            <svg class="btn-arrow size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
    </div>

    <div class="grid gap-5 lg:grid-cols-12">
        <article data-reveal data-glow class="card group relative overflow-hidden border-transparent bg-ink lg:col-span-7 lg:row-span-3">
            <div class="card-media relative aspect-[16/11] lg:absolute lg:inset-0 lg:aspect-auto">
                @if($mainImage)
                    <img src="{{ $mainImage }}" alt="{{ $mainFeatured->title }}" width="1200" height="800" loading="lazy" decoding="async" class="size-full object-cover">
                @else
                    <div class="grid-lines-dark size-full bg-ink"></div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/55 to-transparent"></div>
            </div>
            <div class="relative flex h-full flex-col justify-end p-6 sm:p-9 lg:min-h-[560px]">
                <div class="flex items-center gap-3 font-mono text-[10px] uppercase tracking-[0.16em] text-[#c9cfdc]">
                    <span class="rounded-full bg-white/15 px-2.5 py-1 backdrop-blur">{{ $mainFeatured->typeLabel() }}</span>
                    @if($mainFeatured->category)
                        <span>{{ $mainFeatured->category->name }}</span>
                    @endif
                </div>
                <h3 class="mt-4 max-w-2xl text-2xl font-semibold leading-tight text-white sm:text-[2rem]">
                    <a href="{{ route('posts.show', $mainFeatured->slug) }}" class="after:absolute after:inset-0">{{ $mainFeatured->title }}</a>
                </h3>
                <p class="mt-3 line-clamp-2 max-w-xl text-sm leading-relaxed text-[#c9cfdc] sm:text-base">
                    {{ $mainFeatured->excerpt ?: Str::limit(strip_tags($mainFeatured->content), 160) }}
                </p>
                <div class="mt-6 flex items-center gap-3 text-xs text-[#9aa3b8]">
                    <span class="font-medium text-white">{{ $mainFeatured->author->name ?? 'Daniel Carter' }}</span>
                    <span class="font-mono">{{ $mainFeatured->published_at?->format('M j, Y') }} · {{ $mainFeatured->readingMinutes() }} min read</span>
                </div>
            </div>
        </article>

        @foreach($sideFeatured as $sidePost)
            @php $sideImage = $sidePost->featuredImageUrl(); @endphp
            <article data-reveal data-glow style="--reveal-delay: {{ ($loop->index + 1) * 90 }}ms" class="card card-lift group flex gap-4 p-3.5 lg:col-span-5">
                <div class="card-media aspect-square w-28 shrink-0 rounded-xl sm:w-32">
                    @if($sideImage)
                        <img src="{{ $sideImage }}" alt="" width="256" height="256" loading="lazy" decoding="async" class="size-full object-cover">
                    @else
                        <div class="grid-lines-dark size-full bg-ink"></div>
                    @endif
                </div>
                <div class="flex min-w-0 flex-col justify-center py-1 pr-2">
                    <span class="eyebrow">{{ $sidePost->category->name ?? $sidePost->typeLabel() }}</span>
                    <h3 class="mt-2 line-clamp-2 text-[15px] font-semibold leading-snug text-ink transition-colors group-hover:text-signal sm:text-base">
                        <a href="{{ route('posts.show', $sidePost->slug) }}" class="after:absolute after:inset-0">{{ $sidePost->title }}</a>
                    </h3>
                    <span class="mt-2 font-mono text-[11px] text-[#8b93a7]">{{ $sidePost->published_at?->format('M j, Y') }} · {{ $sidePost->readingMinutes() }} min</span>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif

{{-- ============================================================ --}}
{{-- 5. HOW WE WORK — trust & methodology (E-E-A-T)                --}}
{{-- ============================================================ --}}
<section class="shell pt-24" aria-labelledby="method-title">
    <div class="card overflow-hidden">
        <div class="grid-lines pointer-events-none absolute inset-0" aria-hidden="true"></div>
        <div class="relative grid gap-10 p-7 sm:p-10 lg:grid-cols-12 lg:p-14">
            <div class="lg:col-span-4" data-reveal>
                <span class="eyebrow">How we work</span>
                <h2 id="method-title" class="section-title mt-3">Built on evidence, not hype.</h2>
                <a href="{{ route('pages.show', 'about-us') }}" class="mt-6 inline-flex items-center gap-1.5 text-sm font-medium text-signal hover:underline">
                    Read our methodology →
                </a>
            </div>
            <ol class="grid gap-4 sm:grid-cols-3 lg:col-span-8" data-reveal-group="110">
                @foreach([
                    ['01', 'Hands-on testing', 'We sign up, run real tasks and score each tool on a published rubric.'],
                    ['02', 'Sourced claims', 'Vendor numbers are labelled as vendor claims. Our own findings are marked as ours.'],
                    ['03', 'Disclosed links', 'Partner links are flagged. Commissions never change a score.'],
                ] as [$stepNumber, $stepTitle, $stepText])
                    <li data-reveal class="rounded-2xl border border-line bg-paper/70 p-5 backdrop-blur">
                        <span class="font-mono text-xs text-signal">{{ $stepNumber }}</span>
                        <h3 class="mt-3 text-base font-semibold text-ink">{{ $stepTitle }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#5a6275]">{{ $stepText }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- 6. LATEST STORIES                                             --}}
{{-- ============================================================ --}}
<section id="latest" class="shell scroll-mt-24 pt-24" aria-labelledby="latest-title">
    <div class="mb-10 flex flex-wrap items-end justify-between gap-6" data-reveal>
        <div>
            <span class="eyebrow">Latest</span>
            <h2 id="latest-title" class="section-title mt-3">Fresh from the desk</h2>
        </div>
        @if($categories->count() > 0)
            <nav aria-label="Topics" class="flex flex-wrap gap-2">
                <a href="{{ route('posts.index') }}" class="chip chip-active">All</a>
                @foreach($categories->take(6) as $category)
                    <a href="{{ route('categories.show', $category->slug) }}" class="chip">{{ $category->name }}</a>
                @endforeach
            </nav>
        @endif
    </div>

    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3" data-reveal-group="80">
        @forelse($latestPosts as $post)
            @include('posts._card', ['post' => $post])
        @empty
            <p class="col-span-full rounded-2xl border border-line bg-white py-16 text-center text-[#5a6275]">No articles published yet.</p>
        @endforelse
    </div>

    <div class="mt-12 flex justify-center" data-reveal>
        <a href="{{ route('posts.index') }}" class="btn btn-ghost">
            Browse the full archive
            <svg class="btn-arrow size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
    </div>
</section>

{{-- ============================================================ --}}
{{-- 7. DEALS                                                      --}}
{{-- ============================================================ --}}
@if($featuredDeals->count() > 0)
<section class="shell pt-24" aria-labelledby="deals-title">
    <div class="mb-10 flex flex-wrap items-end justify-between gap-4" data-reveal>
        <div>
            <span class="eyebrow">Partner offers</span>
            <h2 id="deals-title" class="section-title mt-3">AI tool deals, checked by hand</h2>
            <p class="section-lede">Discounts and promo codes on tools we cover. <a href="{{ route('pages.show', 'affiliate-disclosure') }}" class="underline decoration-line underline-offset-4 hover:text-ink">How we earn</a>.</p>
        </div>
        <a href="{{ route('deals.index') }}" class="btn btn-ghost">
            All deals
            <svg class="btn-arrow size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
    </div>

    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3" data-reveal-group="80">
        @foreach($featuredDeals as $deal)
            @include('deals._card', ['deal' => $deal])
        @endforeach
    </div>
</section>
@endif

{{-- ============================================================ --}}
{{-- 8. NEWSLETTER                                                 --}}
{{-- ============================================================ --}}
<section class="shell pt-24" aria-labelledby="newsletter-title">
    <div class="band-dark rounded-[2rem] px-6 py-14 sm:px-12 sm:py-16" data-reveal>
        <canvas data-neural-field class="absolute inset-0 -z-10 size-full opacity-0 transition-opacity duration-1000 [&.is-live]:opacity-60" aria-hidden="true"></canvas>
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <div>
                <span class="eyebrow eyebrow-dark">The weekly brief</span>
                <h2 id="newsletter-title" class="mt-3 text-3xl font-semibold leading-tight tracking-tight text-white sm:text-4xl">Five minutes. Every signal that mattered in AI this week.</h2>
            </div>
            <div>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col gap-2.5 sm:flex-row">
                    @csrf
                    <label for="newsletter-email" class="sr-only">Email address</label>
                    <input type="email" id="newsletter-email" name="email" required placeholder="you@company.com" class="input-field input-dark sm:flex-1">
                    <button type="submit" class="btn btn-light" data-magnetic>Subscribe free</button>
                </form>
                <p class="mt-3 text-xs text-[#7d8599]">No spam. Unsubscribe anytime. Read our <a href="{{ route('pages.show', 'privacy-policy') }}" class="underline hover:text-white">Privacy Policy</a>.</p>
            </div>
        </div>
    </div>
</section>
@endsection
