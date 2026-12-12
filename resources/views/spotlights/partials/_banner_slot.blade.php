{{-- Dedicated Partner Banner Slot (Supports custom uploaded banner image in public/images/banners/ or refined soft-surface promo banner) --}}
@php
    $bannerRelPath = $spotlight['banner_image'] ?? '';
    $hasCustomBanner = $bannerRelPath !== '' && file_exists(public_path($bannerRelPath));
    $slotPosition = $position ?? 'top';
    $bannerUrl = $slotPosition === 'mid'
        ? ($spotlight['secondary_url'] ?? ($spotlight['primary_url'] ?? $spotlight['ref_url']))
        : ($spotlight['primary_url'] ?? $spotlight['ref_url']);
    $bannerCta = $slotPosition === 'mid'
        ? ($spotlight['cta_secondary'] ?? $spotlight['cta_primary'])
        : $spotlight['cta_primary'];
@endphp

<div class="not-prose my-7">
    @if($hasCustomBanner)
        <a href="{{ $bannerUrl }}"
           target="_blank"
           rel="noopener noreferrer sponsored nofollow"
           class="group block relative rounded-2xl overflow-hidden border border-slate-200/90 shadow-sm hover:shadow-xl transition-all duration-300 no-underline">
            <img src="{{ asset($bannerRelPath) }}"
                 alt="{{ $spotlight['name'] }} Partner Banner"
                 class="w-full h-auto object-cover group-hover:scale-[1.01] transition-transform duration-500">
            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-slate-900/80 backdrop-blur-sm text-[10px] font-bold uppercase tracking-wider text-white">
                Partner Offer
            </span>
        </a>
    @else
        {{-- Soft, Easy-on-the-Eyes Editorial Promo Banner with High-Contrast Animated CTA Button --}}
        @if($spotlight['slug'] === 'iapply')
            <div class="relative rounded-2xl overflow-hidden bg-gradient-to-r from-blue-50/90 via-white to-indigo-50/90 p-6 sm:p-7 border border-blue-200/90 shadow-xs hover:shadow-md transition-all duration-300">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="max-w-xl">
                        <span class="inline-block px-3 py-1 rounded-full bg-blue-100/90 border border-blue-200 text-[11px] font-bold uppercase tracking-wider text-blue-800 mb-2.5">
                            {{ $slotPosition === 'mid' ? '739,400+ Interviews Landed • 76% Within 10 Days' : 'Official Partner Highlight • AIApply.co' }}
                        </span>
                        <h3 class="text-lg sm:text-xl font-extrabold tracking-tight leading-snug mb-1.5 text-slate-950">
                            Stop Applying for Weeks — Start Interviewing in Days with AIApply
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">
                            Let AIApply scan 20M+ jobs, tailor ATS-optimized resumes &amp; cover letters for every role, auto-submit applications daily, and coach you live.
                        </p>
                    </div>
                    <div class="shrink-0 flex flex-col items-start md:items-end gap-1.5">
                        <a href="{{ $bannerUrl }}"
                           target="_blank"
                           rel="noopener noreferrer sponsored nofollow"
                           class="relative overflow-hidden group inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 !text-white font-extrabold text-sm shadow-[0_8px_20px_-4px_rgba(37,99,235,0.45)] hover:shadow-[0_12px_25px_-4px_rgba(37,99,235,0.6)] hover:-translate-y-0.5 transition-all duration-300 no-underline whitespace-nowrap">
                            <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/25 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-out pointer-events-none"></span>
                            <span>{{ $bannerCta }}</span>
                        </a>
                        <span class="text-[11px] text-slate-500 font-medium">30% Seasonal Off • 40% Student Discount</span>
                    </div>
                </div>
            </div>
        @elseif($spotlight['slug'] === 'anara')
            <div class="relative rounded-2xl overflow-hidden bg-gradient-to-r from-violet-50/90 via-white to-purple-50/90 p-6 sm:p-7 border border-violet-200/90 shadow-xs hover:shadow-md transition-all duration-300">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="max-w-xl">
                        <span class="inline-block px-3 py-1 rounded-full bg-violet-100/90 border border-violet-200 text-violet-800 text-[11px] font-bold uppercase tracking-wider mb-2.5">
                            {{ $slotPosition === 'mid' ? '97% Answer Correctness • 10,000 Docs per Chat' : 'Official Partner Highlight • Anara.com' }}
                        </span>
                        <h3 class="text-lg sm:text-xl font-extrabold tracking-tight leading-snug mb-1.5 text-slate-950">
                            The AI Researcher That <span class="text-violet-700">Shows Its Work in One Click</span>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">
                            Search 300M+ scientific papers, sync Zotero &amp; PubMed, extract cited systematic review tables, and write in Word or LaTeX — 4× more accurate than general AI.
                        </p>
                    </div>
                    <div class="shrink-0 flex flex-col items-start md:items-end gap-1.5">
                        <a href="{{ $bannerUrl }}"
                           target="_blank"
                           rel="noopener noreferrer sponsored nofollow"
                           class="relative overflow-hidden group inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-500 hover:to-purple-500 !text-white font-extrabold text-sm shadow-[0_8px_20px_-4px_rgba(124,58,237,0.45)] hover:shadow-[0_12px_25px_-4px_rgba(124,58,237,0.6)] hover:-translate-y-0.5 transition-all duration-300 no-underline whitespace-nowrap">
                            <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/25 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-out pointer-events-none"></span>
                            <span>{{ $bannerCta }}</span>
                        </a>
                        <span class="text-[11px] text-slate-500 font-medium">$0 Free Tier • Save 20% on Annual Plans</span>
                    </div>
                </div>
            </div>
        @elseif($spotlight['slug'] === 'meshy')
            <div class="relative rounded-2xl overflow-hidden bg-gradient-to-r from-lime-50/90 via-white to-green-50/90 p-6 sm:p-7 border border-lime-200/90 shadow-xs hover:shadow-md transition-all duration-300">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="max-w-xl">
                        <span class="inline-block px-3 py-1 rounded-full bg-lime-100/90 border border-lime-200 text-lime-900 text-[11px] font-bold uppercase tracking-wider mb-2.5">
                            {{ $slotPosition === 'mid' ? 'Meshy 7.5 + Desktop 3D Agent • Up to 50% Off' : 'Official Partner Highlight • Meshy.ai' }}
                        </span>
                        <h3 class="text-lg sm:text-xl font-extrabold tracking-tight leading-snug mb-1.5 text-slate-950">
                            Create Game-Ready &amp; 3D-Printable Models in Minutes With <span class="text-lime-700">Meshy 7.5</span>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">
                            Generate 8K PBR textures, auto-rigged characters, Blender/Unity assets &amp; multi-part 3D prints — start free with 100 monthly credits or claim up to 50% off &amp; 70% student pricing.
                        </p>
                    </div>
                    <div class="shrink-0 flex flex-col items-start md:items-end gap-1.5">
                        <a href="{{ $bannerUrl }}"
                           target="_blank"
                           rel="noopener noreferrer sponsored nofollow"
                           class="relative overflow-hidden group inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-gradient-to-r from-lime-600 to-green-600 hover:from-lime-500 hover:to-green-500 !text-white font-extrabold text-sm shadow-[0_8px_20px_-4px_rgba(101,163,13,0.45)] hover:shadow-[0_12px_25px_-4px_rgba(101,163,13,0.6)] hover:-translate-y-0.5 transition-all duration-300 no-underline whitespace-nowrap">
                            <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/25 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-out pointer-events-none"></span>
                            <span>{{ $bannerCta }}</span>
                        </a>
                        <span class="text-[11px] text-slate-500 font-medium">100 Free Monthly Credits • Full Commercial Rights on Pro</span>
                    </div>
                </div>
            </div>
        @else
            <div class="relative rounded-2xl overflow-hidden bg-gradient-to-r from-teal-50/90 via-white to-emerald-50/90 p-6 sm:p-7 border border-teal-200/90 shadow-xs hover:shadow-md transition-all duration-300">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="max-w-xl">
                        <span class="inline-block px-3 py-1 rounded-full bg-teal-100/90 border border-teal-200 text-teal-800 text-[11px] font-bold uppercase tracking-wider mb-2.5">
                            #1 Product of the Day • 4× Faster Dictation
                        </span>
                        <h3 class="text-lg sm:text-xl font-extrabold tracking-tight leading-snug mb-1.5 text-slate-950">
                            Speak at 220 WPM &amp; Save 1 Full Workday Every Week with Typeless
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed m-0">
                            Start free on macOS, Windows, iOS &amp; Android — or unlock Annual Pro at 60% Off ($12/mo) + claim a $5 Referral Credit &amp; 50% Student Discount.
                        </p>
                    </div>
                    <div class="shrink-0 flex flex-col items-start md:items-end gap-1.5">
                        <a href="{{ $bannerUrl }}"
                           target="_blank"
                           rel="noopener noreferrer sponsored nofollow"
                           class="relative overflow-hidden group inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-500 hover:to-emerald-500 !text-white font-extrabold text-sm shadow-[0_8px_20px_-4px_rgba(13,148,136,0.45)] hover:shadow-[0_12px_25px_-4px_rgba(13,148,136,0.6)] hover:-translate-y-0.5 transition-all duration-300 no-underline whitespace-nowrap">
                            <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/25 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-out pointer-events-none"></span>
                            <span>{{ $bannerCta }}</span>
                        </a>
                        <span class="text-[11px] text-slate-500 font-medium">$0 Free Tier • No Credit Card Needed</span>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>
