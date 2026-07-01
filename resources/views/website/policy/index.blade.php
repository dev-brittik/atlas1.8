@extends('layouts::website')

@section('content')
    <section class="wrapper bg-gray">
        <div class="container pt-15 pb-3 text-center">
            <div class="row">
                <div class="col-sm-10 col-md-8 col-lg-6 col-xl-6 col-xxl-5 mx-auto">
                    <h1 class="display-1 mb-3 text-capitalize">{{ $policy }}</h1>
                    <nav class="d-inline-block" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ get_phrase('Home') }}</a></li>
                            <li class="breadcrumb-item active text-capitalize" aria-current="page">{{ $policy }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>



    <section class="wrapper bg-light pb-11">
        <div class="container pt-9 pt-md-11 pb-7 pb-md-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body p-7">
                            <h3 class="text-center mb-5">{{ get_phrase('Please read our polices carefully') }}</h3>
                                
                            <div class="content">{!! str_replace('../public', url('/public/'), $content) !!}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
