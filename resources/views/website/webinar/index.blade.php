@extends('layouts::website')

@section('content')
    <section class="wrapper bg-gray">
        <div class="container pt-15 pb-3 text-center">
            <div class="row">
                <div class="col-sm-10 col-md-8 col-lg-6 col-xl-6 col-xxl-5 mx-auto">
                    <h1 class="display-1 mb-3">{{ get_phrase('Webinars') }}</h1>
                    <nav class="d-inline-block" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ get_phrase('Home') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('webinars') }}">{{ get_phrase('Webinars') }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>



    <section class="wrapper bg-light pb-11">
        <div class="container pt-9 pt-md-11 pb-7 pb-md-5">
            <div class="row">
                @forelse ($webinars as $webinar)
                    <div class="col-md-4">
                        <article>
                            <div class="card webinar">

                                <figure class="card-img-top overlay overlay-1 hover-scale">
                                    <a href="{{ $webinar->link }}" class="content-thumbnail-sm" data-glightbox><img src="{{ get_image($webinar->thumbnail) }}" alt="{{ $webinar->slug }}-thumbnail"><span class="bg"></span></a>
                                    <figcaption>
                                        <div class="btn btn-circle btn-primary ripple position-absolute" style="top:50%; left: 50%; transform: translate(-50%,-50%); z-index:3;"><i class="icn-caret-right"></i></div>
                                    </figcaption>
                                </figure>

                                <div class="card-body">
                                    <div class="post-header">
                                        <h2 class="post-title h3 mt-1 mb-3">{{ $webinar->title }}</h2>
                                    </div>

                                    <div class="post-content">
                                        <p class="ellipsis-3 mb-0">{{ $webinar->description }}</p>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <div class="post-category d-flex justify-content-between mb-0">
                                        <a href="#" class="hover {{ $webinar->status == 'complete' ? 'text-green' : 'text-yellow' }}" rel="category">{{ get_phrase($webinar->status) }}</a>
                                        <p class="mb-0"><i class="uil uil-calendar-alt"></i><span>{{ date('d-M-y H:i', strtotime($webinar->publish_date)) }}</span></p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-md-8 offset-md-2">
                        <p class="text-center">{{ get_phrase('We’ll be sharing exciting sessions here shortly.') }} {{ get_phrase('Stay tuned!') }}</p>

                        <div class="card">
                            <div class="card-body p-10">
                                <figure><img class="img-fluid" src="{{ theme_path('img/illustrations/i29.png') }}" alt="illustration"></figure>
                            </div>
                        </div>
                    </div>
                @endforelse

                {{ $webinars->links('vendor.pagination.default') }}
            </div>
        </div>
    </section>
@endsection
