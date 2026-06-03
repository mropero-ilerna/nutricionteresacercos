@if ($paginator->hasPages())
    <nav class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6" role="navigation" aria-label="Pagination">
        {{-- Info de resultados --}}
        <div class="hidden sm:block">
            <p class="text-sm text-gray-600">
                Mostrando <span class="font-medium text-gray-900">{{ $paginator->firstItem() }}</span> a <span class="font-medium text-gray-900">{{ $paginator->lastItem() }}</span> de <span class="font-medium text-gray-900">{{ $paginator->total() }}</span> resultados
            </p>
        </div>

        <div class="flex flex-1 justify-between sm:justify-end gap-1">
            {{-- Botón Anterior --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-sm font-medium text-gray-400 cursor-not-allowed">← Anterior</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:border-brand-green focus:outline-none focus:ring-2 focus:ring-brand-green/50 transition">← Anterior</a>
            @endif

            {{-- Números de página --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-500">...</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex items-center rounded-lg border border-brand-blue bg-brand-blue/10 px-3 py-1.5 text-sm font-semibold text-brand-blue shadow-sm">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:border-brand-green focus:outline-none focus:ring-2 focus:ring-brand-green/50 transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Botón Siguiente --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:border-brand-green focus:outline-none focus:ring-2 focus:ring-brand-green/50 transition">Siguiente →</a>
            @else
                <span class="inline-flex items-center rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-sm font-medium text-gray-400 cursor-not-allowed">Siguiente →</span>
            @endif
        </div>
    </nav>
@endif