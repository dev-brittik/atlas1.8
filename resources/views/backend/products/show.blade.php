@extends('layouts::backend')
@push('title', get_phrase('Documentation') . ' ' . $product->title)

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title d-flex align-items-center gap-3">
                    <a class="btn ol-btn-outline-secondary" href="{{ route('manage.products') }}">
                        <i class="fi fi-rr-arrow-left"></i>
                        {{ get_phrase('Back') }}
                    </a>
                    {{ get_phrase('Documentation') }} {{ $product->title }}
                </h4>
                
                <div class="d-flex gap-3">
                    <button type="button" class="btn ol-btn-outline-secondary" data-modal="modal" data-url="{{ route('topics.sort', ['product_id' => $product->id]) }}" data-title="{{ get_phrase('Sort Topics') }}" data-size="modal-lg">
                        <span class="fi fi-rr-apps-sort"></span>
                        <span>{{ get_phrase('Sort Topics') }}</span>
                    </button>

                    <button type="button" class="btn ol-btn-outline-secondary" data-modal="modal" data-url="{{ route('topics.create', ['product' => $product->slug]) }}" data-title="{{ get_phrase('Add Topic') }}">
                        <span class="fi-rr-plus"></span>
                        <span>{{ get_phrase('Add Topic') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5 p-3">

            <div class="row masonry-layout" data-sizer=".layout-sizer" data-item=".col-md-4">
                <div class="layout-sizer col-md-4"></div>
                
                @forelse ($product->topics as $topic)
                    <div class="col-md-4">

                        <div class="card mb-3">
                            <div class="card-header bg-white d-flex justify-content-between">
                                <p class="fw-600">{{ $topic->title }}</p>


                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent">
                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="fi-rr-menu-dots-vertical"></span>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <button type="button" class="dropdown-item" data-modal="modal" data-url="{{ route('topics.edit', $topic->id) }}" data-title="{{ get_phrase('Edit Topic') }}">
                                                {{ get_phrase('Edit') }}
                                            </button>
                                        </li>

                                        <li>
                                            <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('topics.delete', $topic->id) }}">
                                                {{ get_phrase('Delete') }}
                                            </button>
                                        </li>

                                        <li>
                                            <button type="button" class="dropdown-item" data-modal="modal" data-url="{{ route('articles.create', ['topic' => $topic->slug, 'product' => $product->id]) }}" data-title="{{ get_phrase('Add Article') }}">
                                                {{ get_phrase('Add Article') }}
                                            </button>
                                        </li>
                                        
                                        <li>
                                            <button type="button" class="dropdown-item" data-modal="modal" data-url="{{ route('articles.sort', ['topic_id' => $topic->id]) }}" data-title="{{ get_phrase('Sort Articles') }}">
                                                {{ get_phrase('Sort Articles') }}
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="card-body">

                                @if ($topic->articles->isNotEmpty())
                                    @foreach ($topic->articles as $article)
                                        <div class="d-flex justify-content-between py-2 {{ $loop->last ? '' : 'border-bottom' }}">
                                            <a href="{{ route('articles.show', [$article->slug, 'product' => $product->slug]) }}">{{ $loop->iteration }}. {{ $article->title }}</a>

                                            <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent">
                                                <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <span class="fi-rr-menu-dots-vertical"></span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a href="{{ route('articles.show', [$article->slug, 'product' => $product->slug]) }}" class="dropdown-item">
                                                            {{ get_phrase('View') }}
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <button type="button" class="dropdown-item" data-modal="modal" data-url="{{ route('articles.edit', [$article->id, 'product' => $product->id]) }}" data-title="{{ get_phrase('Edit Article') }}">
                                                            {{ get_phrase('Edit') }}
                                                        </button>
                                                    </li>

                                                    <li>
                                                        <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('articles.delete', $article->id) }}">
                                                            {{ get_phrase('Delete') }}
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p>{{ get_phrase('No article found') }}</p>
                                @endif
                            </div>
                        </div>

                    </div>
                @empty
                    @include('core.no_data')
                @endforelse
            </div>

        </div>
    </div>
@endsection
