@extends('layouts.app')

@section('title', 'Anara Review (2026): The AI Researcher With 97% Citation Accuracy, 300M+ Papers & Pricing')
@section('meta_description', 'In-depth 2026 review of Anara (anara.com, formerly Unriddle): test 1-click passage-level citations across 300M+ papers and 10,000 files, MADQA benchmarks (97% accuracy), Zotero & PubMed sync, and Free vs Plus ($8/mo) vs Pro ($16/mo) pricing.')
@section('canonical', route($spotlight['route']))

@php
    $offers = [
        [
            'badge' => 'FREE FOREVER TIER',
            'price' => '$0 / month',
            'title' => 'Anara Free Research Workspace',
            'description' => 'Test passage-level cited AI answers, PDF annotations, literature search across 300M+ papers, and native Zotero & Mendeley sync with no credit card required.',
            'perks' => [
                'Daily AI usage allowance ($0 upfront)',
                'Uploads up to 20 MB or 120 pages per file',
                'Built-in Zotero & Mendeley library sync',
            ],
            'cta' => 'Start Free on Anara',
            'url' => 'https://anara.com?via=aihub',
            'note' => 'No credit card required • Keep library forever',
        ],
        [
            'badge' => 'MOST POPULAR • 20% OFF',
            'price' => '$16 / month',
            'title' => 'Anara Pro Annual (Save 20% Yearly)',
            'description' => 'Unlock 4× Plus AI usage, full frontier model picker (GPT-6 Sol, Claude Opus 5.5, Gemini 4 Argon, Grok 4.7), 10,000-page uploads, and scanned PDF OCR.',
            'perks' => [
                'Up to 300 MB or 10,000 pages per upload + OCR',
                'PubMed, ClinicalTrials.gov, Drive, Notion & OneDrive',
                'Up to 50 collaborators per shared research folder',
            ],
            'cta' => 'Claim 20% Annual Pro Savings',
            'url' => 'https://anara.com/pricing?via=aihub',
            'note' => '$16/mo billed yearly ($192/yr) vs $20/mo monthly',
        ],
        [
            'badge' => 'LABS, MAX & ENTERPRISE',
            'price' => '$8 Plus / Custom',
            'title' => 'Plus ($8/mo), Max Council & Enterprise BAA',
            'description' => 'Start budget-friendly on Plus ($8/mo yearly with PubMed sync), scale to Max for parallel Deep Search & Model Council, or deploy Enterprise with SSO & HIPAA BAA.',
            'perks' => [
                'Plus ($8/mo yearly): 600-page files + PubMed & bioRxiv',
                'Max ($80–$160/mo): Deep Search, Model Council, no file cap',
                'Enterprise: SAML SSO, SCIM, SharePoint & HIPAA BAA',
            ],
            'cta' => 'Compare All Plans & Enterprise',
            'url' => 'https://anara.com/pricing?via=aihub',
            'note' => '7-day refund grace period on first payment',
        ],
    ];

    $sidebarOffers = $offers;

    $faqs = [
        [
            'question' => 'What is Anara (anara.com), and how is it different from ChatGPT or NotebookLM?',
            'answers' => [
                '<a href="' . e($spotlight['ref_url']) . '" target="_blank" rel="noopener noreferrer sponsored nofollow" class="underline font-semibold text-violet-600 hover:text-violet-700">Anara</a> (formerly Unriddle AI) is a dedicated AI research workspace engineered for scientists, academics, clinicians, students, and R&D teams. While general chatbots frequently hallucinate references or cap uploads at 40–50 files, Anara grounds every single claim in clickable, passage-level citations.',
                'On published MADQA multi-document evaluations, Anara achieves 97% answer correctness, 99% document recall, and 88.5% exact page recall across libraries scaling up to 10,000 documents per conversation—outperforming NotebookLM (58% page recall, 600-file cap) and ChatGPT (14% page recall, 40-file cap).',
            ],
        ],
        [
            'question' => 'How do passage-level citations and systematic review extraction tables work?',
            'answers' => [
                'Whenever you ask a question across a single PDF, a project folder, or your entire library, Anara highlights the exact paragraph, page, table, or figure behind every sentence so you can verify the primary evidence in one click.',
                'For systematic reviews and literature synthesis, Anara\'s "Views" feature turns an entire folder of papers into a structured table—with one row per study, custom PICO/GRADE or outcome columns, and a clickable citation inside every cell, ready to export to CSV or Excel.',
            ],
        ],
        [
            'question' => 'Which academic databases, file formats, and reference managers does Anara support?',
            'answers' => [
                'Anara searches over 300 million academic papers and resolves DOIs, PubMed IDs (PMIDs), and arXiv IDs automatically. Paid tiers connect directly to PubMed, bioRxiv/medRxiv, ClinicalTrials.gov, Protein Data Bank (PDB), ChEMBL, Open Targets, Benchling, and Synapse.',
                'Every plan (including the $0 Free tier) includes native two-way connectors for Zotero and Mendeley, while Pro+ adds Google Drive, Gmail, Notion, OneDrive, Dropbox, and custom MCP servers. You can upload PDFs, Word, PowerPoint, Excel/CSV, EPUB, scanned handwritten notes (via OCR), audio, video, and YouTube lectures.',
            ],
        ],
        [
            'question' => 'How much does Anara cost, and is there a student discount?',
            'answers' => [
                'Anara offers a $0 Free plan (no credit card required, 20 MB / 120-page uploads, daily AI usage, Zotero & Mendeley sync). Paid plans save 20% with annual billing: Plus is $8/seat/month ($10 monthly), Pro is $16/seat/month ($20 monthly), Max 5x is $80/seat/month ($100 monthly), and Max 20x is $160/seat/month ($200 monthly), plus custom Enterprise plans.',
                'According to Anara\'s official policy, there is no separate student discount code today; students typically start on the generous $0 Free tier or choose Plus at $8/month billed annually. First-time web payments also include a 7-day refund grace period, and your library remains accessible on the Free plan if you ever cancel.',
            ],
        ],
        [
            'question' => 'Where can I use Anara—does it work with Microsoft Word, macOS, Windows, and Cursor/Claude?',
            'answers' => [
                'Anara runs in any modern browser on Web (Windows, Linux, macOS), as a native desktop app for macOS 12+ (Apple Silicon & Intel), on iPhone and iPad, via the Chrome Web Clipper extension (for 1-click saving of PDFs, articles, and YouTube talks), and directly inside Microsoft Word via the official Word add-in.',
                'There is no standalone Windows desktop installer yet (Windows users get the full workspace on the web). In addition, Anara provides a built-in MCP server so you can connect Claude, ChatGPT, Cursor, or Codex directly to your private research library, alongside a developer Paper Search API.',
            ],
        ],
        [
            'question' => 'Is my unpublished research data private and secure on Anara?',
            'answers' => [
                'Yes. All uploaded manuscripts, clinical protocols, and datasets are encrypted in transit and at rest, and you can permanently delete files or your account at any time.',
                'Anara is GDPR compliant, with SOC 2 Type II examination in reporting and ISO 27001 certification audit in progress. Organizations handling sensitive clinical or healthcare workloads can also request an Enterprise plan with SAML SSO, SCIM provisioning, and a formal HIPAA Business Associate Agreement (BAA).',
            ],
        ],
    ];
