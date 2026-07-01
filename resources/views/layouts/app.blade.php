<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests" />

    {{-- @include('core.fb-og')
    @include('core.fb-pixel')
    @include('core.twitter-og')
    @include('core.google_analytics')
    @include('core.google_ads')
    @include('core.traffic_conversion')
    @include('core.google_tag_manager') --}}

    <link rel="shortcut icon" href="{{ get_image(get_settings('favicon')) }}" type="image/x-icon" />
    <link rel="apple-touch-icon" href="{{ get_image(get_settings('favicon')) }}">


    <!-- FlatIcons -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/flaticon/css/all/all.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/flaticon/css/bold/all.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/flaticon/css/brands/all.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/flaticon/css/regular/all.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/flaticon/css/solid/all.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/flaticon/css/thin/rounded.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/flaticon/css/thin/straight.css') }}">


    <!-- Css Files -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/summernote/summernote-lite.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/select2/package/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/tagify-master/dist/tagify.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/font-awesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/icon-picker/fontawesome-iconpicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/daterangepicker/package/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/chosen/chosen.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/owl-carousel/dist/assets/owl.carousel.min.css') }}">

    @yield('include_links')
    @stack('css')

    <!--<script src="https://www.google.com/recaptcha/api.js"></script>-->
</head>

<body class="bg-soft-primary">

    @yield('main_content')

    <script src="{{ asset('assets/vendor/jquery/package/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/chosen/chosen.jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/owl-carousel/dist/owl.carousel.min.js') }}"></script>

    @yield('include_scripts')

    @include('core.init-js')
    @include('core.scripts')

    @include('core.toastr')
    @include('core.modal')
    @include('core.popup')
    {{-- @include('core.zendesk') --}}

    @stack('js')
</body>

</html>
