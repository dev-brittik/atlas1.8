@extends('layouts::website')

@section('content')
    <section class="wrapper overflow-hidden">
        <div class="container pt-19 pt-md-21 pb-18 pb-md-22 pb-lg-20 text-center position-relative">
            <div class="position-absolute" style="top: -15%; left: 50%; transform: translateX(-50%);" data-cue="fadeIn">
                <img src="{{ asset('assets/frontend/theme_1/img/photos/blurry.png') }}" alt="background">
            </div>
            <div class="row position-relative">
                <div class="col-md-8 col-lg-6 col-xxl-5 mx-auto position-relative">
                    <div class="card">
                        <div class="card-body p-7 p-sm-7 p-md-7 p-lg-8 p-xxl-10 text-center">
                            <h2 class="mb-3 text-start">{{ get_phrase('Thanks for signing up!') }}</h2>
                            <p class="lead mb-6 text-start">{{ get_phrase('Please verify your email by clicking the link we just sent. We’ll happily resend it.') }}</p>

                            <form method="POST" action="{{ route('logout') }}" class="mb-3">@csrf
                                <button type="submit" class="border-0 bg-transparent text-primary hover d-inline-block">
                                    {{ get_phrase('Log Out') }}
                                </button>
                            </form>

                            <form action="{{ route('verification.send') }}" method="post" class="text-start mb-3">@csrf
                                <button type="submit" class="btn btn-primary rounded-pill btn-login w-100 mb-2">
                                    {{ get_phrase('Resend Verification Email') }}
                                </button>
                            </form>


                            @if (session('status') == 'verification-link-sent')
                                <p class="mb-0">{{ get_phrase('A new verification link has been sent to your registered email address.') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
