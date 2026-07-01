<form action="{{ route('manage.products.store') }}" method="post" enctype="multipart/form-data">@csrf

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
                <input type="text" class="form-control" name="title" id="title" required />
            </div>


            <div class="mb-3">
                <label for="sub_title" class="form-label">{{ get_phrase('Sub Title') }}</label>
                <input type="text" class="form-control" name="sub_title" id="sub_title" />
            </div>


            <div class="mb-3">
                <label for="price" class="form-label">{{ get_phrase('Price') }}</label>
                <input type="number" class="form-control" name="price" id="price" />
            </div>


            <div class="mb-3">
                <label for="description" class="form-label">{{ get_phrase('Description') }}</label>
                <textarea type="text" class="form-control" name="description" id="description" rows="5" /></textarea>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label for="purchase-link" class="form-label">{{ get_phrase('Purchase Link') }}</label>
                <input type="text" class="form-control" name="purchase_link" id="purchase-link" />
            </div>


            <div class="mb-3">
                <label for="demo-link" class="form-label">{{ get_phrase('Demo Link') }}</label>
                <input type="text" class="form-control" name="demo_link" id="demo-link" />
            </div>


            <div class="mb-3">
                <label for="icon" class="form-label">{{ get_phrase('Icon') }}</label>
                <div class="image-upload-area">
                    <img src="{{ get_image() }}" id="preview-product-icon" alt="product-icon">
                </div>
                <input type="file" id="icon" name="icon" accept="image/*" hidden onchange="loadImage(this, '#preview-product-icon')">
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn ol-btn-outline-secondary">
            <span>{{ get_phrase('Save') }}</span>
        </button>
    </div>
</form>

@include('core.scripts')
@include('core.init-js')
