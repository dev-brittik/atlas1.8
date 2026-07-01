@extends('layouts::backend')
@push('title', get_phrase('Website Settings'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container py-4">
                <h4 class="section-title">{{ get_phrase('Website Settings') }}</h4>
            </div>
        </div>
    </div>


    <div class="row">
        @include('backend::settings.website_settings.policy')
    </div>
@endsection
