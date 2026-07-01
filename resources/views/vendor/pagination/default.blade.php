@if ($paginator->hasPages())
    <div class="web-ui-pagination d-flex flex-column align-items-center pt-3">
        <nav>
            <ul class="pagination ci-pagination ci-pagination-1">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                        <span class="page-link" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="6" height="12" viewBox="0 0 8.414 14.828">
                                <path id="Path_460" data-name="Path 460" d="M15,6,9,12l6,6" transform="translate(-8 -4.586)" fill="none" stroke="#797c8b" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')" class="page-link previous">
                            <svg xmlns="http://www.w3.org/2000/svg" width="6" height="12" viewBox="0 0 8.414 14.828">
                                <path id="Path_460" data-name="Path 460" d="M15,6,9,12l6,6" transform="translate(-8 -4.586)" fill="none" stroke="#797c8b" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item" aria-current="page"><span class="page-link active">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a href="{{ $url }}" class="page-link">{{ $page }}</a></li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')" class="page-link next">
                            <svg xmlns="http://www.w3.org/2000/svg" width="6" height="12" viewBox="0 0 8.414 14.828">
                                <path id="Path_462" data-name="Path 462" d="M9,6l6,6L9,18" transform="translate(-7.586 -4.586)" fill="none" stroke="#797c8b" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                        <span class="page-link" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="6" height="12" viewBox="0 0 8.414 14.828">
                                <path id="Path_462" data-name="Path 462" d="M9,6l6,6L9,18" transform="translate(-7.586 -4.586)" fill="none" stroke="#797c8b" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                        </span>
                    </li>
                @endif
            </ul>
        </nav>


        <div class="pagination-info">
            <small class="fw-semibold">{{ 'Showing' }} {{ $paginator->firstItem() }} {{ get_phrase('of') }} {{ $paginator->lastItem() }} {{ get_phrase('results') }}</small>
        </div>
    </div>
@endif
