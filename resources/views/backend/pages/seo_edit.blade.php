@extends('layouts::backend')
@push('title', get_phrase('Edit Page Seo'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title d-flex align-items-center gap-3">
                    <a class="btn ol-btn-outline-secondary" href="{{ route('pages') }}">
                        <i class="fi fi-rr-arrow-left"></i>
                        {{ get_phrase('Back') }}
                    </a>
                    {{ get_phrase('Manage Seo') }} - {{ $page->title }}
                </h4>
            </div>
        </div>
    </div>


    <form action="{{ route('pages.seo.update', $page->slug) }}" method="post" enctype="multipart/form-data">@csrf
        <div class="ol-card">
            <div class="ol-card-body mb-5 p-3">

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="meta-title" class="form-label required">{{ get_phrase('Meta Title') }}</label>
                            <input type="text" class="form-control" name="meta_title" value="{{ $seo->meta_title }}" id="meta-title" required />
                        </div>

                        <div class="mb-3">
                            <label for="meta-keywords" class="form-label">{{ get_phrase('Meta Keywords') }}</label>
                            <input type="text" name="meta_keywords" value="{{ $seo->meta_keywords }}" id="meta-keywords" class="tagify form-control w-100" data-role="tagsinput">
                        </div>

                        <div class="mb-3">
                            <label for="meta-description" class="form-label">{{ get_phrase('Meta Description') }}</label>
                            <textarea name="meta_description" id="meta-description" class="form-control" rows="3">{{ $seo->meta_description }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="meta-robot" class="form-label">{{ get_phrase('Meta Robot') }}</label>
                            <textarea name="meta_robot" id="meta-robot" class="form-control" rows="3">{{ $seo->meta_robot }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="canonical-url" class="form-label">{{ get_phrase('Canonical Url') }}</label>
                            <input type="text" class="form-control" name="canonical_url" value="{{ $seo->canonical_url }}" id="canonical-url" />
                        </div>

                        <div class="mb-3">
                            <label for="custom-url" class="form-label">{{ get_phrase('Custom Url') }}</label>
                            <input type="text" class="form-control" name="custom_url" value="{{ $seo->custom_url }}" id="custom-url" />
                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="mb-3">
                            <label for="og-title" class="form-label">{{ get_phrase('Og Title') }}</label>
                            <input type="text" class="form-control" name="og_title" value="{{ $seo->og_title }}" id="og-title" />
                        </div>

                        <div class="mb-3">
                            <label for="og-description" class="form-label">{{ get_phrase('Og Description') }}</label>
                            <textarea name="og_description" id="og-description" class="form-control" rows="3">{{ $seo->og_description }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="og-image" class="form-label">{{ get_phrase('Og Image') }}</label>
                            <div class="image-upload-area">
                                <img src="{{ get_image($seo->og_image) }}" id="preview-og-image" alt="og-image">
                            </div>
                            <input type="file" id="og-image" name="og_image" accept="image/*" hidden onchange="loadImage(this, '#preview-og-image')">
                        </div>

                        <div class="mb-3">
                            <label for="json-data" class="form-label">{{ get_phrase('Json Data') }}</label>
                            <textarea name="json_data" id="json-data" class="form-control" rows="3">{{ $seo->json_data }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn ol-btn-outline-secondary">
                            <span>{{ get_phrase('Update') }}</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </form>
@endsection
