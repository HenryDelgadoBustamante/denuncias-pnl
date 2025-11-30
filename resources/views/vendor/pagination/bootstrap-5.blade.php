{{-- 
    Vista de paginación personalizada para Bootstrap 5
    Muestra solo los números de página y flechas de navegación (anterior/siguiente)
    Sin el texto "Showing X to Y of Z results" para mantenerla limpia
--}}
@if ($paginator->hasPages())
    <nav aria-label="Paginación de resultados">
        <ul class="pagination justify-content-center mb-0">
            {{-- Botón Anterior (Previous) --}}
            @if ($paginator->onFirstPage())
                {{-- Si estamos en la primera página, el botón está deshabilitado --}}
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" aria-hidden="true">
                        <i class="bi bi-chevron-left"></i> Anterior
                    </span>
                </li>
            @else
                {{-- Si hay página anterior, mostramos el enlace activo --}}
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Página anterior">
                        <i class="bi bi-chevron-left"></i> Anterior
                    </a>
                </li>
            @endif

            {{-- Números de página --}}
            @foreach ($elements as $element)
                {{-- Separador "..." (tres puntos) cuando hay muchas páginas --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array de enlaces de página --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            {{-- Página actual: destacada y no clickeable --}}
                            <li class="page-item active" aria-current="page">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            {{-- Otras páginas: enlaces clickeables --}}
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Botón Siguiente (Next) --}}
            @if ($paginator->hasMorePages())
                {{-- Si hay más páginas, mostramos el enlace activo --}}
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Página siguiente">
                        Siguiente <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            @else
                {{-- Si estamos en la última página, el botón está deshabilitado --}}
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" aria-hidden="true">
                        Siguiente <i class="bi bi-chevron-right"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
