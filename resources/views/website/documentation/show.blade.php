@extends('layouts::website')

@section('content')
    <section class="wrapper bg-light">
        <div class="container pb-14 py-md-16 py-lg-17">
            <div class="row justify-content-center counter-wrapper gy-6">
                <aside class="col-lg-2 col-xl-2 sidebar sticky-sidebar mt-md-0 pb-16 d-none d-lg-block t-100 px-1" id="doc-left-sidebar">

                    <div class="d-lg-none d-flex justify-content-between">
                        <p>{{ get_phrase('Articles') }}</p>
                        <button type="button" class="bg-transparent border-0 d-inline-flex btn-close" id="hide-articles"></button>
                    </div>

                    @foreach ($product->topics as $topic)
                        <div class="widget">
                            <h6 class="widget-title fs-17 mb-2">{{ $topic->title }}</h6>

                            <nav id="sidebar-nav">
                                <ul class="list-unstyled fs-sm lh-sm text-reset">
                                    @foreach ($topic->articles as $article)
                                        <li><a class="@if ($article->slug == request()->route()->parameter('article')) active @endif" href="{{ route('documentations.show', [$product->slug, $article->slug]) }}">{{ $article->title }}</a></li>
                                    @endforeach
                                </ul>
                            </nav>
                        </div>
                    @endforeach
                </aside>

                <aside class="col-lg-2 col-xl-2 order-lg-3 order-xl-3 sidebar sticky-sidebar mt-md-0 pb-16 d-none d-lg-block t-100">
                    <div class="widget">

                        <a class="d-inline-flex align-items-center gap-1 hover mb-3 fs-14" href="{{ route('documentations') }}">
                            <i class="fi fi-rr-arrow-left d-inline-flex"></i>
                            {{ get_phrase('Back to docs') }}
                        </a>

                        <h6 class="widget-title fs-17 mb-2">{{ get_phrase('On this page') }}</h6>
                        <nav id="sidebar-nav">
                            <ul class="list-unstyled fs-sm lh-sm text-reset" id="content-headings">
                                @forelse ($headings as $heading)
                                    <li><a class="nav-link scroll" href="{{ $heading['id'] }}">{{ $heading['text'] }}</a></li>
                                @empty
                                    <li>{{ get_phrase('No headings') }}</li>
                                @endforelse
                            </ul>
                        </nav>
                    </div>
                </aside>


                <div class="col-lg-8 col-xl-8 order-lg-2 mt-0">

                    <div class="d-flex justify-content-end d-lg-none">
                        <button type="button" class="bg-transparent border-0 fs-14 text-aqua" id="toggle-articles">
                            {{ get_phrase('Show Articles') }}
                        </button>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h3 class="mb-5"># {{ $selected_article->title }}</h3>

                            <div class="articles">
                                <style type="text/css">
                                    .articles img {
                                        width: 100% !important;
                                        border: 5px solid #ddd;
                                        border-radius: 8px;
                                    }
                                </style>
                                @if ($selected_article->content)
                                    {!! str_replace('../public', url('/public/'), $selected_article->loadContent()) !!}
                                @else
                                    <p>{{ get_phrase('We\'re working on this content. Check back soon!') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $('#content-headings li').on('click', function() {
                $('#content-headings li a').removeClass('active')
                $(this).find('a').addClass('active');
            });

            $('#toggle-articles').on('click', function() {
                const sidebar = $('#doc-left-sidebar');
                sidebar.toggleClass('show-sidebar');

                const isVisible = sidebar.hasClass('show-sidebar');
                $(this).text(isVisible ? "{{ get_phrase('Hide Articles') }}" : "{{ get_phrase('Show Articles') }}");
            });

            $('#hide-articles').on('click', function() {
                const sidebar = $('#doc-left-sidebar');
                sidebar.removeClass('show-sidebar');

                $('#toggle-articles').text("{{ get_phrase('Show Articles') }}");
            });

            $(document).on('click', function(e) {
                if (
                    !$(e.target).closest('#doc-left-sidebar').length &&
                    !$(e.target).is('#toggle-articles') &&
                    !$(e.target).closest('#toggle-articles').length &&
                    !$(e.target).is('#hide-articles') &&
                    !$(e.target).closest('#hide-articles').length
                ) {
                    $('#doc-left-sidebar').removeClass('show-sidebar');
                    $('#toggle-articles').text("{{ get_phrase('Show Articles') }}");
                }
            });
        });
    </script>
@endpush
