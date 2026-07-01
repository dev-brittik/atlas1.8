@extends('layouts::backend')
@push('title', get_phrase('Project Details') . ' - ' . $project->title)

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title d-flex align-items-center gap-3">
                    <a class="btn ol-btn-outline-secondary" href="{{ route('projects') }}">
                        <i class="fi fi-rr-arrow-left"></i>
                        {{ get_phrase('Back') }}
                    </a>

                    {{ get_phrase('Project') }}: {{ $project->title }} - (#{{ $project->code }})
                    
                    @if ($project->status == 'pending')
                        <span class="badge bg-danger">{{ $project->status }}</span>
                    @elseif($project->status == 'in-progress')
                        <span class="badge bg-primary">{{ $project->status }}</span>
                    @elseif($project->status == 'completed')
                        <span class="badge bg-success">{{ $project->status }}</span>
                    @elseif($project->status == 'archived')
                        <span class="badge bg-secondary">{{ $project->status }}</span>
                    @endif
                </h4>
            </div>
        </div>
    </div>


    <div class="row mb-5">
        <div class="col-lg-7">

            <div class="ol-card p-3 mb-3">
                <div class="ol-card-body">
                    <div class="row">

                        <div class="col-md-6">
                            <p class="title text-14px mb-3">{{ get_phrase('Project Incharge') }}</p>

                            @if ($project->in_charge)
                                <div class="d-flex gap-2">
                                    <img class="img-fluid rounded-circle image-45" width="40" height="40" src="{{ get_image($project->in_charge->photo) }}" />
                                    <p class="title">
                                        <span class="d-block">{{ $project->in_charge->name }}</span>
                                        <span class="d-block sub-title text-12px ">{{ $project->in_charge->email }}</span>
                                    </p>
                                </div>
                            @else
                                <p>{{ get_phrase('Not assigned yet.') }}</p>
                            @endif
                        </div>

                        @if(is_super_admin())
                            <div class="col-md-6 mb-3">
                                <p class="title text-14px mb-3">{{ get_phrase('Customer') }}</p>

                                @if ($project->customer)
                                    <div class="d-flex gap-2">
                                        <img class="img-fluid rounded-circle image-45" width="40" height="40" src="{{ get_image($project->customer->photo) }}" />
                                        <p class="title">
                                            <span class="d-block">{{ $project->customer->name }}</span>
                                            <span class="d-block sub-title text-12px ">{{ $project->customer->email }}</span>
                                        </p>
                                    </div>
                                @else
                                    <p>{{ get_phrase('Not assigned yet.') }}</p>
                                @endif
                            </div>
                        @endif

                        <div class="col-md-6 mb-3 mb-md-0">
                            <p class="title text-14px mb-3">{{ get_phrase('Product Info') }}</p>

                            @if ($project->product)
                                <div class="d-flex gap-2">
                                    <img class="img-fluid rounded-3 image-45" width="40" height="40" src="{{ get_image($project->product->icon) }}" />
                                    <p class="title">
                                        <span class="d-block">{{ $project->product->title }}</span>
                                    </p>
                                </div>
                            @else
                                <p>{{ get_phrase('No product selected.') }}</p>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

            <div class="ol-card p-3 mb-3">
                <div class="ol-card-body">
                    <p class="title text-14px mb-3">{{ get_phrase('Description') }}</p>
                    <p>{!! $project->description !!}</p>
                </div>
            </div>



            <div class="ol-card p-3 mb-3">
                <div class="ol-card-body">
                    <p class="title text-14px mb-3">{{ get_phrase('Client Requirement') }}</p>
                    <p>{{ $project->message ?? get_phrase('No message from customer') }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="ol-card p-3 mb-3">
                <div class="ol-card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="title text-14px mb-3">{{ get_phrase('Milestone') }}</p>

                        @if (has_permission(['milestones.create']))
                            <button type="button" class="btn ol-btn-outline-secondary circle-30" data-modal="modal" data-url="{{ route('milestones.create', ['project_id' => $project->id]) }}" data-title="{{ get_phrase('Add Milestone') }}">
                                <span class="fi-rr-plus"></span>
                            </button>
                        @endif
                    </div>

                    @include('backend::milestones.index', ['milestones' => $project->milestones])
                </div>
            </div>


            <div class="ol-card p-3">
                <div class="ol-card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="title text-14px mb-3">{{ get_phrase('Resources') }}</p>

                        @if (has_permission(['projects.resources.create']))
                            <button type="button" class="btn ol-btn-outline-secondary circle-30" data-modal="modal" data-url="{{ route('projects.resources.create', $project->id) }}" data-title="{{ get_phrase('Upload Resource Files') }}">
                                <span class="fi-rr-plus"></span>
                            </button>
                        @endif
                    </div>

                    @include('backend::resources.index', ['files' => $project->resources ?? []])
                </div>
            </div>
        </div>
    </div>
@endsection
