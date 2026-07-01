@extends('layouts::website')

@section('content')
    <section class="wrapper bg-gray">
        <div class="container pt-15 pb-3 text-center">
            <div class="row">
                <div class="col-sm-10 col-md-8 col-lg-6 col-xl-6 col-xxl-5 mx-auto">
                    <h1 class="display-1 mb-3">{{ get_phrase('Documentation') }}</h1>
                    <nav class="d-inline-block" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ get_phrase('Home') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('documentations') }}">{{ get_phrase('Documentation') }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>


    <section class="wrapper bg-light pb-11">
        <div class="container pt-9 pt-md-11 pb-7 pb-md-5">

            <div class="row">

                @forelse ($products as $product)
                    <div class="col-md-4 py-3">
                        <a href="{{ route('documentations.show', $product->slug) }}">
                            <article>
                                <div class="card">
                                    <figure class="card-img-top overlay overlay-1 hover-scale content-thumbnail-sm">
                                        <img src="{{ get_image("documentation/{$product->slug}.png") }}" alt="{{ $product->slug }}-thumbnail">
                                        <span class="bg"></span>

                                        <figcaption>
                                            <h5 class="from-top mb-0">{{ get_phrase('Go to docs') }}</h5>
                                        </figcaption>
                                    </figure>


                                    <div class="card-body p-5">
                                        <div class="post-header">
                                            <h2 class="post-title h3 text-center">{{ $product->title }}</h2>
                                        </div>

                                        <ul class="post-meta d-flex justify-content-center gap-4 mb-0">
                                            <li class="post-comments">
                                                <span>{{ get_phrase('Topics:') }}</span>
                                                <span>{{ $product->topics->count() }}</span>
                                            </li>

                                            <li class="post-comments">
                                                <span>{{ get_phrase('Articles:') }}</span>
                                                <span>{{ $product->articles->count() }}</span>
                                            </li>
                                        </ul>

                                    </div>
                                </div>
                            </article>
                        </a>
                    </div>
                @empty
                    @include('website::no_data')
                @endforelse

                {{ $products->links('vendor.pagination.default') }}
            </div>
        </div>

    </section>
@endsection
