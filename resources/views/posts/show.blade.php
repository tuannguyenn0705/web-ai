@extends('layouts.app')

@php
    $postUrl = route('posts.show', $post->slug);
    $postImage = $post->featuredImageUrl();
    $postImageAbsolute = $postImage ? url($postImage) : null;
    $postDescription = $post->excerpt ?: Str::limit(strip_tags($post->content), 160);
    $publishedAt = $post->published_at ?? $post->created_at;
    $modifiedAt = $post->updated_at ?? $publishedAt;
    $wasUpdated = $modifiedAt && $publishedAt && $modifiedAt->greaterThan($publishedAt->copy()->addDay());
    $authorName = $post->author->name ?? 'Daniel Carter';
    $authorUrl = route('pages.show', 'about-us');
@endphp

@section('title', $post->title)
@section('meta_description', $postDescription)
@section('canonical', $postUrl)
@section('og_type', 'article')
@if($postImageAbsolute)
    @section('og_image', $postImageAbsolute)
@endif

@push('meta')
    <meta property="article:published_time" content="{{ $publishedAt?->toAtomString() }}">
    <meta property="article:modified_time" content="{{ $modifiedAt?->toAtomString() }}">
    <meta property="article:author" content="{{ $authorName }}">
    @if($post->category)
        <meta property="article:section" content="{{ $post->category->name }}">
    @endif
    @foreach($post->tags as $metaTag)
        <meta property="article:tag" content="{{ $metaTag->name }}">
    @endforeach
@endpush

@if($postImage)
    @push('preload')
        <link rel="preload" as="image" href="{{ $postImage }}" fetchpriority="high">
    @endpush
@endif

@push('structured_data')
@php
    $articleSchema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => $post->type === 'news' ? 'NewsArticle' : 'Article',
        '@id' => $postUrl . '#article',
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $postUrl,
        ],
        'headline' => Str::limit($post->title, 110, ''),
        'description' => $postDescription,
        'image' => $postImageAbsolute ? [$postImageAbsolute] : null,
        'datePublished' => $publishedAt?->toAtomString(),
        'dateModified' => $modifiedAt?->toAtomString(),
        'author' => [
            '@type' => 'Person',
            'name' => $authorName,
            'url' => $authorUrl,
            'jobTitle' => 'Editor',
            'worksFor' => ['@id' => route('home') . '#organization'],
        ],
        'publisher' => [
            '@type' => 'Organization',
            '@id' => route('home') . '#organization',
            'name' => 'AI Hub Insider',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('favicon.png?v=3'),
            ],
        ],
        'articleSection' => $post->category?->name,
        'keywords' => $post->tags->pluck('name')->implode(', ') ?: null,
        'wordCount' => $post->wordCount(),
        'inLanguage' => 'en',
        'isAccessibleForFree' => true,
    ]);

    $breadcrumbItems = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'AI Hub Insider', 'item' => route('home')],
    ];

    if ($post->category) {
        $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $post->category->name, 'item' => route('categories.show', $post->category->slug)];
    }

    $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => count($breadcrumbItems) + 1, 'name' => $post->title, 'item' => $postUrl];

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbItems,
    ];
@endphp
<script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div class="reading-progress" data-reading-progress aria-hidden="true"></div>

