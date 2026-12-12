@extends('layouts.app')

@section('title', 'Meshy AI Review (2026): Meshy 7.5 3D Generator, Desktop 3D Agent, Pricing & 70% Student Deal')
@section('meta_description', 'Visual 2026 review of Meshy AI (meshy.ai): explore Meshy 7.5 8K PBR textures, Desktop 3D Agent, Auto-Split 3D printing, Free vs Pro pricing, up to 50% promo, 70% Student Beans discount, $1 referral & refund rules.')
@section('canonical', route($spotlight['route']))

@php
    $offers = [
        [
            'badge' => 'FREE FOREVER',
            'price' => '$0 / mo',
            'title' => '100 Free Monthly Credits',
            'description' => 'Test Text-to-3D, Image-to-3D & Agent Mode right away—no credit card needed.',
            'perks' => [
                '100 credits reset on the 1st of every month',
                '1 active task + community gallery access',
                'CC BY 4.0 license (credit Meshy)',
            ],
            'cta' => 'Start Free Now',
            'url' => 'https://www.meshy.ai/',
            'note' => 'No credit card required',
        ],
        [
            'badge' => 'HOT DEAL • UP TO 50% OFF',
            'price' => '~$20 / mo*',
            'title' => 'Meshy Pro (Launch Promo)',
            'description' => '1,000 monthly credits, Meshy 7.5 8K PBR textures, unlimited downloads & 100% private rights.',
            'perks' => [
                '100% private & full commercial ownership',
                'Unlimited GLB / FBX / STL / 3MF exports',
                'Blender, Unity, Unreal plugins + REST API',
            ],
            'cta' => 'Claim Up to 50% Off',
            'url' => 'https://www.meshy.ai/pricing',
            'note' => '*Save up to 50% on annual & launch deals',
        ],
        [
            'badge' => 'STUDENT 70% & $1 PRO',
            'price' => '$6/mo* / $1',
            'title' => 'Student Beans & Referral',
            'description' => 'Verified students save up to 70% on Year 1. Friends invited via referral get Month 1 Pro for $1.',
            'perks' => [
                'Student Beans: 55% 1st mo · 60% Qtr · 70% Yr 1',
                'Referral: $1 1st mo Pro + 50% next 2 months',
                'Inviter earns $20 coupon (up to 3×)',
            ],
            'cta' => 'Unlock Student Deal',
            'url' => 'https://www.meshy.ai/education',
            'note' => '*Introductory 1st period; standard rate after',
        ],
    ];

    $sidebarOffers = $offers;

    $faqs = [
        [
            'question' => 'What is Meshy AI (meshy.ai), and what is new in Meshy 7.5 and the Desktop 3D Agent?',
            'answers' => [
                '<a href="' . e($spotlight['ref_url']) . '" target="_blank" rel="noopener noreferrer sponsored nofollow" class="underline font-semibold text-lime-700 hover:text-lime-800">Meshy AI</a> turns text prompts or 2D photos into game-ready and 3D-printable models in minutes. <strong>Meshy 7.5</strong> adds sharper geometry and native <strong>8K PBR textures</strong>, while the <strong>Desktop 3D Agent</strong> runs Blender scripts, auto-splits 3D prints, and exports straight to Bambu Studio, OrcaSlicer, and Cura.',
            ],
        ],
        [
            'question' => 'How do Monthly Credits vs. Permanent Credits work?',
            'answers' => [
                '<strong>Monthly Credits</strong> (100 on Free, 1,000 on Pro, 3,000–8,000 on Premium/Ultra) reset every billing cycle and do not roll over. <strong>Permanent Credits</strong> (top-up packs/bonuses) never expire and are only used after monthly credits run out.',
            ],
        ],
        [
            'question' => 'How do I claim the 70% Student Discount or $1 Referral Pro?',
            'answers' => [
                '<strong>Students:</strong> Verify enrollment via <strong>Student Beans</strong> (any personal email works on Meshy) to get ~55% off Month 1, ~60% off Quarter 1, or ~70% off Year 1 (~$6/mo).',
                '<strong>Referral:</strong> Individual Free/Pro users can invite friends for a <strong>$1 first month of Pro</strong> (+50% off next 2 months) and earn a <strong>$20 coupon</strong> (max 3). Self-referrals, VPNs, and disposable emails are prohibited.',
            ],
        ],
        [
            'question' => 'Can I sell models commercially (CC BY 4.0 vs. Paid Plans)?',
            'answers' => [
                '<strong>Free Plan:</strong> Assets are public under <strong>CC BY 4.0</strong> (commercial use requires crediting Meshy). <strong>Paid Plans (Pro+):</strong> Assets are <strong>100% private</strong> with <strong>full commercial ownership</strong> and zero attribution required.',
            ],
        ],
        [
            'question' => 'What is Meshy AI\'s refund policy?',
            'answers' => [
                'Initial web subscriptions qualify for a refund <strong>only if all 5 rules are met</strong>: requested within <strong>5 days</strong>, <strong>&le; 100 credits</strong> spent, <strong>0 models downloaded</strong>, first-time web payment, and not a $1 promo, annual plan, credit pack, or Studio tier.',
            ],
        ],
        [
            'question' => 'Which 3D formats and plugins are supported?',
            'answers' => [
                'Exports <strong>GLB, FBX, OBJ, USDZ, STL, 3MF, BLEND, DXF</strong> with official plugins for <strong>Blender, Unity, Unreal Engine</strong>, plus REST API (<code>api.meshy.ai</code>) and MCP.',
            ],
        ],
    ];
