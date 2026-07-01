@extends('layouts::backend')
@push('title', get_phrase('Case Studies'))

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title">{{ get_phrase('Case Studies') }}</h4>

                <a href="{{ route('case.studies.create') }}" class="btn ol-btn-outline-secondary">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Add Case Study') }}</span>
                </a>
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5">

            <x-table-action :reference="$case_studies" :search="route('case.studies')" :table="'case_studies'" />

            <div class="row">
                <div class="col-md-12">
                    @if ($case_studies->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table" id="case_studies">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col" colspan="2">{{ get_phrase('Title') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Product') }}</th>
                                        <th scope="col" class="text-center print-d-none">{{ get_phrase('Options') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($case_studies as $case_study)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $loop->iteration }}</p>
                                            </th>

                                            <td>
                                                <a href="{{ route('case.studies.edit', $case_study->slug) }}">
                                                    <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                        <div class="dAdmin_profile_img">
                                                            <img class="img-fluid image-45" width="40" height="40" src="{{ get_image($case_study->thumbnail) }}" />
                                                        </div>
                                                    </div>
                                                </a>
                                            </td>

                                            <td>
                                                <h4 class="title fs-14px">
                                                    <a href="{{ route('case.studies.edit', $case_study->slug) }}">{{ $case_study->title }}</a>
                                                </h4>
                                            </td>


                                            <td>
                                                <div class="dAdmin_info_name min-w-150px">
                                                    <p class="text-center">{{ $case_study->product?->title ?? 'N/A' }}</p>
                                                </div>
                                            </td>

                                            <td class="print-d-none">
                                                <div class="dropdown d-flex justify-content-center ol-icon-dropdown ol-icon-dropdown-transparent">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="{{ route('case.studies.edit', $case_study->slug) }}">{{ get_phrase('Edit') }}</a></li>

                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('case.studies.delete', $case_study->id) }}">
                                                                {{ get_phrase('Delete') }}
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>


                        <x-pagination :reference="$case_studies" />
                    @else
                        @include('core.no_data')
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
