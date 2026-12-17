{{--
    Shared page header with visible breadcrumbs + matching BreadcrumbList JSON-LD.
    @param string $title
    @param string|null $eyebrow
    @param string|null $lede
    @param array<int, array{0: string, 1: string|null}> $breadcrumbs  [label, url|null]
--}}
@php
    $breadcrumbs = $breadcrumbs ?? [];
    $crumbTrail = array_merge([['Home', route('home')]], $breadcrumbs);
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => collect($crumbTrail)->values()->map(fn ($crumb, $index) => array_filter([
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $crumb[0],
            'item' => $crumb[1] ?? url()->current(),
        ]))->all(),
    ];
@endphp

@push('structured_data')
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

<section class="relative isolate overflow-hidden">
    <div class="grid-lines pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -top-40 left-1/2 -z-10 h-80 w-[48rem] -translate-x-1/2 rounded-full bg-signal/10 blur-[110px]" aria-hidden="true"></div>

    <div class="shell pb-12 pt-8 sm:pb-14 sm:pt-12">
        <nav aria-label="Breadcrumb" data-reveal>
            <ol class="flex flex-wrap items-center gap-1.5 font-mono text-[11px] uppercase tracking-[0.12em] text-[#8b93a7]">
                @foreach($crumbTrail as [$crumbLabel, $crumbUrl])
                    <li class="flex items-center gap-1.5">
                        @if(! $loop->last && $crumbUrl)
                            <a href="{{ $crumbUrl }}" class="transition hover:text-signal">{{ $crumbLabel }}</a>
                            <span aria-hidden="true">/</span>
                        @else
                            <span aria-current="page" class="max-w-[16rem] truncate text-ink">{{ $crumbLabel }}</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </nav>

        @if(!empty($eyebrow))
            <span class="eyebrow mt-8" data-reveal>{{ $eyebrow }}</span>
        @endif

        <h1 data-split class="{{ empty($eyebrow) ? 'mt-8' : 'mt-3' }} max-w-4xl text-[clamp(2.1rem,1.5rem+2.6vw,3.6rem)] font-semibold leading-[1.05] tracking-[-0.04em] text-ink">{{ $title }}</h1>

        @if(!empty($lede))
            <p class="section-lede mt-4 max-w-2xl text-base sm:text-lg" data-reveal style="--reveal-delay: 250ms">{{ $lede }}</p>
        @endif

    </div>
</section>
