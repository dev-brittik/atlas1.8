@extends('layouts::website')

@section('content')
    <section class="wrapper bg-light">
        <div class="container pt-15 pt-md-17 pb-14 pb-md-16">
            <div class="row">
                <div class="col-lg-9 col-xl-8 mx-auto">
                    <figure class="mb-10"><img class="img-fluid" src="{{ theme_path('img/illustrations/404.png') }}" alt="404"></figure>
                </div>
                <div class="col-lg-8 col-xl-7 col-xxl-6 mx-auto text-center">
                    <h1 class="mb-3">{{ get_phrase('Oops! Page Not Found.') }}</h1>
                    <p class="lead mb-7 px-md-12 px-lg-5 px-xl-7">
                        {{ get_phrase('The page you\'re looking for doesn\'t exist. Please try a different page or click the button below to return to the homepage.') }}
                    </p>

                    <a href="{{ route('home') }}" class="btn btn-primary rounded-pill">{{ get_phrase('Go to Homepage') }}</a>
                </div>
            </div>
        </div>
    </section>
@endsection
