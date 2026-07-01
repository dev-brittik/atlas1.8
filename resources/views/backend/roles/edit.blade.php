@extends('layouts::backend')
@push('title', get_phrase('Edit Role'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title d-flex align-items-center gap-3">
                    <a class="btn ol-btn-outline-secondary" href="{{ route('roles') }}">
                        <i class="fi fi-rr-arrow-left"></i>
                        {{ get_phrase('Back') }}
                    </a>

                    {{ get_phrase('Edit Role') }} : {{ $role->title }}
                </h4>
            </div>
        </div>
    </div>



    <div class="ol-card">
        <div class="ol-card-body mb-5 p-3">
            <form action="{{ route('roles.update', $role->id) }}" method="post">@csrf
                <div class="row">
                    <div class="col-md-12 col-lg-6">
                        <div class="mb-3">
                            <label for="title" class="form-label">{{ get_phrase('Title') }}</label>
                            <input type="text" name="title" value="{{ $role->title }}" id="title" class="form-control" />
                        </div>
                    </div>

                    <div class="col-12">
                        <div>
                            <p class="fz-20-sb-black pb-1 mb-3 border-bottom">{{ get_phrase('Permissions') }}</p>

                            <div class="row">
                                @php
                                    $assigned_permissions = $role->permissions ? $role->permissions->pluck('id')->toArray() : [];
                                @endphp

                                @foreach ($permissions as $permission)
                                    <div class="col-md-4 col-xl-3">
                                        <div class="form-check">
                                            <input class="form-check-input" name="permissions[]" @checked(in_array($permission->id, $assigned_permissions)) value="{{ $permission->id }}" type="checkbox" id="permission-{{ $loop->iteration }}" />
                                            <label class="form-check-label" for="permission-{{ $loop->iteration }}">{{ $permission->title }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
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
