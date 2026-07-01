@extends('layouts::backend')
@push('title', get_phrase('Edit Blog'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title d-flex align-items-center gap-3">
                    <a class="btn ol-btn-outline-secondary" href="{{ route('manage.blogs') }}">
                        <i class="fi fi-rr-arrow-left"></i>
                        {{ get_phrase('Back') }}
                    </a>
                    {{ get_phrase('Add Blog') }}
                </h4>
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5 p-3">

            <form action="{{ route('manage.blogs.update', $blog->slug) }}" method="post" enctype="multipart/form-data">@csrf
                <div class="row">
                    <div class="col-md-5">
                        <div class="mb-3">
                            <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
                            <input type="text" class="form-control" name="title" value="{{ $blog->title }}" id="title" required />
                        </div>

                        <div class="mb-3">
                            <label for="short_description" class="form-label">{{ get_phrase('Short Description') }}</label>
                            <input type="text" class="form-control" name="short_description" value="{{ $blog->short_description }}" id="short_description" />
                        </div>

                        <div class="row">
                            <div class="col-sm-7">
                                <div class="mb-3">
                                    <label for="topic" class="form-label required">{{ get_phrase('Select category') }}</label>
                                    <select class="chosen-select" name="category_id" id="topic">
                                        <option value="">{{ get_phrase('Select a category') }}</option>

                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" @selected($blog->category_id == $category->id)>{{ $category->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-5">
                                <div class="mb-3">
                                    <label for="read_time" class="form-label">
                                        {{ get_phrase('Read Time') }}
                                        <small>({{ get_phrase('in minutes') }})</small>
                                    </label>
                                    <input type="number" class="form-control" name="read_time" value="{{ $blog->read_time }}" id="read_time" />
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="tags">{{ get_phrase('Tags') }}</label>
                            <input type="text" name="tags" value="{{ json_encode($blog->tags) }}" id="tags" class="tagify form-control w-100" data-role="tagsinput">
                        </div>

                        <div class="mb-3">
                            <label for="option" class="form-label">{{ get_phrase('Blog Options') }}</label>

                            <div class="row">
                                <div class="col-sm-4 col-md-12 col-xl-6 col-xxl-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" @checked($blog->is_featured) id="is_featured" />
                                        <label class="form-check-label" for="is_featured">{{ get_phrase('Mark as Featured') }}</label>
                                    </div>
                                </div>

                                <div class="col-sm-4 col-md-12 col-xl-6 col-xxl-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="status" value="1" @checked($blog->status) id="status" />
                                        <label class="form-check-label" for="status">{{ get_phrase('Make This Public') }}</label>
                                    </div>
                                </div>

                                <div class="col-sm-4 col-md-12 col-xl-6 col-xxl-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_commentable" value="1" @checked($blog->is_commentable) id="is_commentable" />
                                        <label class="form-check-label" for="is_commentable">{{ get_phrase('Allow User Comments') }}</label>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="mb-3">
                            <label for="thumbnail" class="form-label">{{ get_phrase('Thumbnail') }}</label>
                            <div class="image-upload-area">
                                <img src="{{ get_image($blog->thumbnail) }}" id="preview-product-thumbnail" alt="product-thumbnail">
                            </div>
                            <input type="file" id="thumbnail" name="thumbnail" accept="image/*" hidden onchange="loadImage(this, '#preview-product-thumbnail')">
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="mb-3">
                            <label for="content" class="form-label required">{{ get_phrase('Write Content') }}</label>
                            <textarea name="content" class="form-control tinymce-textarea" data-height="690">{!! $blog->content !!}</textarea>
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
