@extends('layouts::backend')
@push('title', get_phrase('Edit Case Study'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title d-flex align-items-center gap-3">
                    <a class="btn ol-btn-outline-secondary" href="{{ route('case.studies') }}">
                        <i class="fi fi-rr-arrow-left"></i>
                        {{ get_phrase('Back') }}
                    </a>
                    {{ get_phrase('Edit Case Study') }} - 
                    {{ $case_study->title }}
                </h4>
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5 p-3">

            <form action="{{ route('case.studies.update', $case_study->id) }}" method="post" enctype="multipart/form-data">@csrf
                <div class="row">
                    <div class="col-md-5">
                        <div class="mb-3">
                            <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
                            <input type="text" class="form-control" name="title" value="{{ $case_study->title }}" id="title" required />
                        </div>

                        <div class="mb-3">
                            <label for="product_id" class="form-label required">{{ get_phrase('Products') }}</label>
                            <select class="chosen-select" name="product_id" id="product_id">
                                <option value="">{{ get_phrase('Select a product') }}</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @selected($product->id == $case_study->product_id)>{{ $product->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label required">{{ get_phrase('Description') }}</label>
                            <textarea name="description" id="description" class="form-control" required>{{ $case_study->description }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="thumbnail" class="form-label">{{ get_phrase('Thumbnail') }}</label>
                            <div class="image-upload-area">
                                <img src="{{ get_image($case_study->thumbnail) }}" id="preview-thumbnail" alt="thumbnail">
                            </div>
                            <input type="file" id="thumbnail" name="thumbnail" accept="image/*" hidden onchange="loadImage(this, '#preview-thumbnail')">
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="mb-3">
                            <label for="content" class="form-label">{{ get_phrase('Write Content') }}</label>
                            <textarea name="content" class="form-control tinymce-textarea" data-height="547">{!! $case_study->content !!}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn ol-btn-outline-secondary">
                            <span>{{ get_phrase('Update') }}</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
@endsection
