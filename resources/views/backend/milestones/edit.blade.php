<form action="{{ route('milestones.update', $milestone->id) }}" method="post" enctype="multipart/form-data">@csrf

    <input type="hidden" name="project_id" value="{{ $milestone->project_id }}">

    <div class="mb-3">
        <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
        <input type="text" class="form-control" name="title" value="{{ $milestone->title }}" id="title" required />
    </div>

    <div class="mb-3">
        <label class="form-label required">{{ get_phrase('Amount') }}</label>
        <input type="number" class="form-control" name="amount" value="{{ $milestone->amount }}" id="amount" required />
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn ol-btn-outline-secondary">
            <span>{{ get_phrase('Update') }}</span>
        </button>
    </div>
</form>

@include('core.scripts')
