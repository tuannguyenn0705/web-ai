@extends('layouts.app')

@section('title', 'Topic: ' . $tag->name)
@section('meta_robots', 'noindex, follow')
@section('canonical', route('tags.show', $tag->slug))

@section('content')
@include('layouts.partials.page-hero', [
    'eyebrow' => 'Tag',
    'title' => '#' . $tag->name,
    'lede' => $posts->total() . ' ' . Str::plural('story', $posts->total()) . ' tagged ' . $tag->name . '.',
    'breadcrumbs' => [['Articles', route('posts.index')], ['#' . $tag->name, null]],
])

<div class="shell">
    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3" data-reveal-group="70">
        @forelse($posts as $post)
            @include('posts._card', ['post' => $post])
        @empty
            <p class="col-span-full rounded-3xl border border-dashed border-line bg-white py-20 text-center text-[#5a6275]">No articles found with this tag yet.</p>
        @endforelse
    </div>

    <div class="mt-14">{{ $posts->links('vendor.pagination.custom') }}</div>
</div>
@endsection
