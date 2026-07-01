@extends('layouts::backend')
@push('title', get_phrase('User Roles'))

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title">{{ get_phrase('User Roles') }}</h4>

                <a class="btn ol-btn-outline-secondary" href="{{ route('roles.create') }}">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Add Role') }}</span>
                </a>
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5">

            <x-table-action :reference="$roles" :search="route('roles')" :table="'roles'" />

            <div class="row">
                <div class="col-md-12">
                    @if ($roles->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table" id="roles">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Title') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Users') }}</th>
                                        <th scope="col" class="max-w-300">{{ get_phrase('Permissions') }}</th>
                                        <th scope="col" class="print-d-none text-center">{{ get_phrase('Options') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($roles as $role)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $loop->iteration }}</p>
                                            </th>

                                            <td>
                                                <a href="{{ route('roles.edit', $role->id) }}">{{ $role->title }}</a>
                                            </td>

                                            <td>
                                                <p class="text-center">{{ $role->users->count() }}</p>
                                            </td>

                                            <td class="max-w-100">
                                                <p>
                                                    @isset($role->permissions)
                                                        {{ implode(', ', $role->permissions->pluck('title')->toArray()) }}
                                                    @endisset
                                                </p>
                                            </td>

                                            <td class="print-d-none">
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent d-flex justify-content-center">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="{{ route('roles.edit', $role->id) }}">{{ get_phrase('Edit') }}</a></li>

                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('roles.delete', $role->id) }}">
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

                        <x-pagination :reference="$roles" />
                    @else
                        @include('core.no_data')
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
