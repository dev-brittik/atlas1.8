@extends('layouts::backend')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container py-4">
                <h4 class="section-title">{{ get_phrase('Upload banner') }}</h4>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-md-12">
            <div class="ol-card p-3 mb-3">
                <div class="ol-card-body">
                    <form action="{{ route('temp.update') }}" method="post" enctype="multipart/form-data">@csrf
                        <div class="row">
                            <div class="col-md-5">
                                <div class="mb-3">
                                    <label class="form-label required" for="files">{{ get_phrase('Upload Files') }}</label>
                                    <input type="file" name="files[]" class="form-control" id="files" multiple required>
                                </div>
                            </div>

                            <div class="col-md-5">
                                <div class="mb-3">
                                    <label class="form-label" for="type">{{ get_phrase('File Type') }}</label>

                                    <select class="chosen-select" name="type" id="type">
                                        <option value="">{{ get_phrase('Select a type') }}</option>
                                        <option value="banner">{{ get_phrase('banner') }}</option>
                                        <option value="screenshot">{{ get_phrase('screenshot') }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 d-flex justify-content-end align-items-end">
                                <button type="submit" class="btn ol-btn-outline-secondary justify-content-center mb-3 w-100">
                                    <span>{{ get_phrase('Upload') }}</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


            <div class="ol-card p-3">
                <div class="ol-card-body">

                    <p class="text-captilize text-capitalize mb-3">Banners</p>
                    <div class="row">
                        @foreach ($banners as $banner)
                            <div class="col-md-2">
                                <a href="{{ route('temp.delete', $banner->id) }}" class="border">
                                    <img class="ims-fluid" src="{{ get_image($banner->name) }}" alt="banner">
                                </a>
                            </div>
                        @endforeach
                    </div>


                    <p class="text-captilize text-capitalize my-3">Screenshot</p>
                    <div class="row">
                        @foreach ($screenshots as $screenshot)
                            <div class="col-md-2">
                                <a href="{{ route('temp.delete', $screenshot->id) }}" class="border">
                                    <img class="ims-fluid" src="{{ get_image($screenshot->name) }}" alt="banner">
                                </a>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
