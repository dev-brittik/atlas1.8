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
                            <h2 class="mb-3 text-start">{{ get_phrase('Attention!') }}</h2>
                            <p class="lead mb-6 text-start">{{ get_phrase('Please confirm your password before continuing.') }}</p>

                            <form action="{{ route('password.confirm') }}" method="post" class="text-start mb-3">@csrf
                                <div class="form-floating mb-4">
                                    <input type="password" name="password" value="{{ old('password') }}" class="form-control" placeholder="password" id="password" required autofocus>
                                    <label for="password">{{ get_phrase('Password') }}</label>
                                </div>

                                <button type="submit" class="btn btn-primary rounded-pill btn-login w-100 mb-2">
                                    {{ get_phrase('Confirm') }}
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
