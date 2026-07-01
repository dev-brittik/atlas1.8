<form action="{{ route('users.create') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="user-name" class="form-label required">{{ get_phrase('Name') }}</label>
        <input type="text" name="name" class="form-control" id="user-name" required>
    </div>


    <div class="mb-3">
        <label for="user-email" class="form-label required">{{ get_phrase('Email') }}</label>
        <input type="email" name="email" class="form-control" id="user-email" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label required">{{ get_phrase('Password') }}</label>
        <input type="password" name="password" class="form-control" id="password" required>
    </div>

    <div class="mb-3">
        <label for="role_id" class="form-label required">{{ get_phrase('Assign role') }}</label>
        <select class="chosen-select" name="role_id" id="role_id" required>
            <option value="">{{ get_phrase('Select user role') }}</option>

            @foreach ($roles as $role)
                <option value="{{ $role->id }}">{{ $role->title }}</option>
            @endforeach
        </select>
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn ol-btn-outline-secondary">
            <span>{{ get_phrase('Save') }}</span>
        </button>
    </div>
</form>

@include('core.scripts')
@include('core.init-js')
