@if ($paginator->total() > 0)
    <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-center">
        <div class="inline-flex flex-col items-center">
            {{-- Summary Text --}}
            <p class="mb-4 font-mono text-[11px] uppercase tracking-[0.12em] text-[#8b93a7]">
                Showing
                <span class="text-ink">{{ $paginator->firstItem() ?? 0 }}</span>
                to
                <span class="text-ink">{{ $paginator->lastItem() ?? 0 }}</span>
                of
                <span class="text-ink">{{ $paginator->total() }}</span>
                results
            </p>

            {{-- Page Buttons Row --}}
            <div class="flex items-center justify-center gap-1.5">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Previous"
                          class="grid size-10 place-items-center rounded-xl border border-line bg-white text-sm text-[#c2c7d2] select-none">
                        &lsaquo;
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous"
                       class="grid size-10 place-items-center rounded-xl border border-line bg-white text-sm text-ink transition hover:-translate-y-0.5 hover:border-[#c7cbff] hover:text-signal select-none">
                        &lsaquo;
                    </a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span aria-disabled="true"
                              class="grid size-10 place-items-center text-xs text-[#8b93a7] select-none">
                            {{ $element }}
                        </span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page"
                                      class="grid size-10 place-items-center rounded-xl bg-ink font-mono text-xs text-white shadow-[0_10px_24px_-12px_rgba(91,91,247,0.9)] select-none">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Go to page {{ $page }}"
                                   class="grid size-10 place-items-center rounded-xl border border-line bg-white font-mono text-xs text-ink transition hover:-translate-y-0.5 hover:border-[#c7cbff] hover:text-signal select-none">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next"
                       class="grid size-10 place-items-center rounded-xl border border-line bg-white text-sm text-ink transition hover:-translate-y-0.5 hover:border-[#c7cbff] hover:text-signal select-none">
                        &rsaquo;
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Next"
                          class="grid size-10 place-items-center rounded-xl border border-line bg-white text-sm text-[#c2c7d2] select-none">
                        &rsaquo;
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
