@extends('layouts::backend')
@push('title', $article->title)

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title d-flex align-items-center gap-3">
                    <a class="btn ol-btn-outline-secondary" href="{{ route('products.show', request()->query('product')) }}">
                        <span class="fi fi-rr-arrow-left"></span>
                        <span>{{ get_phrase('Back') }}</span>
                    </a>
                    {{ $article->title }}
                </h4>
            </div>
        </div>
    </div>


    <div class="row mb-5">
        <form action="{{ route('articles.update.content', $article->id) }}" method="post" enctype="multipart/form-data">@csrf

            <div class="mb-3">
                <textarea name="content" class="form-control tinymce-textarea">{!! $article->loadContent() !!}</textarea>
            </div>


            <div class="d-flex justify-content-end">
                <button type="submit" class="btn ol-btn-outline-secondary">
                    <span>{{ get_phrase('Update') }}</span>
                </button>
            </div>
        </form>
    </div>
@endsection