{{-- ============================================================ --}}
{{-- ARTICLE HEADER                                                --}}
{{-- ============================================================ --}}
<header class="relative isolate overflow-hidden">
    <div class="grid-lines pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -top-48 left-1/2 -z-10 h-96 w-[56rem] -translate-x-1/2 rounded-full bg-signal/10 blur-[120px]" aria-hidden="true"></div>

    <div class="shell pb-10 pt-8 sm:pt-12">
        <div class="mx-auto max-w-4xl">
            <nav aria-label="Breadcrumb" data-reveal>
                <ol class="flex flex-wrap items-center gap-1.5 font-mono text-[11px] uppercase tracking-[0.12em] text-[#8b93a7]">
                    <li><a href="{{ route('home') }}" class="transition hover:text-signal">Home</a></li>
                    @if($post->category)
                        <li aria-hidden="true">/</li>
                        <li><a href="{{ route('categories.show', $post->category->slug) }}" class="transition hover:text-signal">{{ $post->category->name }}</a></li>
                    @endif
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-ink">{{ $post->typeLabel() }}</li>
                </ol>
            </nav>

            <div class="mt-8 flex flex-wrap items-center gap-2" data-reveal>
                @if($post->category)
                    <a href="{{ route('categories.show', $post->category->slug) }}" class="chip chip-signal">{{ $post->category->name }}</a>
                @endif
                <span class="chip">{{ $post->typeLabel() }}</span>
                <span class="chip font-mono text-[11px]">{{ $post->readingMinutes() }} min read</span>
            </div>

            <h1 data-split class="mt-5 text-[clamp(2rem,1.35rem+2.9vw,3.55rem)] font-semibold leading-[1.06] tracking-[-0.04em] text-ink">{{ $post->title }}</h1>

            @if($post->excerpt)
                <p class="mt-6 text-lg leading-relaxed text-[#3b4252] sm:text-xl" data-reveal style="--reveal-delay: 300ms">{{ $post->excerpt }}</p>
            @endif

            <div class="mt-8 flex flex-wrap items-center justify-between gap-5 border-t border-line pt-6" data-reveal style="--reveal-delay: 380ms">
                <div class="flex items-center gap-3">
                    <span class="grid size-11 place-items-center rounded-full bg-gradient-to-br from-signal to-cyan-signal font-display text-sm font-semibold text-white shadow-[0_8px_20px_-10px_rgba(91,91,247,0.9)]" aria-hidden="true">
                        {{ Str::of($authorName)->explode(' ')->map(fn ($part) => Str::substr($part, 0, 1))->take(2)->implode('') }}
                    </span>
                    <div class="text-sm">
                        <a href="{{ $authorUrl }}" rel="author" class="font-medium text-ink hover:text-signal">{{ $authorName }}</a>
                        <p class="font-mono text-[11px] text-[#8b93a7]">
                            <time datetime="{{ $publishedAt?->toAtomString() }}">{{ $publishedAt?->format('M j, Y') }}</time>
                            @if($wasUpdated)
                                · Updated <time datetime="{{ $modifiedAt->toAtomString() }}">{{ $modifiedAt->format('M j, Y') }}</time>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-1.5">
                    <span class="mr-1 font-mono text-[10px] uppercase tracking-[0.14em] text-[#8b93a7]">Share</span>
                    <a href="https://x.com/intent/post?url={{ urlencode($postUrl) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener noreferrer nofollow" class="grid size-9 place-items-center rounded-full border border-line bg-white text-ink transition hover:-translate-y-0.5 hover:border-[#c7cbff] hover:text-signal" aria-label="Share on X">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 2H22l-7.6 8.7L23.3 22h-7l-5.5-7.2L4.5 22H1.4l8.1-9.3L1 2h7.2l5 6.6L18.9 2Zm-1.2 18h1.7L7.4 3.9H5.6L17.7 20Z"/></svg>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($postUrl) }}" target="_blank" rel="noopener noreferrer nofollow" class="grid size-9 place-items-center rounded-full border border-line bg-white text-ink transition hover:-translate-y-0.5 hover:border-[#c7cbff] hover:text-signal" aria-label="Share on LinkedIn">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9.75h4V21H3V9.75Zm6.5 0h3.8v1.6h.06c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.77 2.65 4.77 6.1V21h-4v-4.95c0-1.18-.02-2.7-1.65-2.7-1.65 0-1.9 1.29-1.9 2.62V21h-4V9.75Z"/></svg>
                    </a>
                    <button type="button" data-copy="{{ $postUrl }}" data-copied-text="Copied" class="inline-flex h-9 items-center gap-1.5 rounded-full border border-line bg-white px-3 text-xs font-medium text-ink transition hover:-translate-y-0.5 hover:border-[#c7cbff] hover:text-signal [&.is-copied]:border-emerald-300 [&.is-copied]:text-emerald-700">
                        <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M10 14a5 5 0 0 0 7.07 0l2.83-2.83a5 5 0 0 0-7.07-7.07L11.5 5.43M14 10a5 5 0 0 0-7.07 0L4.1 12.83a5 5 0 0 0 7.07 7.07l1.33-1.33"/></svg>
                        <span data-copy-label>Copy link</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

@if($postImage)
    <figure class="shell" data-reveal>
        <div class="card-media mx-auto max-w-6xl overflow-hidden rounded-[1.75rem] border border-line shadow-[0_40px_80px_-50px_rgba(7,10,18,0.55)]">
            <img src="{{ $postImage }}" alt="{{ $post->title }}" width="1600" height="900" fetchpriority="high" decoding="async" class="aspect-[16/9] w-full object-cover">
        </div>
    </figure>
@endif

