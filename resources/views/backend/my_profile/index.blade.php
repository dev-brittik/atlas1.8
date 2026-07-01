@extends('layouts::backend')
@push('title', get_phrase('My Profile'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container py-4">
                <h4 class="section-title">{{ get_phrase('My Profile') }}</h4>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-md-7">
            <div class="ol-card mb-5">
                <div class="ol-card-body p-3">
                    <h4 class="title text-14px mb-3">{{ get_phrase('User Information') }}</h4>

                    <form action="{{ route('my.profile.update') }}" method="post" enctype="multipart/form-data">@csrf
                        <div class="mb-3">
                            <label class="form-label required" for="name">{{ get_phrase('Name') }}</label>
                            <input type="text" name="name" value="{{ $auth->name }}" class="form-control" id="name" required>
                        </div>


                        <div class="mb-3">
                            <label class="form-label required" for="email">{{ get_phrase('Email') }}</label>
                            <input type="email" name="email" value="{{ $auth->email }}" class="form-control" id="email" required>
                        </div>


                        <div class="mb-3">
                            <label class="form-label" for="phone">{{ get_phrase('Phone') }}</label>
                            <input type="text" name="phone" value="{{ $auth->phone }}" class="form-control" id="phone">
                        </div>


                        <div class="mb-3">
                            <label class="form-label" for="address">{{ get_phrase('Address') }}</label>
                            <input type="text" name="address" value="{{ $auth->address }}" class="form-control" id="address">
                        </div>


                        <div class="mb-3">
                            <label class="form-label" for="about">{{ get_phrase('About') }}</label>
                            <textarea name="about" class="form-control" id="about">{{ $auth->about }}</textarea>
                        </div>


                        <div class="d-flex gap-3 mb-3">
                            <img class="img-fluid rounded-circle image-45" width="40" height="40" src="{{ get_image($auth->photo) }}" />
                            <input type="file" name="photo" class="form-control" id="photo">
                        </div>



                        <div class="d-flex justify-content-end align-items-end">
                            <button type="submit" class="btn ol-btn-outline-secondary">
                                <span>{{ get_phrase('Save') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="ol-card mb-5">
                <div class="ol-card-body p-3">
                    <h4 class="title text-14px mb-3">{{ get_phrase('Change Password') }}</h4>

                    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                        @method('PUT')
                        @csrf
                        <div class="mb-3">
                            <label class="form-label required" for="current_password">{{ get_phrase('Current Password') }}</label>
                            <input type="password" name="current_password" class="form-control" id="current_password" required>
                        </div>


                        <div class="mb-3">
                            <label class="form-label required" for="new_password">{{ get_phrase('New Password') }}</label>
                            <input type="password" name="password" class="form-control" id="new_password" required>
                        </div>


                        <div class="mb-3">
                            <label class="form-label required" for="confirm_password">{{ get_phrase('Confirm Password') }}</label>
                            <input type="password" name="password_confirmation" class="form-control" id="confirm_password" required>
                        </div>


                        <div class="d-flex justify-content-end align-items-end">
                            <button type="submit" class="btn ol-btn-outline-secondary">
                                <span>{{ get_phrase('Update Password') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $('input[type="password"]').on('focus blur', function(e) {
                $(this).attr('type', e.type === 'focus' ? 'text' : 'password');
            });
        });
    </script>
@endpush
