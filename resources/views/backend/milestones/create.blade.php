<form action="{{ route('milestones.store') }}" enctype="multipart/form-data" method="post">@csrf

    <input name="project_id" type="hidden" value="{{ request()->query('project_id') }}">

    <div class="mb-3">
        <label class="form-label required" for="title">{{ get_phrase('Title') }}</label>
        <input class="form-control" id="title" name="title" type="text" required />
    </div>

    <div class="mb-3">
        <label class="form-label required">{{ get_phrase('Amount') }}</label>
        <input class="form-control" id="amount" name="amount" type="number" required />
    </div>

    <div class="d-flex justify-content-end">
        <button class="btn ol-btn-outline-secondary" type="submit">
            <span>{{ get_phrase('Save') }}</span>
        </button>
    </div>
</form>

@include('core.scripts')
