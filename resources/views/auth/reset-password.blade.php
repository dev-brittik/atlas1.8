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
                            <h2 class="mb-3 text-start">{{ get_phrase('Reset Your Password') }}</h2>
                            <p class="lead mb-6 text-start">{{ get_phrase('Create a new password to access your account.') }}</p>

                            <form action="{{ route('password.store') }}" method="post" class="text-start mb-3">@csrf
                                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                                <div class="form-floating mb-4">
                                    <input type="email" name="email" value="{{ old('email', $request->email) }}" class="form-control" placeholder="Email" id="email" required>
                                    <label for="email">{{ get_phrase('Email') }}</label>
                                </div>

                                <div class="form-floating password-field mb-4">
                                    <input type="password" name="password" class="form-control" placeholder="Password" id="password" required autocomplete="new-password">
                                    <span class="password-toggle"><i class="uil uil-eye"></i></span>
                                    <label for="password">{{ get_phrase('Password') }}</label>
                                </div>

                                <div class="form-floating password-field mb-4">
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" id="password_confirmation" required autocomplete="new-password">
                                    <span class="password-toggle"><i class="uil uil-eye"></i></span>
                                    <label for="password_confirmation">{{ get_phrase('Confirm Password') }}</label>
                                </div>

                                <button type="submit" class="btn btn-primary rounded-pill btn-login w-100 mb-2">{{ get_phrase('Reset Password') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
