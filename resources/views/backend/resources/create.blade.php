<form action="{{ route('projects.resources.store', $project->id) }}" enctype="multipart/form-data" method="post">@csrf

    <div class="mb-3">
        <label class="form-label required" for="resources">{{ get_phrase('Files') }}</label>
        <input type="file" class="form-control" id="resources" name="resources[]" multiple required />
    </div>

    <div class="d-flex justify-content-end">
        <button class="btn ol-btn-outline-secondary" type="submit">
            <span>{{ get_phrase('Upload') }}</span>
        </button>
    </div>
</form>
