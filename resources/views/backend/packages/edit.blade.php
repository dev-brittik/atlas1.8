<form action="{{ route('packages.update', $package->id) }}" method="post">@csrf
    <div class="row">

        <div class="mb-3">
            <label for="title" class="form-label required">{{ get_phrase('Title') }}</label>
            <input type="text" name="title" value="{{ $package->title }}" id="title" class="form-control" required />
        </div>

        <div class="mb-3">
            <label for="sub_title" class="form-label">{{ get_phrase('Sub Title') }}</label>
            <input type="text" name="sub_title" value="{{ $package->sub_title }}" id="sub_title" class="form-control" />
        </div>

        <div class="mb-3">
            <label for="price" class="form-label required">{{ get_phrase('Price') }}</label>
            <input type="number" name="price" value="{{ $package->price }}" id="price" class="form-control" required />
        </div>

        <div class="mb-3">
            <label for="discount" class="form-label">{{ get_phrase('Discount') }}</label>
            <input type="number" name="discount" value="{{ $package->discount }}" id="discount" class="form-control" />
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn ol-btn-outline-secondary">
                <span>{{ get_phrase('Update') }}</span>
            </button>
        </div>
    </div>
</form>

@include('core.init-js')
@include('core.scripts')
