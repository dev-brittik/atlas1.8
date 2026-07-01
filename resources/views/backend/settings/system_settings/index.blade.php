@extends('layouts::backend')
@push('title', get_phrase('System Settings'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container py-4">
                <h4 class="section-title">{{ get_phrase('System Settings') }}</h4>
            </div>
        </div>
    </div>


    <div class="row">
        @include('backend::settings.system_settings.system_info')
        @include('backend::settings.system_settings.smtp')
        @include('backend::settings.system_settings.social_media')
        @include('backend::settings.system_settings.logo')
    </div>
@endsection
