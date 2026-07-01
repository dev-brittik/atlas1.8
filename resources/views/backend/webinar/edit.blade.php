<form action="{{ route('manage.webinars.update', $webinar->id) }}" method="post" enctype="multipart/form-data">@csrf
    <div class="mb-3">
        <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
        <input type="text" class="form-control" name="title" value="{{ $webinar->title }}" id="title" required />
    </div>

    <div class="mb-3">
        <label for="host" class="form-label required">{{ get_phrase('Host') }}</label>
        <select class="chosen-select" name="host" id="host">
            <option value="">{{ get_phrase('Select a host') }}</option>
            <option value="system" @selected($webinar->host == 'system')>{{ get_phrase('System') }}</option>
            <option value="youtube" @selected($webinar->host == 'youtube')>{{ get_phrase('Youtube') }}</option>
        </select>
    </div>

    <div class="mb-3" id="link-group">
        <label for="link" class="form-label required">{{ get_phrase('Video Link') }}</label>
        <input type="text" class="form-control" name="link" value="{{ $webinar->link }}" id="link" required />
    </div>

    <div class="mb-3">
        <label for="description" class="form-label required">{{ get_phrase('Description') }}</label>
        <textarea name="description" class="form-control">{{ $webinar->description }}</textarea>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="publish-date" class="form-label">{{ get_phrase('Publish Date') }}</label>
                <input type="datetime-local" class="form-control" value="{{ $webinar->publish_date }}" name="publish_date" id="publish-date" />
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label for="status" class="form-label">{{ get_phrase('Status') }}</label>
                <select class="chosen-select" name="status" id="status">
                    <option value="">{{ get_phrase('Select a status') }}</option>
                    <option value="private" @selected($webinar->status == 'private')>{{ get_phrase('Private') }}</option>
                    <option value="upcoming" @selected($webinar->status == 'upcoming')>{{ get_phrase('Upcoming') }}</option>
                    <option value="completed" @selected($webinar->status == 'completed')>{{ get_phrase('Completed') }}</option>
                </select>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label for="thumbnail" class="form-label">{{ get_phrase('Thumbnail') }}</label>
        <div class="image-upload-area">
            <img src="{{ get_image($webinar->thumbnail) }}" id="preview-product-thumbnail" alt="product-thumbnail">
        </div>
        <input type="file" id="thumbnail" name="thumbnail" accept="image/*" hidden onchange="loadImage(this, '#preview-product-thumbnail')">
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn ol-btn-outline-secondary">
            <span>{{ get_phrase('Save') }}</span>
        </button>
    </div>
</form>

@include('core.scripts')
@include('core.init-js')
