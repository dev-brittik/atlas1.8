<form action="{{ route('permissions.update', $permission->id) }}" method="post">@csrf
    <div class="row">

        <div class="mb-3">
            <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
            <input type="text" name="title" value="{{ $permission->title }}" id="title" class="form-control" required />
        </div>

        <div class="mb-3">
            <label for="route" class="form-label required">{{ get_phrase('Route') }}</label>
            <input type="text" name="route" value="{{ $permission->route }}" id="route" class="form-control" required />
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn ol-btn-outline-secondary">
                <span>{{ get_phrase('Update') }}</span>
            </button>
        </div>
    </div>
</form>
