@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-4 text-sm font-semibold" aria-label="Paginación">
        @if ($paginator->onFirstPage())
            <span class="titulo px-4 py-2 border-2 border-borde text-[#5c5c5c]">Anterior</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               class="titulo px-4 py-2 border-2 border-marca text-marca hover:bg-marca hover:text-sobre-marca transition">Anterior</a>
        @endif

        <span class="text-suave">Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               class="titulo px-4 py-2 border-2 border-marca text-marca hover:bg-marca hover:text-sobre-marca transition">Siguiente</a>
        @else
            <span class="titulo px-4 py-2 border-2 border-borde text-[#5c5c5c]">Siguiente</span>
        @endif
    </nav>
@endif
