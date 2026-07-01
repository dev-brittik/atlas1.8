@extends('layouts::backend')
@push('title', get_phrase('Packages'))

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title">{{ get_phrase('Manage Packages') }}</h4>

                <button type="button" class="btn ol-btn-outline-secondary" data-modal="modal" data-url="{{ route('packages.create') }}" data-title="{{ get_phrase('Add Package') }}">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Add Package') }}</span>
                </button>
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5">

            <x-table-action :reference="$packages" :search="route('packages')" :table="'packages'" />

            <div class="row">
                <div class="col-md-12">
                    @if ($packages->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table" id="packages">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Title') }}</th>
                                        <th scope="col">{{ get_phrase('Sub Title') }}</th>
                                        <th scope="col">{{ get_phrase('Price') }}</th>
                                        <th scope="col" class="print-d-none text-center">{{ get_phrase('Options') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($packages as $package)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $loop->iteration }}</p>
                                            </th>

                                            <td>
                                                <p>{{ $package->title }}</p>
                                            </td>

                                            <td>
                                                <p>{{ $package->sub_title }}</p>
                                            </td>

                                            <td>
                                                <p>{{ currency($package->price) }}</p>
                                            </td>

                                            <td class="print-d-none">
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent d-flex justify-content-center">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>

                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="modal" data-url="{{ route('packages.show', $package->id) }}" data-title="{{ get_phrase('Include Services') }}" data-size="modal-lg">
                                                                {{ get_phrase('View') }}
                                                            </button>
                                                        </li>

                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="modal" data-url="{{ route('packages.edit', $package->id) }}" data-title="{{ get_phrase('Edit Service') }}">
                                                                {{ get_phrase('Edit') }}
                                                            </button>
                                                        </li>

                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('packages.delete', $package->id) }}">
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


                        <x-pagination :reference="$packages" />
                    @else
                        @include('core.no_data')
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