{{-- ============================================================ --}}
{{-- BODY: TOC · ARTICLE · SIDEBAR                                 --}}
{{-- ============================================================ --}}
<div class="shell mt-12 grid gap-12 lg:grid-cols-[minmax(0,1fr)_300px] xl:grid-cols-[200px_minmax(0,1fr)_300px]">

    {{-- Desktop table of contents --}}
    <aside class="hidden xl:block" aria-label="Table of contents">
        <div data-toc class="sticky top-28 hidden">
            <p class="eyebrow mb-4">On this page</p>
            <ol data-toc-list class="grid"></ol>
        </div>
    </aside>

    {{-- Article --}}
    <div class="min-w-0">
        <div class="mx-auto max-w-[44rem]">
            {{-- Mobile / tablet table of contents --}}
            <div class="xl:hidden">
            <details data-toc class="group/toc mb-8 hidden rounded-2xl border border-line bg-white">
                <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 text-sm font-medium text-ink">
                    <span class="eyebrow">On this page</span>
                    <span class="font-mono text-xs text-[#8b93a7] transition group-open/toc:rotate-45">+</span>
                </summary>
                <ol data-toc-list class="grid px-5 pb-5"></ol>
            </details>
            </div>

            <p class="mb-10 rounded-2xl border border-line bg-white px-4 py-3 text-xs leading-relaxed text-[#6b7385]">
                <strong class="font-medium text-ink">Transparency:</strong>
                We test and review AI software independently. Some links may be partner links that earn us a commission at no extra cost to you.
                <a href="{{ route('pages.show', 'affiliate-disclosure') }}" class="text-signal underline underline-offset-2">Affiliate Disclosure</a>.
            </p>

            <article data-article-body class="article-prose prose prose-lg max-w-none prose-headings:font-semibold prose-h2:mt-14 prose-h2:text-[1.65rem] prose-h3:text-xl prose-p:leading-[1.8] prose-img:my-10 prose-li:my-1.5">
                {!! $post->content !!}
            </article>

            @if($post->tags->count() > 0)
                <div class="mt-12 flex flex-wrap items-center gap-2 border-t border-line pt-8">
                    <span class="eyebrow mr-2">Related topics</span>
                    @foreach($post->tags as $tag)
                        <a href="{{ route('tags.show', $tag->slug) }}" rel="nofollow" class="chip">#{{ $tag->name }}</a>
                    @endforeach
                </div>
            @endif

            {{-- Author box (E-E-A-T) --}}
            <section class="card mt-10 flex flex-col gap-5 p-6 sm:flex-row sm:items-start sm:p-7" aria-label="About the author">
                <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-ink font-display text-lg font-semibold text-white" aria-hidden="true">
                    {{ Str::of($authorName)->explode(' ')->map(fn ($part) => Str::substr($part, 0, 1))->take(2)->implode('') }}
                </span>
                <div>
                    <p class="eyebrow">Written by</p>
                    <p class="mt-1.5 font-display text-lg font-semibold text-ink">
                        <a href="{{ $authorUrl }}" rel="author" class="hover:text-signal">{{ $authorName }}</a>
                    </p>
                    <p class="mt-2 text-sm leading-relaxed text-[#5a6275]">
                        Editor at AI Hub Insider, covering AI models, developer tools and the companies behind them. Stories are checked against primary sources; spotted an error? Email
                        <a href="mailto:aihubinsider@gmail.com" class="text-signal underline underline-offset-2">aihubinsider@gmail.com</a>.
                    </p>
                    <a href="{{ route('pages.show', 'about-us') }}" class="mt-3 inline-flex text-xs font-medium text-ink hover:text-signal">Our editorial standards →</a>
                </div>
            </section>

            {{-- In-article partner callout --}}
            @if(isset($sidebarDeals) && $sidebarDeals->count() > 0)
                @php $calloutDeal = $sidebarDeals->first(); @endphp
                <aside data-glow class="card card-lift mt-6 flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6" aria-label="Partner offer">
                    <div class="flex items-center gap-4">
                        <span class="grid size-14 shrink-0 place-items-center overflow-hidden rounded-2xl border border-line bg-paper">
                            @if($calloutDeal->image_url)
                                <img src="{{ $calloutDeal->image_url }}" alt="" width="56" height="56" loading="lazy" class="size-full object-cover">
                            @else
                                <span class="font-mono text-[10px] uppercase text-[#6b7385]">Deal</span>
                            @endif
                        </span>
                        <div>
                            <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-signal">{{ $calloutDeal->badge_text ?: 'Partner offer' }}</span>
                            <p class="mt-1 text-base font-semibold text-ink">{{ $calloutDeal->title }}</p>
                            @if($calloutDeal->description)
                                <p class="mt-0.5 line-clamp-1 text-xs text-[#6b7385]">{{ $calloutDeal->description }}</p>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('deals.go', $calloutDeal) }}" target="_blank" rel="noopener noreferrer nofollow sponsored" class="btn btn-primary shrink-0 px-5 py-3 text-xs">
                        {{ $calloutDeal->button_text ?: 'Get deal' }}
                        <svg class="btn-arrow size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M9 7h8v8"/></svg>
                    </a>
                </aside>
            @endif
        </div>
    </div>

    {{-- Sidebar --}}
    <aside class="grid content-start gap-5 lg:sticky lg:top-28 lg:self-start" aria-label="More from AI Hub Insider">
        @if(isset($trendingPosts) && $trendingPosts->count() > 0)
            <section class="card p-5">
                <p class="eyebrow">Trending now</p>
                <ol class="mt-4 grid gap-1">
                    @foreach($trendingPosts as $index => $trending)
                        <li>
                            <a href="{{ route('posts.show', $trending->slug) }}" class="group flex gap-3 rounded-xl p-2 transition hover:bg-paper">
                                <span class="font-mono text-xs text-signal">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="min-w-0">
                                    <span class="line-clamp-2 text-sm font-medium leading-snug text-ink transition-colors group-hover:text-signal">{{ $trending->title }}</span>
                                    <span class="mt-1 block font-mono text-[10px] uppercase tracking-[0.12em] text-[#8b93a7]">{{ $trending->category->name ?? $trending->typeLabel() }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        @if(isset($sidebarDeals) && $sidebarDeals->count() > 0)
            <section class="card p-5">
                <div class="flex items-center justify-between">
                    <p class="eyebrow">Featured deals</p>
                    <a href="{{ route('deals.index') }}" class="text-xs font-medium text-[#5a6275] hover:text-signal">All →</a>
                </div>
                <ul class="mt-4 grid gap-2">
                    @foreach($sidebarDeals as $deal)
                        <li>
                            <a href="{{ route('deals.go', $deal) }}" target="_blank" rel="noopener noreferrer nofollow sponsored" class="group flex items-center gap-3 rounded-xl border border-transparent p-2 transition hover:border-line hover:bg-paper">
                                <span class="grid size-10 shrink-0 place-items-center overflow-hidden rounded-xl border border-line bg-white">
                                    @if($deal->image_url)
                                        <img src="{{ $deal->image_url }}" alt="" width="40" height="40" loading="lazy" class="size-full object-cover">
                                    @else
                                        <span class="font-mono text-[9px] uppercase text-[#6b7385]">Deal</span>
                                    @endif
                                </span>
                                <span class="min-w-0">
                                    <span class="line-clamp-1 text-sm font-medium text-ink group-hover:text-signal">{{ $deal->title }}</span>
                                    <span class="font-mono text-[10px] uppercase tracking-[0.12em] text-signal">{{ $deal->badge_text ?: 'Deal' }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <section class="band-dark rounded-[1.25rem] p-5">
            <div class="grid-lines-dark absolute inset-0 -z-10" aria-hidden="true"></div>
            <p class="eyebrow eyebrow-dark">The weekly brief</p>
            <p class="mt-2 font-display text-lg font-semibold leading-snug text-white">Every AI signal that mattered, in five minutes.</p>
            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="mt-4 grid gap-2">
                @csrf
                <label for="sidebar-newsletter" class="sr-only">Email address</label>
                <input id="sidebar-newsletter" type="email" name="email" required placeholder="you@company.com" class="input-field input-dark py-2.5 text-xs">
                <button type="submit" class="btn btn-light w-full py-2.5 text-xs">Subscribe free</button>
            </form>
        </section>
    </aside>
</div>

{{-- ============================================================ --}}
{{-- RELATED                                                       --}}
{{-- ============================================================ --}}
@if($relatedPosts->count() > 0)
    <section class="shell mt-24 border-t border-line pt-16" aria-labelledby="related-title">
        <div class="mb-10 flex items-end justify-between gap-4" data-reveal>
            <div>
                <span class="eyebrow">Keep reading</span>
                <h2 id="related-title" class="section-title mt-3">Related Articles</h2>
            </div>
            <a href="{{ route('posts.index') }}" class="hidden text-sm font-medium text-[#5a6275] hover:text-signal sm:inline">View all articles →</a>
        </div>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3" data-reveal-group="80">
            @foreach($relatedPosts as $related)
                @include('posts._card', ['post' => $related])
            @endforeach
        </div>
    </section>
@endif
@endsection
