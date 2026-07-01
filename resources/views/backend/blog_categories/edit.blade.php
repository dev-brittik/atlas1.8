<form action="{{ route('blog.categories.update', $category->id) }}" method="post">@csrf
    <div class="row">

        <div class="mb-3">
            <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
            <input type="text" name="title" value="{{ $category->title }}" id="title" class="form-control" required />
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn ol-btn-outline-secondary">
                <span>{{ get_phrase('Update') }}</span>
            </button>
        </div>
    </div>
</form>
