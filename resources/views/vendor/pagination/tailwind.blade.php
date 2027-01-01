@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex items-center justify-between gap-4">
        {{-- Mobile --}}
        <div class="flex justify-between items-center flex-1 sm:hidden gap-3">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-stone-400 bg-white border border-stone-200 rounded-xl cursor-default select-none">
                    ← Précédent
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-stone-800 bg-white border border-brand-200 rounded-xl hover:bg-brand-600 hover:text-white hover:border-brand-600 transition shadow-2xs">
                    ← Précédent
                </a>
            @endif

            <span class="text-xs font-semibold text-stone-500">
                Page {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-white bg-brand-600 border border-brand-600 rounded-xl hover:bg-brand-700 transition shadow-2xs">
                    Suivant →
                </a>
            @else
                <span class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-stone-400 bg-white border border-stone-200 rounded-xl cursor-default select-none">
                    Suivant →
                </span>
            @endif
        </div>

        {{-- Desktop --}}
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm text-stone-600">
                    Affichage de
                    <span class="font-bold text-stone-900">{{ $paginator->firstItem() }}</span>
                    à
                    <span class="font-bold text-stone-900">{{ $paginator->lastItem() }}</span>
                    sur
                    <span class="font-bold text-stone-900">{{ $paginator->total() }}</span>
                    résultats
                </p>
            </div>

            <div>
                <span class="inline-flex items-center gap-1.5">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="Précédent" class="inline-flex items-center px-3.5 py-2 text-sm font-semibold text-stone-400 bg-white border border-stone-200 rounded-xl cursor-default">
                            ← Précédent
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Précédent" class="inline-flex items-center px-3.5 py-2 text-sm font-semibold text-stone-700 bg-white border border-stone-200 rounded-xl hover:bg-brand-50 hover:text-brand-600 hover:border-brand-300 transition">
                            ← Précédent
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span aria-disabled="true" class="inline-flex items-center px-3 py-2 text-sm font-semibold text-stone-400">
                                {{ $element }}
                            </span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page" class="inline-flex items-center justify-center min-w-[40px] px-3.5 py-2 text-sm font-bold text-white bg-brand-600 border border-brand-600 rounded-xl shadow-xs">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" aria-label="Aller à la page {{ $page }}" class="inline-flex items-center justify-center min-w-[40px] px-3.5 py-2 text-sm font-semibold text-stone-700 bg-white border border-stone-200 rounded-xl hover:bg-brand-50 hover:text-brand-600 hover:border-brand-300 transition">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Suivant" class="inline-flex items-center px-3.5 py-2 text-sm font-semibold text-stone-700 bg-white border border-stone-200 rounded-xl hover:bg-brand-50 hover:text-brand-600 hover:border-brand-300 transition">
                            Suivant →
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="Suivant" class="inline-flex items-center px-3.5 py-2 text-sm font-semibold text-stone-400 bg-white border border-stone-200 rounded-xl cursor-default">
                            Suivant →
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
