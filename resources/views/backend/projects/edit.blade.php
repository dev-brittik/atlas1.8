@extends('layouts::backend')
@push('title', get_phrase('Edit project') . '-' . $project->slug)


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title d-flex align-items-center gap-3">
                    <a class="btn ol-btn-outline-secondary" href="{{ route('projects') }}">
                        <i class="fi fi-rr-arrow-left"></i>
                        {{ get_phrase('Back') }}
                    </a>
                    {{ get_phrase('Edit Project') }}
                </h4>
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5 p-3">

            <form action="{{ route('projects.update', [$project->slug, $project->code]) }}" method="post" enctype="multipart/form-data">@csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
                            <input type="text" class="form-control" name="title" value="{{ $project->title }}" id="title" required />
                        </div>

                        <div class="mb-3">
                            <label for="budget" class="form-label required">{{ get_phrase('Budget') }}</label>
                            <input type="number" class="form-control" name="budget" value="{{ $project->budget }}" id="budget" required />
                        </div>

                        <div class="mb-3">
                            <label for="incharge_user" class="form-label">{{ get_phrase('Responsible User') }}</label>
                            <select class="chosen-select" name="incharge_user" id="incharge_user">
                                <option value="">{{ get_phrase('Select an user') }}</option>

                                @foreach ($staffs as $staff)
                                    <option value="{{ $staff->id }}" @selected($staff->id == $project->incharge_user)><span class="d-inline m-0 fw-500 text-dark">{{ $staff->name }}</span> - {{ $staff->email }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="customer_id" class="form-label">{{ get_phrase('Customer') }}</label>
                            <select class="chosen-select" name="customer_id" id="customer_id">
                                <option value="">{{ get_phrase('Select an user') }}</option>

                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}" @selected($customer->id == $project->customer_id)><span class="d-inline m-0 fw-500 text-dark">{{ $customer->name }}</span> - {{ $customer->email }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="timeline" class="form-label">{{ get_phrase('Timeline') }}</label>
                            <select class="chosen-select" name="timeline" id="timeline">
                                <option value="">{{ get_phrase('Select project timeline') }}</option>
                                <option value="2 weeks" @selected($project->timeline == '2 weeks')>{{ get_phrase('2 Weeks') }}</option>
                                <option value="4 weeks" @selected($project->timeline == '4 weeks')>{{ get_phrase('4 Weeks') }}</option>
                                <option value="6 weeks" @selected($project->timeline == '6 weeks')>{{ get_phrase('6 Weeks') }}</option>
                                <option value="8 weeks" @selected($project->timeline == '8 weeks')>{{ get_phrase('8 Weeks') }}</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">{{ get_phrase('Status') }}</label>
                            <select class="chosen-select" name="status" id="status">
                                <option value="">{{ get_phrase('Select project status') }}</option>
                                <option value="pending" @selected($project->status == 'pending')>{{ get_phrase('Pending') }}</option>
                                <option value="in-progress" @selected($project->status == 'in-progress')>{{ get_phrase('In-progress') }}</option>
                                <option value="completed" @selected($project->status == 'completed')>{{ get_phrase('Complete') }}</option>
                                <option value="archived" @selected($project->status == 'archived')>{{ get_phrase('Archive') }}</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="attachment" class="form-label">{{ get_phrase('Attachment') }}</label>
                            <input type="file" name="attachment" id="attachment" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="description" class="form-label">{{ get_phrase('Description') }}</label>
                            <textarea name="description" id="mytextarea" class="form-control tinymce-textarea" data-height="580">{{ $project->description }}</textarea>
                        </div>
                    </div>


                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn ol-btn-outline-secondary">
                            <span>{{ get_phrase('Update') }}</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
@endsection
