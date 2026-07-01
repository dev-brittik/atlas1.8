@extends('layouts::backend')
@push('title', get_phrase('All Users'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title">{{ get_phrase('All Users') }}</h4>

                <button type="button" class="btn ol-btn-outline-secondary" data-modal="modal" data-url="{{ route('users.create') }}" data-title="{{ get_phrase('Add User') }}">
                    <span class="fi-rr-plus"></span>
                    <span>{{ get_phrase('Add User') }}</span>
                </button>
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5">

            <x-table-action :reference="$users" :search="route('users')" :table="'users'" />

            <div class="row">
                <div class="col-md-12">
                    @if ($users->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table" id="users">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Name') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Role') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Phone') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Address') }}</th>
                                        <th scope="col" class="text-center print-d-none">{{ get_phrase('Option') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $loop->iteration }}</p>
                                            </th>


                                            <td>
                                                <button type="button" class="dropdown-item" data-modal="modal" data-url="{{ route('users.edit', $user->id) }}" data-title="{{ get_phrase('Edit user') }}">
                                                    <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                        <div class="dAdmin_profile_img">
                                                            <img class="img-fluid rounded-circle image-45" width="40" height="40" src="{{ get_image($user->photo) }}" />
                                                        </div>
                                                        <div class="ms-1 mt-1">
                                                            <h4 class="title fs-14px">{{ $user->name }}</h4>
                                                            <p class="sub-title2 text-12px">{{ $user->email }}</p>
                                                        </div>
                                                    </div>
                                                </button>
                                            </td>


                                            <td>
                                                <p class="text-center">{{ $user->role->title }}</p>
                                            </td>


                                            <td>
                                                <p class="text-center">{{ $user->phone ?? get_phrase('N/A') }}</p>
                                            </td>


                                            <td>
                                                <p class="text-center">{{ $user->address ?? get_phrase('N/A') }}</p>
                                            </td>


                                            <td class="print-d-none">
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent d-flex justify-content-center">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="modal" data-url="{{ route('users.edit', $user->id) }}" data-title="{{ get_phrase('Edit user') }}">
                                                                {{ get_phrase('Edit') }}
                                                            </button>
                                                        </li>

                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('users.delete', $user->id) }}">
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

                        <x-pagination :reference="$users" />
                    @else
                        @include('core.no_data')
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
