@extends('layouts.app')

@section('title', $title ?? 'System Notice')
@section('meta_robots', 'noindex, follow')

@section('content')
<div class="shell py-10 sm:py-16">
    <section class="band-dark relative overflow-hidden rounded-[2rem] px-6 py-20 text-center sm:px-14 sm:py-24">
        <canvas data-neural-field class="absolute inset-0 -z-10 size-full opacity-0 transition-opacity duration-1000 [&.is-live]:opacity-70" aria-hidden="true"></canvas>
        <div class="grid-lines-dark absolute inset-0 -z-20" aria-hidden="true"></div>

        <p class="text-signal-gradient font-display text-[clamp(5rem,3rem+10vw,10rem)] font-semibold leading-none tracking-[-0.06em]" aria-hidden="true">@yield('code', 'Error')</p>

        <span class="eyebrow eyebrow-dark mt-6">@yield('badge', 'System Notice')</span>

        <h1 class="mx-auto mt-4 max-w-2xl text-3xl font-semibold tracking-tight text-white sm:text-4xl">@yield('headline', 'Something went wrong')</h1>

        <p class="mx-auto mt-4 max-w-lg text-sm leading-relaxed text-[#9aa3b8] sm:text-base">@yield('message', 'We could not complete your request at this time.')</p>

        <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="btn btn-light" data-magnetic>← Back to Homepage</a>
            <a href="{{ route('posts.index', ['type' => 'news']) }}" class="btn btn-ghost-dark">Latest AI News</a>
            <button type="button" data-dialog-open="search" class="btn btn-ghost-dark">Search</button>
        </div>
    </section>
</div>
@endsection
