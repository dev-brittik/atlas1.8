@extends('layouts::backend')
@push('title', get_phrase('Webinars'))

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title">{{ get_phrase('Webinars') }}</h4>

                <button type="button" class="btn ol-btn-outline-secondary" data-modal="modal" data-url="{{ route('manage.webinars.create') }}" data-title="{{ get_phrase('Create Webinar') }}">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Add Webinar') }}</span>
                </button>
            </div>
        </div>
    </div>


    <div class="row">
        <x-pagination :reference="$webinars" :info="true" />

        <div class="row mt-3">
            @if ($webinars->isNotEmpty())
                @foreach ($webinars as $webinar)
                    <div class="col-md-4 col-xl-3 mb-3">
                        <div class="ol-card card-hover overflow-hidden webinar">
                            <div class="ol-card-header">
                                <div class="thumbnail">
                                    <img src="{{ get_image($webinar->thumbnail) }}" class="card-img-top" alt="{{ $webinar->title }}">
                                </div>
                            </div>

                            <div class="ol-card-body px-3 pt-3 d-flex justify-content-between">
                                <div class="d-flex gap-2">
                                    <p class="title card-title-hover">
                                        <span class="d-block">{{ $webinar->title }}</span>
                                    </p>
                                </div>

                                <div class="dropdown ol-icon-dropdown">
                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" fdprocessedid="ir0g78">
                                        <span class="fi-rr-menu-dots-vertical"></span>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <button type="button" data-modal="modal" data-url="{{ route('manage.webinars.edit', $webinar->id) }}" data-title="{{ get_phrase('Edit Webinar') }}" class="dropdown-item">
                                                <span>{{ get_phrase('Edit') }}</span>
                                            </button>
                                        </li>

                                        <li>
                                            <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('manage.webinars.delete', $webinar->id) }}">
                                                {{ get_phrase('Delete') }}
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <hr>
                            <div class="ol-card-footer d-flex justify-content-between align-items-center px-3 pb-3">
                                <p class="fw-600 fs-12px">
                                    {{ get_phrase('Publish') }} :

                                    <span class="fw-500 fs-12px">{{ $webinar->created_at->format('d-M-y') }}</span>
                                </p>

                                @if ($webinar->status == 'private')
                                    <span class="badge bg-secondary">{{ $webinar->status }}</span>
                                @elseif($webinar->status == 'upcoming')
                                    <span class="badge bg-warning">{{ $webinar->status }}</span>
                                @elseif($webinar->status == 'completed')
                                    <span class="badge bg-success">{{ $webinar->status }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="d-flex justify-content-between align-items-center p-3 pt-0">
                    <p class="admin-tInfo">
                        {{ get_phrase('Showing') . ' ' . count($webinars) . ' ' . get_phrase('of') . ' ' . $webinars->total() . ' ' . get_phrase('data') }}
                    </p>
                    {{ $webinars->links() }}
                </div>
            @else
                @include('core.no_data')
            @endif
        </div>
    </div>
@endsection
