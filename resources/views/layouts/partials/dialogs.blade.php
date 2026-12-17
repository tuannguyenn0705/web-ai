{{-- Command-palette search (Ctrl/Cmd + K or "/") --}}
<div data-dialog="search" data-open="false" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Search AI Hub Insider"
     class="palette fixed inset-0 z-[70] flex items-start justify-center px-4 pt-[12vh]">
    <div class="palette-backdrop absolute inset-0 bg-ink/50 backdrop-blur-sm" data-dialog-close></div>

    <div class="palette-panel relative w-full max-w-xl overflow-hidden rounded-3xl border border-line bg-white shadow-[0_40px_120px_-30px_rgba(7,10,18,0.6)]">
        <form action="{{ route('posts.index') }}" method="GET" role="search" class="relative flex items-center border-b border-line">
            <svg class="pointer-events-none absolute left-5 size-5 text-[#8b93a7]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
            <label for="palette-search" class="sr-only">Search articles</label>
            <input id="palette-search" type="search" name="search" data-autofocus autocomplete="off"
                   value="{{ request('search') }}"
                   placeholder="Search models, tools, news…"
                   class="h-16 w-full border-0 bg-transparent pl-14 pr-24 text-base text-ink placeholder:text-[#8b93a7] focus:ring-0">
            <kbd class="key absolute right-5">Esc</kbd>
        </form>

        <div class="max-h-[52vh] overflow-y-auto p-3">
            <p class="eyebrow px-3 pb-2 pt-1">Jump to</p>
            <ul class="grid gap-0.5">
                @foreach([
                    ['AI News', 'Breaking stories, verified against primary sources', route('posts.index', ['type' => 'news'])],
                    ['Tool Reviews', 'Hands-on scorecards and pricing breakdowns', route('posts.index', ['type' => 'review'])],
                    ['Tutorials', 'Step-by-step workflows you can reproduce', route('posts.index', ['type' => 'tutorial'])],
                    ['AI Deals', 'Partner discounts and promo codes', route('deals.index')],
                ] as [$label, $hint, $href])
                    <li>
                        <a href="{{ $href }}" class="group/item flex items-center justify-between rounded-xl px-3 py-2.5 transition hover:bg-signal-soft">
                            <span>
                                <span class="block text-sm font-medium text-ink">{{ $label }}</span>
                                <span class="block text-xs text-[#6b7385]">{{ $hint }}</span>
                            </span>
                            <span class="font-mono text-xs text-[#8b93a7] transition group-hover/item:translate-x-0.5 group-hover/item:text-signal">↵</span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <p class="eyebrow px-3 pb-2 pt-4">Spotlight reviews</p>
            <ul class="grid grid-cols-2 gap-1">
                @foreach(config('spotlights.items', []) as $spotlightLink)
                    <li>
                        <a href="{{ route($spotlightLink['route']) }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm text-ink transition hover:bg-signal-soft">
                            <img src="{{ asset($spotlightLink['logo']) }}" alt="" width="20" height="20" loading="lazy" class="size-5 rounded object-contain">
                            {{ $spotlightLink['name'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="flex items-center justify-between border-t border-line bg-paper px-5 py-2.5 text-[11px] text-[#8b93a7]">
            <span class="font-mono">aihubinsider://search</span>
            <span class="flex items-center gap-1.5"><kbd class="key">Enter</kbd> to search</span>
        </div>
    </div>
</div>

{{-- Newsletter dialog --}}
<div data-dialog="newsletter" data-open="false" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="newsletter-dialog-title"
     class="palette fixed inset-0 z-[70] flex items-center justify-center px-4">
    <div class="palette-backdrop absolute inset-0 bg-ink/60 backdrop-blur-sm" data-dialog-close></div>

    <div class="palette-panel band-dark relative w-full max-w-md overflow-hidden rounded-3xl border border-white/10 p-7 shadow-[0_40px_120px_-30px_rgba(0,0,0,0.8)] sm:p-8">
        <div class="grid-lines-dark absolute inset-0 -z-10 opacity-70" aria-hidden="true"></div>
        <button type="button" data-dialog-close class="absolute right-4 top-4 grid size-8 place-items-center rounded-full text-white/60 transition hover:bg-white/10 hover:text-white" aria-label="Close">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>

        <span class="eyebrow eyebrow-dark">The weekly brief</span>
        <h2 id="newsletter-dialog-title" class="mt-3 text-2xl font-semibold text-white">Five minutes. Every signal that mattered in AI.</h2>
        <p class="mt-2 text-sm leading-relaxed text-[#9aa3b8]">One email a week with the stories, tools and deals worth your attention. No spam, unsubscribe anytime.</p>

        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="mt-6 grid gap-2.5">
            @csrf
            <label for="newsletter-dialog-email" class="sr-only">Email address</label>
            <input id="newsletter-dialog-email" type="email" name="email" required data-autofocus placeholder="you@company.com" class="input-field input-dark">
            <button type="submit" class="btn btn-light w-full">Join the brief</button>
        </form>
        <p class="mt-3 text-[11px] text-[#7d8599]">By subscribing you agree to our <a href="{{ route('pages.show', 'privacy-policy') }}" class="underline hover:text-white">Privacy Policy</a>.</p>
    </div>
</div>
