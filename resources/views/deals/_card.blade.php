{{-- Deal card: logo · offer badge · title · CTA + copyable coupon --}}
<article data-reveal data-glow class="card card-lift group flex flex-col justify-between p-5 sm:p-6">
    <div>
        <div class="flex items-start justify-between gap-4">
            <a href="{{ route('deals.go', $deal) }}"
               data-affiliate-url="{{ $deal->affiliate_url }}"
               target="_blank"
               rel="noopener noreferrer nofollow sponsored"
               class="grid size-14 shrink-0 place-items-center overflow-hidden rounded-2xl border border-line bg-paper"
               tabindex="-1" aria-hidden="true">
                @if($deal->image_url)
                    <img src="{{ $deal->image_url }}" alt="" width="56" height="56" loading="lazy" decoding="async" class="size-full object-cover transition-transform duration-700 group-hover:scale-110">
                @else
                    <span class="font-mono text-[10px] font-medium uppercase tracking-widest text-[#6b7385]">Deal</span>
                @endif
            </a>

            <div class="flex flex-col items-end gap-1.5 text-right">
                <span class="rounded-full bg-gradient-to-r from-signal to-cyan-signal px-3 py-1 text-xs font-semibold text-white shadow-[0_6px_18px_-8px_rgba(91,91,247,0.8)]">
                    {{ $deal->badge_text ?: 'Deal' }}
                </span>
                <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-[#8b93a7]">
                    {{ $deal->sub_badge_text ?: 'Partner offer' }}
                </span>
            </div>
        </div>

        <h3 class="mt-5 text-base font-semibold leading-snug text-ink transition-colors group-hover:text-signal">
            <a href="{{ route('deals.go', $deal) }}"
               data-affiliate-url="{{ $deal->affiliate_url }}"
               target="_blank"
               rel="noopener noreferrer nofollow sponsored">
                {{ $deal->title }}
            </a>
        </h3>

        @if($deal->description)
            <p class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-[#5a6275]">{{ $deal->description }}</p>
        @endif
    </div>

    <div class="mt-6 flex items-center justify-between gap-2">
        <a href="{{ route('deals.go', $deal) }}"
           data-affiliate-url="{{ $deal->affiliate_url }}"
           target="_blank"
           rel="noopener noreferrer nofollow sponsored"
           class="btn btn-ghost px-4 py-2.5 text-xs">
            {{ $deal->button_text ?: 'Get deal' }}
            <svg class="btn-arrow size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M9 7h8v8"/></svg>
        </a>

        @if($deal->coupon_code)
            <button type="button"
                    data-copy="{{ $deal->coupon_code }}"
                    data-copied-text="Copied"
                    title="Copy promo code"
                    class="group/copy inline-flex items-center gap-1.5 rounded-xl border border-dashed border-[#c7cbff] bg-signal-soft px-3 py-2 font-mono text-[11px] font-medium text-[#4343d8] transition hover:border-signal [&.is-copied]:border-emerald-400 [&.is-copied]:bg-emerald-50 [&.is-copied]:text-emerald-700">
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V6a2 2 0 0 1 2-2h9"/></svg>
                <span data-copy-label>{{ $deal->coupon_code }}</span>
            </button>
        @endif
    </div>
</article>
