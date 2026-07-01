<form action="{{ route('permissions.store') }}" method="post">@csrf
    <div class="row">

        <div class="mb-3">
            <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
            <input type="text" name="title" id="title" class="form-control" required />
        </div>

        <div class="mb-3">
            <label for="route" class="form-label required">{{ get_phrase('Route') }}</label>
            <input type="text" name="route" id="route" class="form-control" required />
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn ol-btn-outline-secondary">
                <span>{{ get_phrase('Save') }}</span>
            </button>
        </div>
    </div>
</form>
