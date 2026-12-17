{{-- Featured AI Platform Spotlights — four review cards with cursor glow and partner CTA --}}
@if(!empty($spotlights) && count($spotlights) > 0)
<section class="shell pt-24" aria-labelledby="spotlights-title">
    <div class="mb-10 flex flex-wrap items-end justify-between gap-4" data-reveal>
        <div>
            <span class="eyebrow">Featured AI Platform Spotlights</span>
            <h2 id="spotlights-title" class="section-title mt-3">Tools we tested, scored and would actually use</h2>
            <p class="section-lede">Scorecards, pricing and the fine print, with vendor claims clearly marked.</p>
        </div>
    </div>

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4" data-reveal-group="90">
        @foreach($spotlights as $item)
            @php
                $accentHex = match($item['accent'] ?? 'blue') {
                    'blue' => '#4f6bff',
                    'violet' => '#8b5cf6',
                    'lime' => '#65a30d',
                    default => '#0d9488',
                };
            @endphp

            <article data-reveal data-glow style="--accent: {{ $accentHex }}" class="card card-lift group flex flex-col overflow-hidden">
                <div class="relative overflow-hidden border-b border-line p-5">
                    <div class="pointer-events-none absolute -right-10 -top-16 size-40 rounded-full opacity-[0.14] blur-2xl transition-opacity duration-500 group-hover:opacity-30" style="background: var(--accent)" aria-hidden="true"></div>

                    <div class="relative flex items-center justify-between">
                        <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-[#6b7385]">{{ $item['category'] ?? 'AI Platform' }}</span>
                        <span class="inline-flex items-center gap-1 font-mono text-xs font-medium text-ink">
                            <span style="color: var(--accent)" aria-hidden="true">★</span>{{ $item['rating_num'] ?? $item['rating'] }}
                        </span>
                    </div>

                    <div class="relative mt-5 flex items-center gap-3.5">
                        @if(!empty($item['logo']))
                            <span class="grid size-12 shrink-0 place-items-center overflow-hidden rounded-2xl border border-line bg-white p-1.5 shadow-[0_8px_20px_-12px_rgba(7,10,18,0.35)] transition-transform duration-500 group-hover:-rotate-6 group-hover:scale-105">
                                <img src="{{ asset($item['logo']) }}" alt="{{ $item['name'] }} Logo" width="40" height="40" loading="lazy" class="size-full rounded-lg object-contain">
                            </span>
                        @endif
                        <div class="min-w-0">
                            <h3 class="text-xl font-semibold leading-none text-ink">
                                <a href="{{ route($item['route']) }}" class="after:absolute after:inset-0">{{ $item['name'] }}</a>
                            </h3>
                            <span class="mt-1.5 block truncate font-mono text-[11px] text-[#8b93a7]">{{ $item['domain'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex grow flex-col p-5">
                    <p class="line-clamp-2 text-sm font-medium leading-snug text-ink">{{ $item['tagline'] }}</p>

                    <ul class="mt-4 grid gap-2">
                        @foreach(array_slice($item['highlights'], 0, 3) as $bullet)
                            <li class="flex items-center gap-2 text-xs text-[#5a6275]">
                                <span class="size-1 shrink-0 rounded-full" style="background: var(--accent)"></span>
                                <span class="truncate">{{ $bullet }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <span class="mt-5 inline-flex w-fit items-center rounded-full border border-line bg-paper px-2.5 py-1 font-mono text-[10px] uppercase tracking-[0.12em] text-[#3b4252]">{{ $item['badge'] }}</span>
                </div>

                <div class="relative z-10 grid gap-2 px-5 pb-5">
                    <a href="{{ $item['primary_url'] ?? $item['ref_url'] }}"
                       target="_blank"
                       rel="noopener noreferrer sponsored nofollow"
                       class="btn btn-primary w-full py-3 text-xs">
                        {{ $item['cta_primary'] }}
                        <svg class="btn-arrow size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M9 7h8v8"/></svg>
                    </a>
                    <a href="{{ route($item['route']) }}" class="py-1.5 text-center text-xs font-medium text-[#5a6275] transition hover:text-ink">
                        Read full review →
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif
