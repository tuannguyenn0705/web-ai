@extends('layouts.app')

@section('title', $category->name . ' — AI Articles & Guides')
@section('meta_description', $category->description ?: ('Latest ' . $category->name . ' news, hands-on reviews, and guides on AI Hub Insider.'))
@section('canonical', route('categories.show', array_filter(['slug' => $category->slug, 'page' => request()->integer('page') > 1 ? request()->integer('page') : null])))

@push('structured_data')
@php
    $collectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $category->name,
        'url' => route('categories.show', $category->slug),
        'description' => $category->description ?: ('Latest ' . $category->name . ' news, hands-on reviews, and guides.'),
        'isPartOf' => ['@id' => route('home') . '#website'],
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => $posts->getCollection()->values()->map(fn ($post, $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'url' => route('posts.show', $post->slug),
                'name' => $post->title,
            ])->all(),
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($collectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@include('layouts.partials.page-hero', [
    'eyebrow' => 'Topic · ' . $posts->total() . ' ' . Str::plural('story', $posts->total()),
    'title' => $category->name,
    'lede' => $category->description ?: ('News, hands-on reviews and guides about ' . $category->name . '.'),
    'breadcrumbs' => [['Articles', route('posts.index')], [$category->name, null]],
])

<div class="shell">
    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3" data-reveal-group="70">
        @forelse($posts as $post)
            @include('posts._card', ['post' => $post])
        @empty
            <p class="col-span-full rounded-3xl border border-dashed border-line bg-white py-20 text-center text-[#5a6275]">No articles found in this category yet.</p>
        @endforelse
    </div>

    <div class="mt-14">{{ $posts->links('vendor.pagination.custom') }}</div>
</div>
@endsection
