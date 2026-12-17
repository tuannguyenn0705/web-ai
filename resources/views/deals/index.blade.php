@extends('layouts.app')

@section('title', 'Hot AI Deals & Discounts')
@section('meta_description', 'Discover the best promo codes, discounts, and exclusive deals on top AI tools and software.')
@section('canonical', route('deals.index', array_filter(['page' => request()->integer('page') > 1 ? request()->integer('page') : null])))
@if(request()->filled('search') || request()->filled('filter'))
    @section('meta_robots', 'noindex, follow')
@endif

@section('content')
@include('layouts.partials.page-hero', [
    'eyebrow' => 'Partner offers',
    'title' => 'AI Deals & Exclusive Offers',
    'lede' => 'Verified discounts, promo codes and partner deals on leading AI software and developer tools.',
    'breadcrumbs' => [['Deals', null]],
])

<div class="shell">
    <div class="mb-10 flex flex-col gap-4 border-b border-line pb-6 md:flex-row md:items-center md:justify-between" data-reveal>
        <nav aria-label="Filter deals" class="flex flex-wrap gap-2">
            @foreach(['' => 'All deals', 'featured' => 'Featured', 'coupon' => 'Promo codes'] as $key => $label)
                @php $isActive = (string) request('filter', '') === (string) $key; @endphp
                <a href="{{ route('deals.index', array_filter(['filter' => $key ?: null, 'search' => request('search')])) }}"
                   class="chip {{ $isActive ? 'chip-active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>

        <form action="{{ route('deals.index') }}" method="GET" role="search" class="relative w-full md:w-80">
            @if(request('filter'))
                <input type="hidden" name="filter" value="{{ request('filter') }}">
            @endif
            <label for="deal-search" class="sr-only">Search deals</label>
            <input id="deal-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search AI tool deals…" class="input-field rounded-full py-2.5 pl-10">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-[#8b93a7]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
        </form>
    </div>

    @if(request('search'))
        <div class="mb-8 flex items-center justify-between rounded-2xl border border-line bg-white px-4 py-3 text-sm text-[#5a6275]">
            <span>Search results for <strong class="text-ink">“{{ request('search') }}”</strong> · {{ $deals->total() }} {{ Str::plural('deal', $deals->total()) }}</span>
            <a href="{{ route('deals.index', array_filter(['filter' => request('filter')])) }}" class="text-xs font-medium text-signal hover:underline">Clear search</a>
        </div>
    @endif

    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3" data-reveal-group="70">
        @forelse($deals as $deal)
            @include('deals._card', ['deal' => $deal])
        @empty
            <div class="col-span-full rounded-3xl border border-dashed border-line bg-white px-6 py-20 text-center">
                <p class="font-display text-xl font-semibold text-ink">No active deals found matching your criteria.</p>
                <p class="mt-2 text-sm text-[#5a6275]">Try clearing your filter or check back soon for new AI discounts.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-14">{{ $deals->links('vendor.pagination.custom') }}</div>

    <p class="mx-auto mt-12 max-w-2xl text-center text-xs leading-relaxed text-[#8b93a7]">
        Partner offers are checked regularly but can change without notice on the vendor's site.
        <a href="{{ route('pages.show', 'affiliate-disclosure') }}" class="underline hover:text-ink">Affiliate Disclosure</a>
    </p>
</div>
@endsection
