{{-- Site footer: brand, sitemap columns, legal entity, FTC affiliate disclosure --}}
<footer class="band-dark mt-24">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-signal/70 to-transparent" aria-hidden="true"></div>
    <div class="grid-lines-dark absolute inset-0 -z-10 opacity-50" aria-hidden="true"></div>

    <div class="shell pb-10 pt-16 sm:pt-20">
        <div class="grid gap-12 border-b border-white/10 pb-14 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    @include('layouts.partials.logo-mark', ['tone' => 'paper', 'class' => 'size-8'])
                    <span class="font-display text-lg font-semibold tracking-tight text-white">AI Hub Insider</span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-[#9aa3b8]">
                    Independent AI news, hands-on tool reviews and verified deals, written for people who build with AI.
                </p>

                <address class="mt-6 grid gap-3 text-sm not-italic text-[#9aa3b8]">
                    <span>
                        <span class="eyebrow eyebrow-dark mb-1 block before:hidden">U.S. Headquarters</span>
                        <span class="text-[#c9cfdc]">1200 17th St NW, Suite 500, Washington, D.C. 20036, United States</span>
                    </span>
                    <span>
                        <span class="eyebrow eyebrow-dark mb-1 block before:hidden">Contact &amp; Partnerships</span>
                        <a href="mailto:aihubinsider@gmail.com" class="text-[#c9cfdc] transition hover:text-white">aihubinsider@gmail.com</a>
                    </span>
                </address>
            </div>

            <nav aria-label="Footer" class="grid grid-cols-2 gap-10 sm:grid-cols-3 lg:col-span-8">
                <div>
                    <h2 class="eyebrow eyebrow-dark before:hidden">Explore</h2>
                    <ul class="mt-4 grid gap-2.5 text-sm">
                        <li><a href="{{ route('posts.index', ['type' => 'news']) }}" class="text-[#c9cfdc] transition hover:text-white">AI News</a></li>
                        <li><a href="{{ route('posts.index', ['type' => 'review']) }}" class="text-[#c9cfdc] transition hover:text-white">Tool Reviews</a></li>
                        <li><a href="{{ route('posts.index', ['type' => 'tutorial']) }}" class="text-[#c9cfdc] transition hover:text-white">Tutorials &amp; Guides</a></li>
                        <li><a href="{{ route('deals.index') }}" class="text-[#c9cfdc] transition hover:text-white">AI Deals</a></li>
                        <li><a href="{{ route('posts.index') }}" class="text-[#c9cfdc] transition hover:text-white">All Articles</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="eyebrow eyebrow-dark before:hidden">Topics &amp; Reviews</h2>
                    <ul class="mt-4 grid gap-2.5 text-sm">
                        <li><a href="{{ route('categories.show', 'chatgpt-openai') }}" class="text-[#c9cfdc] transition hover:text-white">ChatGPT &amp; OpenAI</a></li>
                        <li><a href="{{ route('categories.show', 'google-ai') }}" class="text-[#c9cfdc] transition hover:text-white">Google Gemini &amp; DeepMind</a></li>
                        <li><a href="{{ route('categories.show', 'ai-coding') }}" class="text-[#c9cfdc] transition hover:text-white">AI for Coding</a></li>
                        @foreach(config('spotlights.items', []) as $footerSpotlight)
                            <li><a href="{{ route($footerSpotlight['route']) }}" class="text-[#c9cfdc] transition hover:text-white">{{ $footerSpotlight['name'] }} Review</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h2 class="eyebrow eyebrow-dark before:hidden">Company &amp; Legal</h2>
                    <ul class="mt-4 grid gap-2.5 text-sm">
                        <li><a href="{{ route('pages.show', 'about-us') }}" class="text-[#c9cfdc] transition hover:text-white">About &amp; Methodology</a></li>
                        <li><a href="{{ route('pages.show', 'contact') }}" class="text-[#c9cfdc] transition hover:text-white">Contact &amp; Advertise</a></li>
                        <li><a href="{{ route('pages.show', 'affiliate-disclosure') }}" class="text-[#c9cfdc] transition hover:text-white">Affiliate Disclosure</a></li>
                        <li><a href="{{ route('pages.show', 'privacy-policy') }}" class="text-[#c9cfdc] transition hover:text-white">Privacy Policy</a></li>
                        <li><a href="{{ route('pages.show', 'terms-of-service') }}" class="text-[#c9cfdc] transition hover:text-white">Terms of Service</a></li>
                        <li><a href="{{ route('feed') }}" class="text-[#c9cfdc] transition hover:text-white">RSS Feed</a></li>
                        <li><a href="{{ route('sitemap') }}" class="text-[#c9cfdc] transition hover:text-white">XML Sitemap</a></li>
                    </ul>
                </div>
            </nav>
        </div>

        <p class="mt-8 max-w-4xl text-xs leading-relaxed text-[#7d8599]">
            <strong class="font-medium text-[#c9cfdc]">FTC Affiliate Disclosure:</strong>
            AI Hub Insider is reader-supported. When you buy software or claim discounts through links on our site, we may earn an affiliate commission at no additional cost to you. Our editorial reviews and ratings remain independent.
        </p>

        <div class="mt-8 flex flex-col gap-3 text-xs text-[#7d8599] sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} AI Hub Insider LLC &bull; Washington, D.C., USA. All rights reserved.</p>
            <p class="flex items-center gap-2 font-mono">
                <span class="live-dot" aria-hidden="true"></span>
                Independent · Reader-supported
            </p>
        </div>

        <p class="pointer-events-none mt-12 select-none text-center font-display text-[clamp(3rem,13vw,11rem)] font-semibold leading-none tracking-[-0.06em] text-transparent [-webkit-text-stroke:1px_rgba(255,255,255,0.08)]" aria-hidden="true">
            AI Hub Insider
        </p>
    </div>
</footer>
