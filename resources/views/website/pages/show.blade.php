@extends('layouts::website')

@section('content')
    @if($page->description)
        <div class="page-content">{!! str_replace('../../public', url('/public/'), $page->description) !!}</div>
    @else

        <div class="content-wrapper">
            <section class="wrapper bg-light pb-11">
                <div class="container pt-16 pb-7 pb-md-5"">
                    <div class="row">
                        @include('website::no_data')
                    </div>
                </div>
            </section>
        </div>
    @endif
@endsection
