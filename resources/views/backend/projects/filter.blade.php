@php
    $query_params = request()->query(); 
    $has_filters = count($query_params) > 0;
@endphp

<div class="custom-dropdown dropdown-filter @if ($has_filters) active @endif">
    <button class="dropdown-header btn ol-btn-light">
        <i class="fi-rr-filter me-2"></i>
        {{ get_phrase('Filter') }}

        @if ($has_filters)
            <span class="text-12px">({{ $has_filters }})</span>
        @endif
    </button>
    <ul class="dropdown-list w-250px">
        <li>
            <form id="filter-dropdown" action="{{ route('projects') }}" method="get">
                <div class="filter-option d-flex flex-column gap-3">
                    <div>
                        <label for="status" class="form-label ol-form-label">{{ get_phrase('Status') }}</label>
                        <select class="form-control ol-select2" name="status">
                            <option value="all" @selected(request()->query('status') == 'all')>{{ get_phrase('All') }}</option>
                            <option value="pending" @selected(request()->query('status') == 'pending')>{{ get_phrase('Pending') }}</option>
                            <option value="in-progress" @selected(request()->query('status') == 'in-progress')>{{ get_phrase('In progress') }}</option>
                            <option value="completed" @selected(request()->query('status') == 'completed')>{{ get_phrase('Completed') }}</option>
                            <option value="archived" @selected(request()->query('status') == 'archived')>{{ get_phrase('Archived') }}</option>
                        </select>
                    </div>
                </div>
                
                <div class="filter-button d-flex justify-content-end align-items-center mt-3">
                    <button type="submit" class="ol-btn-primary">{{ get_phrase('Apply') }}</button>
                </div>
            </form>
        </li>
    </ul>
</div>