@extends('layouts::website')

@section('content')
    <section class="wrapper bg-gray">
        <div class="container pt-15 pb-3 text-center">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 col-xl-10 offset-xl-1">
                    <h1 class="display-1 mb-3">{{ $case_study->title }}</h1>
                    <nav class="d-inline-block" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ get_phrase('Home') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ get_phrase('Case Study') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>


    <section class="wrapper bg-light wrapper-border pb-11 mt-3">
        <div class="container pb-14 pb-md-16">
            <article>
                <div class="post-slider mb-8 mb-md-12">
                    <div class="swiper-container dots-over" data-margin="5" data-dots="true" data-nav="true" data-autoheight="true">
                        <div class="swiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide rounded">
                                    <img src="{{ get_image($case_study->thumbnail) }}" alt="{{ $case_study->slug }}" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-10 offset-lg-1">
                        <div class="row gx-0">
                            <div class="col-md-9 text-justify">
                                <h2 class="display-6 mb-4">{{ get_phrase('Description') }}</h2>
                                <p>{{ $case_study->description }}</p>

                                <h2 class="display-6 mt-7">{{ get_phrase('About Project') }}</h2>
                                <p>{!! $case_study->content !!}</p>
                            </div>
                            <div class="col-md-2 ms-auto">
                                <ul class="list-unstyled">
                                    <li>
                                        <h5 class="mb-1">{{ get_phrase('Date') }}</h5>
                                        <p>{{ $case_study->created_at->format('d M Y') }}</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection
