<form action="{{ route('users.update', $user->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="user-name" class="form-label required">{{ get_phrase('Name') }}</label>
        <input type="text" name="name" value="{{ $user->name }}" class="form-control" id="user-name" required>
    </div>


    <div class="mb-3">
        <label for="user-email" class="form-label required">{{ get_phrase('Email') }}</label>
        <input type="email" name="email" value="{{ $user->email }}" class="form-control" id="user-email" required>
    </div>

    <div class="mb-3">
        <label for="role_id" class="form-label required">{{ get_phrase('Assign role') }}</label>
        <select class="chosen-select" name="role_id" id="role_id" required>
            <option value="">{{ get_phrase('Select user role') }}</option>

            @foreach ($roles as $role)
                <option value="{{ $role->id }}" @selected($user->role_id == $role->id)>{{ $role->title }}</option>
            @endforeach
        </select>
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn ol-btn-outline-secondary">
            <span>{{ get_phrase('Update') }}</span>
        </button>
    </div>
</form>

@include('core.scripts')
@include('core.init-js')
