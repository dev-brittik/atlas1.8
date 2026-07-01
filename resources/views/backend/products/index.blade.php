@extends('layouts::backend')
@push('title', get_phrase('Products'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title">{{ get_phrase('All Products') }}</h4>

                <div class="d-flex gap-3">
                    <button type="button" class="btn ol-btn-outline-secondary" data-modal="modal" data-url="{{ route('manage.products.sort') }}" data-title="{{ get_phrase('Sort Products') }}" data-size="modal-lg">
                        <span class="fi fi-rr-apps-sort"></span>
                        <span>{{ get_phrase('Sort') }}</span>
                    </button>
                    
                    <button type="button" class="btn ol-btn-outline-secondary" data-modal="modal" data-url="{{ route('manage.products.create') }}" data-title="{{ get_phrase('Add Product') }}" data-size="modal-lg">
                        <span class="fi-rr-plus"></span>
                        <span>{{ get_phrase('Add Product') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5">

            <x-table-action :reference="$products" :search="route('manage.products')" :table="'products-table'" />

            <div class="row">
                <div class="col-md-12">
                    @if ($products->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table" id="products-table">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Title') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Price') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Topics') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Articles') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Documentation') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Status') }}</th>
                                        <th scope="col" class="text-center print-d-none">{{ get_phrase('Options') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($products as $product)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $loop->iteration }}</p>
                                            </th>

                                            <td>
                                                <a href="{{ route('manage.products.show', $product->slug) }}">
                                                    <div class="dAdmin_profile d-flex align-items-center min-w-200px">
                                                        <div class="dAdmin_profile_img">
                                                            <img class="img-fluid rounded-circle image-45" width="40" height="40" src="{{ get_image($product->icon) }}" />
                                                        </div>
                                                        <div class="ms-1 mt-1">
                                                            <h4 class="title fs-14px">{{ $product->title }}</h4>
                                                            <p class="sub-title2 text-12px">{{ $product->sub_title }}</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </td>


                                            <td class="mw-100">
                                                <p class="text-center">{{ currency($product->price) }}</p>
                                            </td>

                                            <td class="mw-100">
                                                <p class="text-center">{{ $product->topics->count() }}</p>
                                            </td>

                                            <td class="mw-100">
                                                <p class="text-center">{{ $product->articles->count() }}</p>
                                            </td>

                                            <td class="mw-100">
                                                <p class="text-center">
                                                    @if ($product->is_doc_visible)
                                                        <span class="badge bg-success">{{ get_phrase('Visible') }}</span>
                                                    @else
                                                        <span class="badge bg-danger">{{ get_phrase('Hidden') }}</span>
                                                    @endif
                                                </p>
                                            </td>

                                            <td class="mw-100">
                                                <div class="form-check form-switch d-flex justify-content-center">
                                                    <input class="form-check-input" type="checkbox" id="{{ $product->id }}" @checked($product->status) />
                                                </div>
                                            </td>

                                            <td class="print-d-none">
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent d-flex justify-content-center">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="{{ route('manage.products.show', $product->slug) }}">{{ get_phrase('View') }}</a></li>

                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="modal" data-url="{{ route('manage.products.edit', $product->id) }}" data-title="{{ get_phrase('Edit Product') }}" data-size="modal-lg">
                                                                {{ get_phrase('Edit') }}
                                                            </button>
                                                        </li>

                                                        <li>
                                                            <button type="button" class="dropdown-item" data-modal="alert" data-url="{{ route('manage.products.delete', $product->id) }}">
                                                                {{ get_phrase('Delete') }}
                                                            </button>
                                                        </li>

                                                        <li>
                                                            <button type="button" class="dropdown-item toggle-doc" data-id="{{ $product->id }}">{{ get_phrase($product->is_doc_visible ? 'Hide doc' : 'Visible doc') }}</button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <x-pagination :reference="$products" />
                    @else
                        @include('core.no_data')
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $('button.toggle-doc').on('click', function() {
                let productId = $(this).data('id');
                let isChecked = $(this).prop("checked");

                let res = ajaxReq("{{ route('manage.products.toggle') }}" + `/${productId}/doc`);
                setInterval(() => {
                    window.location.reload(1)
                }, 2000)
            });

            $(".form-check-input").on("change", function() {
                let productId = $(this).attr("id");
                ajaxReq("{{ route('manage.products.toggle') }}" + `/${productId}/status`);
            });
        });
    </script>
@endpush
