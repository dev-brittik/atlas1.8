@extends('layouts::app')


@section('include_links')
    <title>@stack('title') | {{ config('app.name') }}</title>

    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend/css/custom.css') }}">
@endsection

@section('main_content')
    <div class="ol-sidebar">
        @include('backend::sidebar')
    </div>

    <div class="ol-sidebar-content">
        @include('backend::header')

        <div class="ol-body-content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>

    </div>
@endsection

@section('include_scripts')
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/summernote/summernote-lite.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/tinyeditor/tinymce.min.js') }}" referrerpolicy="origin"></script>
    <script src="{{ asset('assets/vendor/icon-picker/fontawesome-iconpicker.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/jquery-form/package/dist/jquery.form.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/jquery-ui/package/dist/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/tagify-master/dist/tagify.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/select2/package/dist/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/daterangepicker/package/moment.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/daterangepicker/package/daterangepicker.js') }}"></script>
    <script src="{{ asset('assets/vendor/html2pdf/html2pdf.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/isotope/dist/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/backend/js/script.js') }}"></script>

    {{-- <script type="text/javascript">
        function support() {
            zE(function() {
                zE.activate();
            });
        }
    </script> --}}
@endsection
