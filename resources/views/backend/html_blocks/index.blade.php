@extends('layouts::backend')
@push('title', get_phrase('HTML Blocks'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title">{{ get_phrase('Html Blocks') }}</h4>

                <button type="button" class="btn ol-btn-outline-secondary" data-modal="modal" data-url="{{ route('html.blocks.create') }}" data-title="{{ get_phrase('Add Html Block') }}">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Add Html Block') }}</span>
                </button>
            </div>
        </div>
    </div>



    <div class="row">
        <x-pagination :reference="$html_blocks" :info="true" />
    </div>

    @if ($html_blocks->isNotEmpty())
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 row-cols-lg-3 mt-3">
            @foreach ($html_blocks as $html_block)
                <div class="mb-4">
                    <div class="ol-card category-card html-block-card radious-10px">
                        <div class="thumbnail">
                            <img src="{{ get_image($html_block->thumbnail) }}" class="card-img-top" alt="{{ $html_block->title }}">
                        </div>

                        <h6 class="title fs-14px mb-12px px-3 pt-3">{{ $html_block->title }}</h6>


                        <div class="dropdown ol-icon-dropdown position-absolute end-0 p-2">
                            <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" fdprocessedid="ir0g78">
                                <span class="fi-rr-menu-dots-vertical"></span>
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <button type="button" data-modal="modal" class="dropdown-item" data-url="{{ route('html.blocks.edit', $html_block->id) }}">
                                        <span>{{ get_phrase('Edit') }}</span>
                                    </button>
                                </li>

                                <li>
                                    <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('html.blocks.delete', $html_block->id) }}">
                                        {{ get_phrase('Delete') }}
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>



        <div class="d-flex justify-content-between align-items-center p-3 pt-0">
            <p class="admin-tInfo">
                {{ get_phrase('Showing') . ' ' . count($html_blocks) . ' ' . get_phrase('of') . ' ' . $html_blocks->total() . ' ' . get_phrase('data') }}
            </p>
            {{ $html_blocks->links() }}
        </div>
    @else
        @include('core.no_data')
    @endif

@endsection
