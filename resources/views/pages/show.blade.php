@extends('layouts.app')

@section('title', $page->meta_title ?: $page->title)
@section('meta_description', $page->meta_description ?: Str::limit(strip_tags($page->content), 160))
@section('canonical', route('pages.show', $page->slug))

@section('content')
@include('layouts.partials.page-hero', [
    'eyebrow' => 'Company & policies',
    'title' => $page->title,
    'lede' => 'Last updated ' . ($page->updated_at?->format('F j, Y') ?? now()->format('F j, Y')),
    'breadcrumbs' => [[$page->title, null]],
])

<div class="shell grid items-start gap-10 lg:grid-cols-12">
    <aside class="lg:sticky lg:top-28 lg:col-span-3" aria-label="Company pages">
        <nav class="card p-3">
            <ul class="grid gap-0.5">
                @foreach($allPages as $navPage)
                    @php $isActive = $navPage->slug === $page->slug; @endphp
                    <li>
                        <a href="{{ route('pages.show', $navPage->slug) }}" @if($isActive) aria-current="page" @endif
                           class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm transition {{ $isActive ? 'bg-ink font-medium text-white' : 'text-[#3b4252] hover:bg-paper hover:text-ink' }}">
                            {{ $navPage->title }}
                            @if($isActive)<span class="font-mono text-[10px] text-cyan-signal">●</span>@endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="card mt-4 p-5 text-sm">
            <p class="eyebrow">Editorial &amp; partnerships</p>
            <a href="mailto:aihubinsider@gmail.com" class="mt-2 block font-medium text-signal hover:underline">aihubinsider@gmail.com</a>
            <p class="eyebrow mt-5">U.S. Headquarters</p>
            <address class="mt-2 not-italic leading-relaxed text-[#3b4252]">
                1200 17th St NW, Suite 500<br>
                Washington, D.C. 20036, USA
            </address>
        </div>
    </aside>

    <article class="card p-6 sm:p-10 lg:col-span-9 lg:p-14" data-reveal>
        <div class="article-prose prose prose-lg max-w-none prose-headings:font-semibold prose-p:leading-[1.8]">
            {!! $page->content !!}
        </div>
    </article>
</div>
@endsection
