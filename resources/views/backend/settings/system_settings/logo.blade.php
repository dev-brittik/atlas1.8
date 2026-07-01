<div class="col-md-12">
    <div class="ol-card mb-5">
        <div class="ol-card-body p-3">
            <h4 class="title text-14px mb-3">{{ get_phrase('System Logo') }}</h4>

            <form action="{{ route('system.settings') }}" method="post" enctype="multipart/form-data">@csrf

                <input type="hidden" name="type" value="logo">

                <div class="row">

                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-3">
                        <div class="mb-3">
                            <label for="light-logo" class="form-label">{{ get_phrase('Light logo') }}</label>
                            <div class="image-upload-area w-auto aspect-auto">
                                <img src="{{ get_image($settings['light_logo']) }}" class="w-100" id="preview-product-light-logo" alt="product-light-logo">
                            </div>
                            <input type="file" id="light-logo" name="light_logo" accept="image/*" hidden onchange="loadImage(this, '#preview-product-light-logo')">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-3">
                        <div class="mb-3">
                            <label for="dark-logo" class="form-label">{{ get_phrase('Dark logo') }}</label>
                            <div class="image-upload-area w-auto aspect-auto">
                                <img src="{{ get_image($settings['dark_logo']) }}" class="w-100" id="preview-product-dark-logo" alt="product-dark-logo">
                            </div>
                            <input type="file" id="dark-logo" name="dark_logo" accept="image/*" hidden onchange="loadImage(this, '#preview-product-dark-logo')">
                        </div>
                    </div>


                    <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-3">
                        <div class="mb-3">
                            <label for="favicon" class="form-label">{{ get_phrase('Favicon') }}</label>
                            <div class="image-upload-area">
                                <img src="{{ get_image($settings['favicon']) }}" id="preview-product-favicon" alt="product-favicon">
                            </div>
                            <input type="file" id="favicon" name="favicon" accept="image/*" hidden onchange="loadImage(this, '#preview-product-favicon')">
                        </div>
                    </div>

                </div>

                <div class="d-flex justify-content-end align-items-end">
                    <button type="submit" class="btn ol-btn-outline-secondary">
                        <span>{{ get_phrase('Save') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
