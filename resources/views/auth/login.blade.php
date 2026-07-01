@extends('layouts::website')

@section('content')
    <section class="wrapper overflow-hidden">
        <div class="container pt-16 pt-md-18 pb-16 pb-md-18 text-center position-relative">
            <div class="position-absolute" style="top: -15%; left: 50%; transform: translateX(-50%);" data-cue="fadeIn">
                <img src="{{ asset('assets/frontend/theme_1/img/photos/blurry.png') }}" alt="background">
            </div>
            <div class="row position-relative">
                <div class="col-md-8 col-lg-6 col-xxl-5 mx-auto position-relative">
                    <div class="card">
                        <div class="card-body p-7 p-sm-7 p-md-7 p-lg-8 p-xxl-10 text-center">
                            <h2 class="mb-3 text-start">{{ get_phrase('Welcome to') }} {{ config('app.name') }}</h2>
                            <p class="lead mb-6 text-start">{{ get_phrase('Fill your email and password to sign in.') }}</p>

                            <form action="{{ route('login') }}" method="post" class="text-start mb-3">@csrf
                                <div class="form-floating mb-4">
                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email" id="email" required>
                                    <label for="email">{{ get_phrase('Email') }}</label>
                                </div>

                                <div class="form-floating password-field mb-4">
                                    <input type="password" name="password" class="form-control" placeholder="Password" id="password" required>
                                    <span class="password-toggle"><i class="uil uil-eye"></i></span>
                                    <label for="password">{{ get_phrase('Password') }}</label>
                                </div>

                                <button type="submit" class="btn btn-primary rounded-pill btn-login w-100 mb-2">{{ get_phrase('Login') }}</button>
                            </form>

                            <p class="mb-1"><a href="{{ route('password.request') }}" class="hover">{{ get_phrase('Forgot Password') }}?</a></p>
                            <p class="mb-0">{{ get_phrase('Don\'t have an account') }} ? <a href="{{ route('register') }}" class="hover">{{ get_phrase('Register') }}</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