@endphp

@section('content')
<style>
    @keyframes meshyFloat {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-4px); }
    }
    .meshy-float {
        animation: meshyFloat 4s ease-in-out infinite;
    }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

    {{-- ======================================================== --}}
    {{-- BLOCK 1: TOOLIFY-STYLE PRODUCT PROFILE & SPEC HEADER     --}}
    {{-- ======================================================== --}}
    @include('spotlights.partials._tool_header', ['spotlight' => $spotlight, 'offers' => $offers])

    {{-- ======================================================== --}}
    {{-- BLOCK 2: VISUAL-FIRST DEAL & 3D SHOWCASE + SIDEBAR       --}}
    {{-- ======================================================== --}}
    <div id="product-information" class="scroll-mt-28">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
            <div class="flex items-center gap-2.5">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-lime-500 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-lime-600"></span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight">
                    {{ $spotlight['name'] }} Deals, 3D Showcase &amp; Specs
                </h2>
            </div>
            <span class="text-xs text-slate-500">Verified {{ date('M d, Y') }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start mb-10">

            {{-- LEFT COLUMN (8 COLS) --}}
            <div class="lg:col-span-8 min-w-0 space-y-8">

                {{-- 1. HOT DEALS FIRST (RIGHT AT THE TOP FOR HIGH CONVERSION) --}}
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-7 shadow-2xs">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-lime-100 text-lime-900 text-[11px] font-extrabold uppercase tracking-wider border border-lime-200">
                            Live Verified Deals
                        </span>
                        <span class="text-xs font-medium text-slate-500">Click any deal to activate on meshy.ai</span>
                    </div>
                    @include('spotlights.partials._offer_cards', ['spotlight' => $spotlight, 'offers' => $offers])
                </div>

                {{-- 2. VISUAL 3D SHOWCASE GALLERY (HOVER ZOOM + CLEAN TAGS) --}}
                <section class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-7 shadow-2xs">
                    <div class="flex flex-wrap items-end justify-between gap-2 mb-5">
                        <div>
                            <span class="text-[11px] font-extrabold uppercase tracking-widest text-lime-700 block mb-1">Visual Showcase</span>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-slate-950 tracking-tight">
                                See What Meshy 7.5 &amp; Desktop 3D Agent Produce
                            </h3>
                        </div>
                        <a href="{{ $spotlight['primary_url'] ?? $spotlight['ref_url'] }}" target="_blank" rel="noopener noreferrer sponsored nofollow" class="text-xs font-bold text-lime-700 hover:text-lime-800 underline">
                            Try Live Generator
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        {{-- Showcase Card 1 --}}
                        <div class="group rounded-2xl border border-slate-200/80 bg-slate-50/70 overflow-hidden hover:border-lime-400 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                            <div class="relative aspect-video overflow-hidden bg-slate-900">
                                <img src="{{ asset('images/spotlights/meshy-pbr-showcase.jpg') }}"
                                     alt="Meshy 7.5 Smart Topology Wireframe to 8K PBR Texture Showcase"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-slate-950/80 backdrop-blur-xs text-lime-300 text-[10px] font-extrabold uppercase tracking-wider border border-lime-400/30">
                                    Meshy 7.5 • 8K PBR
                                </span>
                            </div>
                            <div class="p-4">
                                <h4 class="text-sm font-extrabold text-slate-950 mb-1">Clean Topology to 8K PBR Textures</h4>
                                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                                    Quad-friendly Smart Topology (T2.5) paired with multi-view 8K diffuse, metallic &amp; normal maps.
                                </p>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[10px] font-bold text-slate-700">GLB / FBX</span>
                                    <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[10px] font-bold text-slate-700">Auto-Rigging</span>
                                    <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[10px] font-bold text-slate-700">Meshy Edit</span>
                                </div>
                            </div>
                        </div>

                        {{-- Showcase Card 2 --}}
                        <div class="group rounded-2xl border border-slate-200/80 bg-slate-50/70 overflow-hidden hover:border-lime-400 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                            <div class="relative aspect-video overflow-hidden bg-slate-900">
                                <img src="{{ asset('images/spotlights/meshy-3dprint-showcase.jpg') }}"
                                     alt="Meshy Desktop 3D Agent Auto-Split 3D Printing Showcase"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-slate-950/80 backdrop-blur-xs text-lime-300 text-[10px] font-extrabold uppercase tracking-wider border border-lime-400/30">
                                    Desktop 3D Agent
                                </span>
                            </div>
                            <div class="p-4">
                                <h4 class="text-sm font-extrabold text-slate-950 mb-1">Auto-Split &amp; Direct 3D Printing</h4>
                                <p class="text-xs text-slate-600 leading-relaxed mb-3">
                                    Splits figurines into interlocking parts, runs Blender scripts &amp; sends straight to your slicer.
                                </p>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[10px] font-bold text-slate-700">Bambu Studio</span>
                                    <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[10px] font-bold text-slate-700">OrcaSlicer</span>
                                    <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[10px] font-bold text-slate-700">STL / 3MF</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 4-Stat Airy Highlight Bar --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-5">
                        <div class="rounded-xl bg-lime-50/70 border border-lime-200/70 p-3.5 text-center hover:-translate-y-0.5 transition-transform duration-200">
                            <div class="text-xl font-black text-lime-800">8K PBR</div>
                            <div class="text-[11px] font-semibold text-slate-600 mt-0.5">Meshy 7.5 Textures</div>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 text-center hover:-translate-y-0.5 transition-transform duration-200">
                            <div class="text-xl font-black text-slate-900">100 Free</div>
                            <div class="text-[11px] font-semibold text-slate-600 mt-0.5">Monthly Credits</div>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 text-center hover:-translate-y-0.5 transition-transform duration-200">
                            <div class="text-xl font-black text-slate-900">Up to 70%</div>
                            <div class="text-[11px] font-semibold text-slate-600 mt-0.5">Student Beans Off</div>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 text-center hover:-translate-y-0.5 transition-transform duration-200">
                            <div class="text-xl font-black text-slate-900">8 Formats</div>
                            <div class="text-[11px] font-semibold text-slate-600 mt-0.5">Game &amp; Print Ready</div>
                        </div>
                    </div>
                </section>

                {{-- 3. SCORECARD & CORE CAPABILITIES BENTO --}}
                <section class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-7 shadow-2xs">
                    @include('spotlights.partials._scorecard', ['spotlight' => $spotlight])

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mt-6">
                        <div class="rounded-xl border border-slate-200/80 p-4 hover:border-lime-400 hover:bg-lime-50/20 transition-all duration-200">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-lime-700">01 • Generation</span>
                            <h4 class="text-sm font-extrabold text-slate-950 mt-0.5 mb-1">Text, Image &amp; Multi-Image to 3D</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">Switch between <strong>Meshy 7.5</strong> (max detail), <strong>Meshy 6 Lite</strong> (fast drafts), and <strong>T2.5</strong> (clean low-poly).</p>
                        </div>
                        <div class="rounded-xl border border-slate-200/80 p-4 hover:border-lime-400 hover:bg-lime-50/20 transition-all duration-200">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-lime-700">02 • Automation</span>
                            <h4 class="text-sm font-extrabold text-slate-950 mt-0.5 mb-1">Desktop 3D Agent &amp; Blender Bridge</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">Executes Blender code for moving parts and always asks before spending credits or editing local files.</p>
                        </div>
                        <div class="rounded-xl border border-slate-200/80 p-4 hover:border-lime-400 hover:bg-lime-50/20 transition-all duration-200">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-lime-700">03 • Animation</span>
                            <h4 class="text-sm font-extrabold text-slate-950 mt-0.5 mb-1">Auto-Rigging &amp; Meshy Edit</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">One-click skeleton rigging with preset game animations + region-level texture editing without remaking the mesh.</p>
                        </div>
                        <div class="rounded-xl border border-slate-200/80 p-4 hover:border-lime-400 hover:bg-lime-50/20 transition-all duration-200">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-lime-700">04 • Pipeline</span>
                            <h4 class="text-sm font-extrabold text-slate-950 mt-0.5 mb-1">Plugins, REST API &amp; MCP</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">Direct connectors for <strong>Blender, Unity, Unreal Engine</strong> plus developer REST API (<code>api.meshy.ai</code>).</p>
                        </div>
                    </div>
                </section>

                {{-- 4. CLEAN SCANNABLE PRICING MATRIX --}}
                <section id="comparison-matrix" class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-7 shadow-2xs scroll-mt-28">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h3 class="text-xl font-extrabold text-slate-950 tracking-tight">Quick Pricing Comparison</h3>
                        <a href="https://www.meshy.ai/pricing" target="_blank" rel="noopener noreferrer sponsored nofollow" class="text-xs font-bold text-lime-700 hover:underline">
                            View Live Discounts
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500 text-[11px] uppercase tracking-wider">
                                    <th class="py-2.5 pr-3 font-bold">Plan</th>
                                    <th class="py-2.5 px-3 font-bold">Price</th>
                                    <th class="py-2.5 px-3 font-bold">Credits / Mo</th>
                                    <th class="py-2.5 pl-3 font-bold">License &amp; Key Perks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-3 pr-3 font-extrabold text-slate-950">Free</td>
                                    <td class="py-3 px-3 font-bold">$0</td>
                                    <td class="py-3 px-3">100</td>
                                    <td class="py-3 pl-3">Public • CC BY 4.0 (credit Meshy)</td>
                                </tr>
                                <tr class="bg-lime-50/50 hover:bg-lime-50 transition">
                                    <td class="py-3 pr-3 font-extrabold text-lime-900">Pro ★</td>
                                    <td class="py-3 px-3 font-extrabold text-lime-800">~$20/mo*</td>
                                    <td class="py-3 px-3 font-bold">1,000</td>
                                    <td class="py-3 pl-3"><strong>100% Private &amp; Commercial</strong> • Up to 50% promo • API &amp; Plugins</td>
                                </tr>
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-3 pr-3 font-extrabold text-slate-950">Student Pro</td>
                                    <td class="py-3 px-3 font-bold text-lime-700">~$6/mo*</td>
                                    <td class="py-3 px-3">1,000</td>
                                    <td class="py-3 pl-3">Student Beans: 70% off Year 1 (full Pro rights)</td>
                                </tr>
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-3 pr-3 font-extrabold text-slate-950">Premium / Ultra</td>
                                    <td class="py-3 px-3 font-bold">~$40–$70+</td>
                                    <td class="py-3 px-3">3,000–8,000</td>
                                    <td class="py-3 pl-3">Priority GPU queues • Heavy 3D Agent usage</td>
                                </tr>
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-3 pr-3 font-extrabold text-slate-950">Studio / Team</td>
                                    <td class="py-3 px-3 font-bold">Custom</td>
                                    <td class="py-3 px-3">5,500+</td>
                                    <td class="py-3 pl-3">60–100 concurrent tasks • Team seats &amp; SSO</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- 5. QUICK-SCAN RULES CARDS (NO WALLS OF TEXT) --}}
                <section id="meshy-terms" class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-7 shadow-2xs scroll-mt-28">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h3 class="text-xl font-extrabold text-slate-950 tracking-tight">Key Rules at a Glance</h3>
                        <span class="px-2.5 py-1 rounded-full bg-lime-100 text-lime-800 text-[10px] font-extrabold uppercase tracking-wider">Quick Checklist</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="rounded-xl bg-slate-50/90 border border-slate-200/80 p-4 hover:border-lime-300 transition">
                            <span class="inline-block px-2 py-0.5 rounded bg-lime-100 text-lime-900 text-[10px] font-extrabold mb-2">70% STUDENT BEANS</span>
                            <p class="text-xs text-slate-700 leading-relaxed">Verify via <strong>Student Beans</strong> (any personal email works). 55% off 1st mo, 60% off Qtr, <strong>70% off Year 1</strong>. One-time intro rate.</p>
                        </div>
                        <div class="rounded-xl bg-slate-50/90 border border-slate-200/80 p-4 hover:border-lime-300 transition">
                            <span class="inline-block px-2 py-0.5 rounded bg-emerald-100 text-emerald-900 text-[10px] font-extrabold mb-2">$1 REFERRAL PRO</span>
                            <p class="text-xs text-slate-700 leading-relaxed">Friends get <strong>$1 Month 1 Pro</strong> + 50% off next 2 mos. Inviter gets <strong>$20 coupon</strong> (max 3). No self-referrals, VPNs or alias emails.</p>
                        </div>
                        <div class="rounded-xl bg-slate-50/90 border border-slate-200/80 p-4 hover:border-lime-300 transition">
                            <span class="inline-block px-2 py-0.5 rounded bg-slate-200 text-slate-800 text-[10px] font-extrabold mb-2">CREDITS &amp; LICENSE</span>
                            <p class="text-xs text-slate-700 leading-relaxed">Monthly credits reset (no rollover); Permanent credits never expire. <strong>Free = CC BY 4.0</strong> • <strong>Paid = 100% Private Ownership</strong>.</p>
                        </div>
                        <div class="rounded-xl bg-slate-50/90 border border-slate-200/80 p-4 hover:border-rose-300 transition">
                            <span class="inline-block px-2 py-0.5 rounded bg-rose-100 text-rose-900 text-[10px] font-extrabold mb-2">5-DAY REFUND RULE</span>
                            <p class="text-xs text-slate-700 leading-relaxed">Initial web plans only if: <strong>&le; 5 days</strong>, <strong>&le; 100 credits used</strong>, <strong>0 downloads</strong>. Excludes $1 promo, annual, credit packs &amp; Studio.</p>
                        </div>
                    </div>
                </section>

                {{-- 6. COMPACT PROS & CONS + ANIMATED FINAL CTA --}}
                <section id="pros-cons" class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-7 shadow-2xs scroll-mt-28">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                        <div class="rounded-xl bg-emerald-50/60 border border-emerald-200/80 p-4">
                            <h4 class="text-xs font-extrabold text-emerald-900 uppercase tracking-wider mb-2.5">Why Creators Love It</h4>
                            <ul class="space-y-1.5 text-xs text-emerald-950">
                                <li>• Crisp 8K PBR textures &amp; clean topology on Meshy 7.5.</li>
                                <li>• Desktop 3D Agent + Auto-Split straight to Bambu / Cura.</li>
                                <li>• Huge savings: 100 free credits, 50% promo &amp; 70% Student deal.</li>
                            </ul>
                        </div>
                        <div class="rounded-xl bg-rose-50/50 border border-rose-200/80 p-4">
                            <h4 class="text-xs font-extrabold text-rose-900 uppercase tracking-wider mb-2.5">Good to Know</h4>
                            <ul class="space-y-1.5 text-xs text-rose-950">
                                <li>• Monthly credits do not roll over to the next month.</li>
                                <li>• Strict refund rule (&le;100 credits &amp; 0 downloads)—try Free first.</li>
                                <li>• Commercial privacy requires Pro or higher (Free is CC BY 4.0).</li>
                            </ul>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-gradient-to-r from-lime-50 via-green-50/80 to-lime-50 border border-lime-200/90 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-5 shadow-xs">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-lime-800 block mb-1">Editor Rating • 4.9 / 5.0</span>
                            <h3 class="text-lg sm:text-xl font-extrabold text-slate-950 mb-1">Start Creating 8K 3D Models in Minutes</h3>
                            <p class="text-xs text-slate-600 max-w-md">
                                Claim 100 free monthly credits today—or lock in up to 50% off Pro / 70% Student Beans savings.
                            </p>
                        </div>
                        <a href="{{ $spotlight['primary_url'] ?? $spotlight['ref_url'] }}"
                           target="_blank"
                           rel="noopener noreferrer sponsored nofollow"
                           class="meshy-float relative overflow-hidden group shrink-0 inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-gradient-to-r from-lime-600 to-green-600 hover:from-lime-500 hover:to-green-500 text-white font-extrabold text-sm shadow-[0_8px_20px_-4px_rgba(101,163,13,0.45)] hover:shadow-[0_12px_26px_-4px_rgba(101,163,13,0.6)] transition-all duration-300 whitespace-nowrap">
                            <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/25 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-out pointer-events-none"></span>
                            <span>{{ $spotlight['cta_primary'] }}</span>
                        </a>
                    </div>
                </section>

                {{-- FTC Disclosure Notice (Subtle at bottom of content) --}}
                <div class="bg-white border border-slate-200/80 rounded-xl px-4 py-3 text-[11px] text-slate-500 leading-relaxed">
                    <strong class="text-slate-700 font-semibold">Disclosure:</strong>
                    Some outbound links may be partner links at no extra cost to you. See our
                    <a href="{{ route('pages.show', 'affiliate-disclosure') }}" class="text-slate-800 underline hover:text-lime-700 font-medium">Affiliate Disclosure</a>.
                </div>
            </div>

            {{-- RIGHT COLUMN (4 COLS): STICKY SIDEBAR --}}
            @include('spotlights.partials._sidebar', ['spotlight' => $spotlight, 'sidebarOffers' => $sidebarOffers, 'otherSpotlights' => $otherSpotlights])
        </div>
    </div>
</div>

{{-- ======================================================== --}}
{{-- BLOCK 3: DEDICATED INTERACTIVE FAQ (RIGHT ABOVE FOOTER)  --}}
{{-- ======================================================== --}}
@include('spotlights.partials._faq_section', ['spotlight' => $spotlight, 'faqs' => $faqs])

@include('spotlights.partials._mobile_sticky_cta', ['spotlight' => $spotlight])
@include('spotlights.partials._popup_modal', ['spotlight' => $spotlight])
@endsection
