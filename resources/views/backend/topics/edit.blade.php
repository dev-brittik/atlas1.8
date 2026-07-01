<form action="{{ route('topics.update', $topic->id) }}" method="post" enctype="multipart/form-data">@csrf

    <div class="mb-3">
        <label for="title" class="form-label">{{ get_phrase('Title') }}</label>
        <input type="text" name="title" value="{{ $topic->title }}" id="title" class="form-control" />
    </div>


    <div class="mb-3">
        <label for="product" class="form-label">{{ get_phrase('Select Product') }}</label>
        <select class="chosen-select" name="product_id" id="product">
            <option value="">{{ get_phrase('Select a product') }}</option>

            @foreach ($products as $product)
                <option value="{{ $product->id }}" @selected($topic->product_id == $product->id)>{{ $product->title }}</option>
            @endforeach
        </select>
    </div>


    <div class="mb-3">
        <label for="description" class="form-label">{{ get_phrase('Description') }}</label>
        <textarea name="description" id="description" class="form-control" rows="2">{{ $topic->description }}</textarea>
    </div>


    <div class="mb-3">
        <label class="form-label">{{ get_phrase('Visibility') }}</label>
        <div class="d-flex align-items-center gap-3">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="status" value="1" id="public" @checked($topic->status) />
                <label class="form-check-label" for="public">{{ get_phrase('Public') }}</label>
            </div>

            <div class="form-check">
                <input class="form-check-input" type="radio" name="status" value="0" id="private" @checked(!$topic->status) />
                <label class="form-check-label" for="private">{{ get_phrase('Private') }}</label>
            </div>
        </div>
    </div>


    <div class="mb-3">
        <label for="icon" class="form-label">{{ get_phrase('Icon') }}</label>
        <div class="image-upload-area">
            <img src="{{ get_image($product->icon) }}" id="preview-product-icon" alt="product-icon">
        </div>
        <input type="file" id="icon" name="icon" accept="image/*" hidden onchange="loadImage(this, '#preview-product-icon')">
    </div>


    <div class="d-flex justify-content-end">
        <button type="submit" class="btn ol-btn-outline-secondary">
            <span>{{ get_phrase('Update') }}</span>
        </button>
    </div>
</form>

@include('core.scripts')
@include('core.init-js')
