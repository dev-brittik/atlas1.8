@extends('layouts::app')

@section('include_links')
    @include('core.seo')

    <link rel="stylesheet" href="{{ theme_path('css/plugins.css') }}">
    <link rel="stylesheet" href="{{ theme_path('css/style.css') }}">
    <link rel="stylesheet" href="{{ theme_path('css/colors/aqua.css') }}">
    <link rel="preload" href="{{ theme_path('css/fonts/space.css') }}" as="style" onload="this.rel='stylesheet'">
    <link rel="stylesheet" href="{{ theme_path('css/custom.css') }}">
    <link rel="stylesheet" href="{{ theme_path('fonts/basier/stylesheet.css') }}">
    <link rel="stylesheet" href="{{ theme_path('fonts/new/stylesheet.css') }}">
@endsection

@section('main_content')
    <div class="content-wrapper">
        @include('website::header')
        @yield('content')
        @include('website::footer')
    </div>
@endsection

@section('include_scripts')
    <script src="{{ theme_path('js/plugins.js') }}"></script>
    <script src="{{ theme_path('js/theme.js') }}"></script>

    <script type="text/javascript">
        function support() {
            zE(function() {
                zE.activate();
            });
        }
    </script>
@endsection
