@extends('layouts.app')

@php
    $archiveType = in_array(request('type'), ['news', 'review', 'tutorial'], true) ? request('type') : null;
    $archiveTitle = match($archiveType) {
        'news' => 'AI News',
        'review' => 'AI Tool Reviews',
        'tutorial' => 'AI Tutorials & Guides',
        default => request()->filled('search') ? 'Search: ' . request('search') : 'All AI Articles',
    };
    $archiveLede = match($archiveType) {
        'news' => 'Breaking developments in models, policy and the AI industry, checked against primary sources.',
        'review' => 'Hands-on reviews with transparent scorecards, real pricing and vendor claims clearly labelled.',
        'tutorial' => 'Step-by-step workflows for getting real work done with AI tools.',
        default => request()->filled('search')
            ? $posts->total() . ' ' . Str::plural('result', $posts->total()) . ' across news, reviews and tutorials.'
            : 'Every story, review and tutorial from the AI Hub Insider desk.',
    };
    $archiveHeading = request()->filled('search') && ! $archiveType
        ? 'Results for “' . Str::limit(request('search'), 60) . '”'
        : $archiveTitle;
@endphp

@section('title', $archiveTitle)
@section('meta_description', $archiveLede)
@section('canonical', route('posts.index', array_filter(['type' => $archiveType, 'page' => request()->integer('page') > 1 ? request()->integer('page') : null])))
@if(request()->filled('search'))
    @section('meta_robots', 'noindex, follow')
@endif

@section('content')
@include('layouts.partials.page-hero', [
    'eyebrow' => $archiveType ? 'Section' : (request()->filled('search') ? 'Search' : 'Archive'),
    'title' => $archiveHeading,
    'lede' => $archiveLede,
    'breadcrumbs' => array_values(array_filter([
        $archiveType ? ['Articles', route('posts.index')] : null,
        [$archiveType ? $archiveTitle : 'Articles', null],
    ])),
])

<div class="shell">
    <div class="mb-10 flex flex-col gap-4 border-b border-line pb-6 sm:flex-row sm:items-center sm:justify-between" data-reveal>
        <nav aria-label="Filter by type" class="flex flex-wrap gap-2">
            <a href="{{ route('posts.index') }}" class="chip {{ ! $archiveType ? 'chip-active' : '' }}">All</a>
            @foreach(['news' => 'News', 'review' => 'Reviews', 'tutorial' => 'Tutorials'] as $type => $label)
                <a href="{{ route('posts.index', ['type' => $type]) }}" class="chip {{ $archiveType === $type ? 'chip-active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>

        <form action="{{ route('posts.index') }}" method="GET" role="search" class="relative w-full sm:w-72">
            @if($archiveType)
                <input type="hidden" name="type" value="{{ $archiveType }}">
            @endif
            <label for="archive-search" class="sr-only">Search articles</label>
            <input id="archive-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search the archive…" class="input-field rounded-full py-2.5 pl-10">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-[#8b93a7]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
        </form>
    </div>

    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3" data-reveal-group="70">
        @forelse($posts as $post)
            @include('posts._card', ['post' => $post])
        @empty
            <div class="col-span-full rounded-3xl border border-dashed border-line bg-white px-6 py-20 text-center">
                <p class="font-display text-xl font-semibold text-ink">No articles found matching your search.</p>
                <p class="mt-2 text-sm text-[#5a6275]">Try a broader term, or browse the <a href="{{ route('posts.index') }}" class="text-signal underline">full archive</a>.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-14">
        {{ $posts->appends(request()->query())->links('vendor.pagination.custom') }}
    </div>
</div>
@endsection
