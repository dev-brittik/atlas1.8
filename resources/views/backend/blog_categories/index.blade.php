@extends('layouts::backend')
@push('title', get_phrase('Blog Categories'))

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title">{{ get_phrase('Blog Categories') }}</h4>

                <button type="button" class="btn ol-btn-outline-secondary" data-modal="modal" data-url="{{ route('blog.categories.create') }}" data-title="{{ get_phrase('Add Category') }}">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Add Category') }}</span>
                </button>
            </div>
        </div>
    </div>


    <div class="row">
        <x-pagination :reference="$categories" />

        <div class="row">
            @if ($categories->isNotEmpty())
                @foreach ($categories as $category)
                    <div class="col-sm-6 col-md-4 col-xl-3">
                        <div class="ol-card card-hover">
                            <div class="ol-card-body px-20px py-3 d-flex justify-content-between">
                                <div>
                                    <p class="title card-title-hover">{{ $category->title }}</p>
                                    <p class="sub-title text-12px mt-2">{{ get_phrase('Total number of blog') }} {{ $category->blogs->count() }}</p>
                                </div>

                                <div class="dropdown ol-icon-dropdown">
                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" fdprocessedid="ir0g78">
                                        <span class="fi-rr-menu-dots-vertical"></span>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <button type="button" class="dropdown-item" data-modal="modal" data-url="{{ route('blog.categories.edit', $category->id) }}" data-title="{{ get_phrase('Edit Category') }}">
                                                <span>{{ get_phrase('Edit') }}</span>
                                            </button>
                                        </li>

                                        <li>
                                            <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('blog.categories.delete', $category->id) }}">
                                                {{ get_phrase('Delete') }}
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="d-flex justify-content-between align-items-center p-3">
                    <p class="admin-tInfo">
                        {{ get_phrase('Showing') . ' ' . count($categories) . ' ' . get_phrase('of') . ' ' . $categories->total() . ' ' . get_phrase('data') }}
                    </p>
                    {{ $categories->links() }}
                </div>
            @else
                @include('core.no_data')
            @endif
        </div>
    </div>
@endsection
