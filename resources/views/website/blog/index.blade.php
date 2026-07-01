@extends('layouts::website')

@section('content')
    <section class="wrapper bg-gray">
        <div class="container pt-15 pb-3 text-center">
            <div class="row">
                <div class="col-sm-10 col-md-8 col-lg-6 col-xl-6 col-xxl-5 mx-auto">
                    <h1 class="display-1 mb-3">{{ get_phrase('Blogs') }}</h1>
                    <nav class="d-inline-block" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ get_phrase('Home') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('blogs') }}">{{ get_phrase('Blogs') }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>


    <section class="wrapper bg-light pb-11">
        <div class="container pt-9 pt-md-11 pb-7 pb-md-5">

            <div class="row">

                @forelse ($blogs as $blog)
                    <div class="col-md-4 py-3">
                        <article>
                            <div class="card">

                                <figure class="card-img-top overlay overlay-1 hover-scale">
                                    <a href="{{ route('blogs.show', $blog->slug) }}" class="content-thumbnail-sm">
                                        <img src="{{ get_image($blog->thumbnail) }}" alt="{{ $blog->slug }}-thumbnail">
                                        <span class="bg"></span>
                                    </a>

                                    <figcaption>
                                        <h5 class="from-top mb-0">{{ get_phrase('Read More') }}</h5>
                                    </figcaption>
                                </figure>


                                <div class="card-body">
                                    <div class="post-header">
                                        <div class="post-category text-line">
                                            <p class="post-category text-primary mb-0">{{ $blog->category->title }}</p>
                                        </div>
                                        <h2 class="post-title h3 mt-1 mb-3"><a class="link-dark" href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a></h2>
                                    </div>
                                    <div class="post-content">
                                        <p class="ellipsis-3">{{ $blog->short_description }}</p>
                                        <a href="{{ route('blogs.show', $blog->slug) }}" class="more hover link-purple">{{ get_phrase('Read More') }}</a>
                                    </div>
                                </div>


                                <div class="card-footer">
                                    <ul class="post-meta d-flex mb-0">
                                        <li class="post-date"><i class="uil uil-calendar-alt"></i><span>{{ $blog->created_at->format('d M Y') }}</span></li>
                                        <li class="post-comments"><a href="#"><i class="uil uil-comment"></i>0</a></li>
                                        <li class="post-likes ms-auto"><a href="#"><i class="uil uil-heart-alt"></i>0</a></li>
                                    </ul>
                                </div>
                            </div>
                        </article>
                    </div>

                @empty
                    @include('website::no_data')
                @endforelse

                {{ $blogs->links('vendor.pagination.default') }}
            </div>
        </div>

    </section>
@endsection
