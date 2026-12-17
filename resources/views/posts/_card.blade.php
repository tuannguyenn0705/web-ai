{{-- Post card: media · category · title · two-line dek · byline --}}
@php
    $cardImage = $post->featuredImageUrl();
    $cardUrl = route('posts.show', $post->slug);
@endphp
<article data-reveal data-glow class="card card-lift group flex flex-col overflow-hidden">
    <a href="{{ $cardUrl }}" class="card-media block aspect-[16/10]" tabindex="-1" aria-hidden="true">
        @if($cardImage)
            <img src="{{ $cardImage }}" alt="" width="640" height="400" loading="lazy" decoding="async" class="size-full object-cover">
        @else
            <div class="grid-lines-dark grid size-full place-items-center bg-ink">
                <span class="font-mono text-[11px] uppercase tracking-[0.2em] text-[#9aa3b8]">{{ $post->category->name ?? 'AI Hub' }}</span>
            </div>
        @endif
        <span class="absolute left-3 top-3 rounded-full bg-ink/70 px-2.5 py-1 font-mono text-[10px] uppercase tracking-[0.14em] text-white backdrop-blur">{{ $post->typeLabel() }}</span>
    </a>

    <div class="flex grow flex-col p-5 sm:p-6">
        @if($post->category)
            <a href="{{ route('categories.show', $post->category->slug) }}" class="eyebrow relative z-10 w-fit hover:text-signal">{{ $post->category->name }}</a>
        @endif

        <h3 class="mt-3 text-lg font-semibold leading-snug text-ink transition-colors group-hover:text-signal">
            <a href="{{ $cardUrl }}" class="line-clamp-2 after:absolute after:inset-0 after:content-['']">{{ $post->title }}</a>
        </h3>

        <p class="mt-2 line-clamp-2 grow text-sm leading-relaxed text-[#5a6275]">
            {{ $post->excerpt ?: Str::limit(strip_tags($post->content), 140) }}
        </p>

        <div class="mt-5 flex items-center justify-between border-t border-line pt-4 text-xs text-[#6b7385]">
            <span class="truncate">{{ $post->author->name ?? 'Daniel Carter' }}</span>
            <span class="flex shrink-0 items-center gap-2 font-mono text-[11px]">
                <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('M j, Y') }}</time>
                <span class="text-line">/</span>
                <span>{{ $post->readingMinutes() }} min</span>
            </span>
        </div>
    </div>
</article>
