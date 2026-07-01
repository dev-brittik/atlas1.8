@php
    $query_params = request()->query(); 
    $has_filters = count($query_params) > 0;
    $products = App\Models\Product::where('status', 1)->orderBy('order','asc')->get()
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
            <form id="filter-dropdown" action="{{ route('pages') }}" method="get">
                <div class="filter-option d-flex flex-column gap-3">

                    <div>
                        <label for="product" class="form-label ol-form-label">{{ get_phrase('Type') }}</label>
                        <select class="form-control ol-select2" name="type">
                            <option value="all" @selected(request()->query('type') == 'all')>{{ get_phrase('All') }}</option>
                            <option value="website" @selected(request()->query('type') == 'website')>{{ get_phrase('Website') }}</option>
                            <option value="product" @selected(request()->query('type') == 'product')>{{ get_phrase('Product') }}</option>
                        </select>
                    </div>

                    <div>
                        <label for="product" class="form-label ol-form-label">{{ get_phrase('Product') }}</label>
                        <select class="form-control ol-select2" name="product">
                            <option value="all" @selected(request()->query('product') == 'all')>{{ get_phrase('All') }}</option>

                            @foreach($products as $product)
                                <option value="{{ $product->slug }}" @selected(request()->query('product') == $product->slug)>{{ $product->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label for="content" class="form-label ol-form-label">{{ get_phrase('Content') }}</label>
                        <select class="form-control ol-select2" name="content">
                            <option value="all" @selected(request()->query('content') == 'all')>{{ get_phrase('All') }}</option>
                            <option value="general" @selected(request()->query('content') == 'general')>{{ get_phrase('General') }}</option>
                            <option value="html-block" @selected(request()->query('content') == 'html-block')>{{ get_phrase('Html Block') }}</option>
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