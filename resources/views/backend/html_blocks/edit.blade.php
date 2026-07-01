<form action="{{ route('html.blocks.update', $block->id) }}" method="post" enctype="multipart/form-data">@csrf
    <div class="mb-3">
        <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
        <input type="text" class="form-control" name="title" value="{{ $block->title }}" id="title" required />
    </div>


    <div class="mb-3">
        <label for="content" class="form-label">{{ get_phrase('Content') }}</label>
        <textarea name="content" class="form-control">{{ $block->content }}</textarea>
    </div>

    <div class="mb-3">
        <label for="thumbnail" class="form-label">{{ get_phrase('Thumbnail') }}</label>
        <div class="image-upload-area">
            <img src="{{ get_image($block->thumbnail) }}" id="preview-product-thumbnail" alt="product-thumbnail">
        </div>
        <input type="file" id="thumbnail" name="thumbnail" accept="image/*" hidden onchange="loadImage(this, '#preview-product-thumbnail')">
    </div>


    <div class="d-flex justify-content-end">
        <button type="submit" class="btn ol-btn-outline-secondary">
            <span>{{ get_phrase('Update') }}</span>
        </button>
    </div>
</form>

@include('core.scripts')
@include('core.init-js')
