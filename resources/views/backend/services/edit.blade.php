<form action="{{ route('services.update', $service->id) }}" method="post">@csrf
    <div class="row">

        <div class="mb-3">
            <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
            <input type="text" name="title" value="{{ $service->title }}" id="title" class="form-control" required />
        </div>

        <div class="mb-3">
            <label for="price" class="form-label required">{{ get_phrase('Price') }}</label>
            <input type="number" name="price" value="{{ $service->price }}" id="price" class="form-control" required />
        </div>

        <div class="mb-3">
            <label for="description" class="form-label required">{{ get_phrase('Description') }}</label>
            <textarea name="description" id="description" class="form-control" required>{{ $service->description }}</textarea>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn ol-btn-outline-secondary">
                <span>{{ get_phrase('Save') }}</span>
            </button>
        </div>
    </div>
</form>

@include('core.init-js')
@include('core.scripts')
