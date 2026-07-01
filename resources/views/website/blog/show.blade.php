@extends('layouts::website')

@section('content')
    <section class="wrapper bg-gray">
        <div class="container pt-10 pb-17 pt-md-10 pb-md-17 text-center">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 col-xl-10 offset-xl-1">
                    <h1 class="display-1 mb-3 pt-10">{{ $blog->title }}</h1>
                    <nav class="d-inline-block" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ get_phrase('Home') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <a href="{{ route('blogs') }}">{{ get_phrase('Blogs') }}</a>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>



    <section class="wrapper bg-light pb-11">
        <div class="container pb-14 pb-md-16">
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="blog single mt-n17">
                        <div class="card">
                            <figure class="card-img-top"><img src="{{ get_image($blog->thumbnail) }}" alt="{{ $blog->slug }}-thumbnail"></figure>
                            <div class="card-body">
                                <div class="classic-view">
                                    <article class="post">
                                        <div class="post-content mb-5">
                                            <h2 class="h1 mb-4">{{ $blog->title }}</h2>
                                            {!! $blog->content !!}
                                        </div>
                                    </article>
                                </div>


                                @if ($related_blogs->isNotEmpty())
                                    <hr>
                                    <h3 class="mb-6">{{ get_phrase('You Might Also Like') }}</h3>


                                    <div class="swiper-container blog grid-view mb-16 swiper-container-0" data-margin="30" data-dots="true" data-items-md="2" data-items-xs="1">
                                        <div class="swiper swiper-initialized swiper-horizontal swiper-backface-hidden">
                                            <div class="swiper-wrapper" id="swiper-wrapper-25d78939366721027" aria-live="off" style="cursor: grab; transform: translate3d(0px, 0px, 0px);">
                                                @foreach ($related_blogs as $blog)
                                                    <div class="swiper-slide" role="group" aria-label="4 / 4" style="width: 460px; margin-right: 30px;">
                                                        <article>
                                                            <figure class="overlay overlay-1 hover-scale rounded mb-5"><a href="{{ route('blogs.show', $blog->slug) }}"> <img src="{{ get_image($blog->thumbnail) }}" alt="{{ $blog->slug }}-thumbnail"><span class="bg"></span></a>
                                                                <figcaption>
                                                                    <h5 class="from-top mb-0">{{ get_phrase('Read More') }}</h5>
                                                                </figcaption>
                                                            </figure>
                                                            <div class="post-header">
                                                                <div class="post-category text-line">
                                                                    <a href="#" class="hover" rel="category">{{ $blog->category->title }}</a>
                                                                </div>
                                                                <h2 class="post-title h3 mt-1 mb-3"><a class="link-dark" href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a></h2>
                                                            </div>
                                                            <div class="post-footer">
                                                                <ul class="post-meta mb-0">
                                                                    <li class="post-date"><i class="uil uil-calendar-alt"></i><span>{{ $blog->created_at->format('d M Y') }}</span></li>
                                                                    <li class="post-comments"><a href="#"><i class="uil uil-comment"></i>2</a></li>
                                                                </ul>
                                                            </div>
                                                        </article>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                                        </div>
                                        <div class="swiper-controls">
                                            <div class="swiper-pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal"><span class="swiper-pagination-bullet swiper-pagination-bullet-active" tabindex="0" role="button" aria-label="Go to slide 1"
                                                    aria-current="true"></span><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 2"></span><span class="swiper-pagination-bullet" tabindex="0" role="button" aria-label="Go to slide 3"></span></div>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
