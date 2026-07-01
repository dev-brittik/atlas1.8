@extends('layouts::backend')
@push('title', get_phrase('Projects'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title">{{ get_phrase('Manage Projects') }}</h4>

                @if (has_permission(['projects.create']))
                    <a class="btn ol-btn-outline-secondary" href="{{ route('projects.create') }}">
                        <span class="fi-rr-plus"></span>
                        <span>{{ get_phrase('Add Project') }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5">

            <x-table-action :reference="$projects" :search="route('projects')" :table="'projects'" :filter="'backend::projects.filter'" />

            <div class="row">
                <div class="col-md-12">
                    @if ($projects->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table" id="projects">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Title') }}</th>

                                        @if (is_super_admin() || is_customer())
                                            <th scope="col">{{ get_phrase('Incharge') }}</th>
                                        @endif

                                        @if (is_super_admin() || is_authority())
                                            <th scope="col">{{ get_phrase('Customer') }}</th>
                                        @endif

                                        <th scope="col">{{ get_phrase('Budget') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Timeline') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Status') }}</th>
                                        <th scope="col" class="text-center print-d-none">{{ get_phrase('Options') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($projects as $project)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $loop->iteration }}</p>
                                            </th>

                                            <td>
                                                <a href="{{ route('projects.show', [$project->slug, $project->code]) }}" class="d-block">{{ $project->title }}</a>

                                                <a href="{{ route('projects.show', [$project->slug, $project->code]) }}">
                                                    <span class="badge bg-secondary">{{ $project->code }}</span>
                                                </a>

                                                @if($project->product)
                                                    <span class="badge bg-primary">{{ $project->product->title }}</span>
                                                @endif
                                            </td>

                                            @if (is_super_admin() || is_customer())
                                                <td>
                                                    @if ($project->in_charge)
                                                        <div class="d-flex align-items-center">
                                                            <div class="mt-1">
                                                                <p class="fs-14px">{{ $project->in_charge->name }}</p>
                                                                <p class="sub-title2 text-12px">{{ $project->in_charge->email }}</p>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <p class="sub-title2 text-12px">{{ get_phrase('Not assigned') }}</p>
                                                    @endif
                                                </td>
                                            @endif

                                            @if (is_super_admin() || is_authority())
                                                <td>
                                                    @if ($project->customer)
                                                        <div class="d-flex align-items-center">
                                                            <div class="mt-1">
                                                                <p class="fs-14px">{{ $project->customer->name }}</p>
                                                                <p class="sub-title2 text-12px">{{ $project->customer->email }}</p>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <p class="sub-title2 text-12px">{{ get_phrase('Not assigned') }}</p>
                                                    @endif
                                                </td>
                                            @endif

                                            <td>
                                                <p>{{ get_phrase('Estimated') }} : {{ currency($project->budget) }}</p>
                                                <p>{{ get_phrase('Total paid') }} : {{ currency($project->client_paid_amount($project->milestones()->pluck('payment_id'))) }}</p>
                                            </td>


                                            <td>
                                                <p class="text-center">{{ $project->timeline }}</p>
                                            </td>


                                            <td>
                                                <div class="d-flex justify-content-center">
                                                    @if ($project->status == 'pending')
                                                        <span class="badge bg-danger">{{ $project->status }}</span>
                                                    @elseif($project->status == 'in-progress')
                                                        <span class="badge bg-primary">{{ $project->status }}</span>
                                                    @elseif($project->status == 'completed')
                                                        <span class="badge bg-success">{{ $project->status }}</span>
                                                    @elseif($project->status == 'archived')
                                                        <span class="badge bg-secondary">{{ $project->status }}</span>
                                                    @endif
                                                </div>
                                            </td>


                                            <td class="print-d-none">
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent d-flex justify-content-center">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        @if (has_permission(['projects.show']))
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('projects.show', [$project->slug, $project->code]) }}">
                                                                    {{ get_phrase('View') }}
                                                                </a>
                                                            </li>
                                                        @endif

                                                        @if (has_permission(['projects.edit']))
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('projects.edit', [$project->slug, $project->code]) }}">
                                                                    {{ get_phrase('Edit') }}
                                                                </a>
                                                            </li>
                                                        @endif

                                                        @if (has_permission(['projects.delete']))
                                                            <li>
                                                                <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('projects.delete', $project->id) }}">
                                                                    {{ get_phrase('Delete') }}
                                                                </button>
                                                            </li>
                                                        @endif

                                                    </ul>
                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>


                        <x-pagination :reference="$projects" />
                    @else
                        @include('core.no_data')
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