@endphp

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">

    {{-- ======================================================== --}}
    {{-- BLOCK 1: TOOLIFY-STYLE PRODUCT PROFILE & SPEC HEADER     --}}
    {{-- ======================================================== --}}
    @include('spotlights.partials._tool_header', ['spotlight' => $spotlight, 'offers' => $offers])

    {{-- ======================================================== --}}
    {{-- BLOCK 2: 2-COLUMN EDITORIAL REVIEW & STICKY SIDEBAR      --}}
    {{-- ======================================================== --}}
    <div id="product-information" class="scroll-mt-28">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight">
                {{ $spotlight['name'] }} Product Information &amp; Scientific Accuracy Benchmark
            </h2>
            <span class="text-xs text-slate-500">By AI Hub Editorial Team &bull; Updated {{ date('M d, Y') }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start mb-10">

            {{-- LEFT COLUMN (8 COLS) --}}
            <div class="lg:col-span-8 min-w-0">

                {{-- FTC Disclosure Notice --}}
                <div class="bg-white border border-slate-200/80 rounded-xl px-4 py-3 text-xs text-slate-500 mb-6 leading-relaxed">
                    <strong class="text-slate-700 font-semibold">Transparency Disclosure:</strong>
                    AI Hub Insider independently tests AI research and academic software. Some links on this page are partner referral links, meaning we may earn a commission at no extra cost to you. Read our
                    <a href="{{ route('pages.show', 'affiliate-disclosure') }}" class="text-slate-800 underline hover:text-violet-600 font-medium">Affiliate Disclosure</a>.
                </div>

                {{-- DEDICATED PARTNER BANNER SLOT (TOP) --}}
                @include('spotlights.partials._banner_slot', ['spotlight' => $spotlight, 'position' => 'top'])

                {{-- Main Editorial Article --}}
                <article class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-10 shadow-2xs mb-8">
                    <div class="prose prose-lg max-w-none text-slate-700 leading-relaxed font-sans prose-headings:font-bold prose-headings:text-slate-950 prose-headings:tracking-tight prose-a:text-violet-600">

                        <h2 id="anara-overview" class="scroll-mt-28">What Is Anara (anara.com)?</h2>
                        <p>
                            General-purpose AI chatbots are great for brainstorming, yet notoriously unreliable for serious research: they fabricate DOIs, blend conflicting findings together, and lose track of context once you upload more than a few dozen PDFs. When you are preparing a PhD literature review, systematic meta-analysis, biotech R&amp;D memo, or FDA regulatory submission, guessing where a claim came from is not an option.
                        </p>
                        <p>
                            <strong>Anara</strong> (<a href="{{ $spotlight['ref_url'] }}" target="_blank" rel="noopener noreferrer sponsored nofollow">anara.com</a>, formerly known as <em>Unriddle AI</em>) is purpose-built as <strong>"the AI researcher that shows its work."</strong> Combining an index of over <strong>300 million scientific papers</strong> with a personal and team library that queries up to <strong>10,000 documents in a single conversation</strong>, Anara links every generated statement to the exact passage, page, figure, or spreadsheet cell that backs it—delivering <strong>4× higher source accuracy</strong> than general-purpose AI.
                        </p>

                        <h2 id="anara-features" class="scroll-mt-28">Core Research Workflows &amp; Standout Capabilities</h2>
                        <ul>
                            <li><strong>Search 300M+ Papers &amp; Clinical Databases:</strong> Query peer-reviewed literature across <strong>PubMed, arXiv, bioRxiv/medRxiv, ClinicalTrials.gov, Protein Data Bank (PDB), ChEMBL, Open Targets, Benchling, and Synapse</strong>—filtering by journal, publication year, citation count, or full-text PDF availability.</li>
                            <li><strong>One-Click Passage-Level Citations &amp; Claim Verification:</strong> Every answer cites the exact source passage, table, or figure. You can also run <strong>Claim Verification</strong> over your own manuscript draft to check which statements hold up against your library.</li>
                            <li><strong>Folder-to-Table Systematic Review Extraction ("Views"):</strong> Screen hundreds of abstracts against PICO or GRADE criteria and convert an entire folder of papers into a structured comparison matrix—one row per paper, one column per research question, with every cell cited and exportable to CSV or Excel.</li>
                            <li><strong>Multi-Format Library + Scanned PDF OCR &amp; Audio/Video Transcription:</strong> Import PDFs, Word docs, PowerPoint slides, Excel formulas, EPUBs, scanned/handwritten lab notes (via optical character &amp; figure recognition), MP3/MP4 recordings, and YouTube lectures.</li>
                            <li><strong>Scientific Editor (Word, LaTeX &amp; BibTeX):</strong> Write with automatic citation autocomplete across <strong>APA, MLA, Chicago, Vancouver, and thousands of CSL styles</strong>, edit equations in LaTeX, use the native <strong>Microsoft Word add-in</strong>, or export clean bibliographies to BibTeX and RIS.</li>
                            <li><strong>Frontier Model Picker, Deep Search &amp; Model Council:</strong> Pro users can manually select top reasoning models (including <strong>GPT-6 Sol, Claude Opus 5.5, Gemini 4 Argon, and Grok 4.7</strong>), while Max users unlock multi-agent <strong>Deep Search</strong> and <strong>Model Council</strong> (posing one research question to multiple frontier models simultaneously to see where they agree or disagree).</li>
                            <li><strong>Zotero, Mendeley, Cloud Sync &amp; MCP Server:</strong> Sync Zotero and Mendeley on every plan (even Free), connect Google Drive, Notion, OneDrive, Dropbox, or SharePoint, and expose your library securely over <strong>MCP</strong> to Claude, ChatGPT, Cursor, or Codex—or integrate the fast <code>0.49s</code> <strong>Anara Paper Search API</strong>.</li>
                        </ul>
                    </div>

                    {{-- PARAMETER & PERFORMANCE SCORECARD --}}
                    @include('spotlights.partials._scorecard', ['spotlight' => $spotlight])

                    {{-- IN-ARTICLE OFFER CARDS --}}
                    @include('spotlights.partials._offer_cards', ['spotlight' => $spotlight, 'offers' => $offers])

                    <div id="comparison-matrix" class="prose prose-lg max-w-none text-slate-700 leading-relaxed font-sans prose-headings:font-bold prose-headings:text-slate-950 scroll-mt-28">
                        <h2>Published Benchmarks: Anara vs. NotebookLM vs. Perplexity vs. ChatGPT &amp; Claude</h2>
                        <p>
                            On published <a href="https://anara.com/benchmarks?via=aihub" target="_blank" rel="noopener noreferrer sponsored nofollow">MADQA and BioASQ evaluations</a> measuring multi-document scientific accuracy and exact page retrieval, Anara leads every general-purpose chatbot and literature assistant tested:
                        </p>
                        <div class="overflow-x-auto my-6">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Benchmark Metric</th>
                                        <th>Anara (anara.com)</th>
                                        <th>NotebookLM</th>
                                        <th>Perplexity</th>
                                        <th>Claude</th>
                                        <th>ChatGPT</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Answer Correctness (MADQA)</strong></td>
                                        <td><strong>97% (#1)</strong></td>
                                        <td>88%</td>
                                        <td>84%</td>
                                        <td>81%</td>
                                        <td>63%</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Exact Page Recall (MADQA)</strong></td>
                                        <td><strong>88.5% (#1)</strong></td>
                                        <td>58%</td>
                                        <td>61%</td>
                                        <td>38%</td>
                                        <td>14%</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Document Recall (MADQA)</strong></td>
                                        <td><strong>99% (#1)</strong></td>
                                        <td>91%</td>
                                        <td>87%</td>
                                        <td>56%</td>
                                        <td>32%</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Biomedical Recall (BioASQ)</strong></td>
                                        <td><strong>38.9% (#1)</strong></td>
                                        <td>27.2%</td>
                                        <td>28.4%</td>
                                        <td>29.7%</td>
                                        <td>29.0%</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Max Files per Conversation</strong></td>
                                        <td><strong>10,000 files</strong></td>
                                        <td>600 files</td>
                                        <td>50 files</td>
                                        <td>40 files</td>
                                        <td>40 files</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h3>Anara Pricing Tiers Breakdown (Monthly vs. 20% Off Annual)</h3>
                        <div class="overflow-x-auto my-6">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Plan Tier</th>
                                        <th>Annual Billing (20% Off)</th>
                                        <th>Monthly Billing</th>
                                        <th>Upload Cap &amp; Key Included Features</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Free Plan</strong></td>
                                        <td><strong>$0 / month</strong></td>
                                        <td>$0 / month</td>
                                        <td>20 MB / 120 pages per file, daily AI usage, Zotero &amp; Mendeley sync</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Plus</strong></td>
                                        <td><strong>$8 / seat / mo</strong> ($96/yr)</td>
                                        <td>$10 / seat / mo</td>
                                        <td>100 MB / 600 pages, weekly usage + credit top-ups, PubMed &amp; ClinicalTrials.gov, 5 collaborators</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Pro (Sweet Spot)</strong></td>
                                        <td><strong>$16 / seat / mo</strong> ($192/yr)</td>
                                        <td>$20 / seat / mo</td>
                                        <td>4× Plus usage, 300 MB / 10,000 pages, OCR, full model picker (GPT-6 Sol, Opus 5.5, Gemini 4 Argon), Drive/Notion/OneDrive, 50 collaborators</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Max 5x / Max 20x</strong></td>
                                        <td><strong>$80 / $160 / seat / mo</strong></td>
                                        <td>$100 / $200 / seat / mo</td>
                                        <td>5× or 20× Pro usage, Deep Search, Model Council, unlimited file size &amp; pages, unlimited collaborators</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Enterprise</strong></td>
                                        <td><strong>Custom Quote</strong></td>
                                        <td>Custom Quote</td>
                                        <td>SAML SSO, SCIM provisioning, HIPAA BAA, live SharePoint sync &amp; dedicated support channel</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- MID-ARTICLE PARTNER BANNER SLOT --}}
                    @include('spotlights.partials._banner_slot', ['spotlight' => $spotlight, 'position' => 'mid'])

                    <div id="pros-cons" class="prose prose-lg max-w-none text-slate-700 leading-relaxed font-sans prose-headings:font-bold prose-headings:text-slate-950 scroll-mt-28">
                        <h2>Honest Pros &amp; Cons</h2>
                    </div>

                    {{-- Pros & Cons Cards --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 my-6">
                        <div class="rounded-2xl bg-emerald-50/60 border border-emerald-200/80 p-5">
                            <h3 class="text-sm font-extrabold text-emerald-900 uppercase tracking-wider mb-3">
                                What Stands Out
                            </h3>
                            <ul class="space-y-2 text-xs sm:text-sm text-emerald-950">
                                <li>• Industry-leading 97% MADQA answer accuracy and 88.5% exact page recall across up to 10,000 files.</li>
                                <li>• Searches 300M+ papers with native Zotero, Mendeley, PubMed, arXiv, and ClinicalTrials.gov connectors.</li>
                                <li>• Huge time-saver for systematic reviews via Folder-to-Table cited extraction, Word add-in, and LaTeX/BibTeX export.</li>
                                <li>• Accessible $0 Free tier plus fair $8/mo Plus and $16/mo Pro annual pricing with a 7-day refund grace window.</li>
                            </ul>
                        </div>

                        <div class="rounded-2xl bg-rose-50/50 border border-rose-200/80 p-5">
                            <h3 class="text-sm font-extrabold text-rose-900 uppercase tracking-wider mb-3">
                                Watch Outs
                            </h3>
                            <ul class="space-y-2 text-xs sm:text-sm text-rose-950">
                                <li>• No standalone Windows desktop app yet (Windows and Linux researchers use the full browser web workspace, while macOS &amp; iOS have native apps).</li>
                                <li>• No separate student promo code—though the $0 Free plan and $8/mo annual Plus tier remain budget-friendly.</li>
                            </ul>
                        </div>
                    </div>

                    {{-- FINAL VERDICT & HIGHLIGHTED REF CTA (Soft Eye-Friendly Card + Shimmer Button) --}}
                    <div class="mt-8 rounded-2xl bg-gradient-to-r from-violet-50 via-purple-50/70 to-violet-50 border border-violet-200/90 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6 shadow-xs">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-violet-700 block mb-1">Final Verdict • 4.9 / 5.0</span>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-slate-950 mb-1.5">Research Faster With Citations You Can Verify in One Click</h3>
                            <p class="text-xs sm:text-sm text-slate-600 max-w-xl">
                                Start free on Anara.com with Zotero &amp; Mendeley sync—or save 20% on annual Plus ($8/mo) and Pro ($16/mo) plans for 10,000-page uploads and frontier AI models.
                            </p>
                        </div>
                        <a href="{{ $spotlight['primary_url'] ?? $spotlight['ref_url'] }}"
                           target="_blank"
                           rel="noopener noreferrer sponsored nofollow"
                           class="relative overflow-hidden group shrink-0 inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-500 hover:to-purple-500 text-white font-extrabold text-sm shadow-[0_8px_20px_-4px_rgba(124,58,237,0.45)] hover:shadow-[0_12px_26px_-4px_rgba(124,58,237,0.6)] hover:-translate-y-0.5 transition-all duration-300 whitespace-nowrap">
                            <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/25 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-out pointer-events-none"></span>
                            <span>{{ $spotlight['cta_primary'] }}</span>
                        </a>
                    </div>
                </article>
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
