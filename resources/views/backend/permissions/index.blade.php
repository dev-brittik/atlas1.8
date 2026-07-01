@extends('layouts::backend')
@push('title', get_phrase('Permissions'))

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title">{{ get_phrase('User Permission') }}</h4>

                <button type="button" class="btn ol-btn-outline-secondary" data-modal="modal" data-url="{{ route('permissions.create') }}" data-title="{{ get_phrase('Add Permission') }}">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Add Permission') }}</span>
                </button>
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5">

            <x-table-action :reference="$permissions" :search="route('permissions')" :table="'permissions'" />

            <div class="row">
                <div class="col-md-12">
                    @if ($permissions->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table" id="permissions">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Title') }}</th>
                                        <th scope="col">{{ get_phrase('Route') }}</th>
                                        <th scope="col">{{ get_phrase('Used') }}</th>
                                        <th scope="col" class="print-d-none text-center">{{ get_phrase('Options') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($permissions as $permission)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $loop->iteration }}</p>
                                            </th>

                                            <td>
                                                <div class="dAdmin_info_name min-w-150px">
                                                    <p>{{ $permission->title }}</p>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="dAdmin_info_name min-w-150px">
                                                    <p>{{ $permission->route }}</p>
                                                </div>
                                            </td>


                                            <td>
                                                <div class="dAdmin_info_name min-w-150px">
                                                    <p>{{ $permission->roles->count() }}</p>
                                                </div>
                                            </td>


                                            <td class="print-d-none">
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent d-flex justify-content-center">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>

                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="modal" data-url="{{ route('permissions.edit', $permission->id) }}" data-title="{{ get_phrase('Edit Permission') }}">
                                                                {{ get_phrase('Edit') }}
                                                            </button>
                                                        </li>

                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('permissions.delete', $permission->id) }}">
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


                        <x-pagination :reference="$permissions" />
                    @else
                        @include('core.no_data')
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
