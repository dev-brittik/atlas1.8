@extends('layouts::backend')
@push('title', get_phrase('Purchase History'))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="section-container py-4">
                <h4 class="section-title">{{ get_phrase('Purchase History') }}</h4>
            </div>
        </div>
    </div>


    <div class="ol-card">
        <div class="ol-card-body mb-5">

            <x-table-action :reference="$purchase_history" :search="route('purchase.history')" :table="'purchase_history'" />

            <div class="row">
                <div class="col-md-12">
                    @if ($purchase_history->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table" id="purchase_history">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ get_phrase('Customer') }}</th>
                                        <th scope="col" class="text-center" colspan="2">{{ get_phrase('Purchased') }}</th>
                                        <th scope="col" class="text-center" colspan="3">{{ get_phrase('Summary') }}</th>
                                        <th scope="col" class="text-center">{{ get_phrase('Paid Amount') }}</th>
                                        <th scope="col" class="text-center print-d-none">{{ get_phrase('Options') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($purchase_history as $purchased)
                                        <tr>
                                            <th scope="row">
                                                <p class="row-number">{{ $loop->iteration }}</p>
                                            </th>

                                            <td class="w-300">
                                                <div class="d-flex align-items-center">
                                                    <div class="img">
                                                        <img class="img-fluid rounded-circle image-45" width="40" height="40" src="{{ get_image($purchased->user->photo) }}" />
                                                    </div>
                                                    <div class="ms-1 mt-1">
                                                        <h4 class="title fs-14px">{{ $purchased->user->name }}</h4>
                                                        <p class="sub-title2 text-12px">{{ $purchased->user->email }}</p>
                                                    </div>
                                                </div>
                                            </td>


                                            <td class="text-center">
                                                <span class="badge bg-primary">{{ $purchased->reference() }}</span>
                                            </td>
                                            <td>
                                                <small> - {{ $purchased->reference_items(true) }}</small>
                                            </td>

                                            <td class="mw-120">
                                                <p class="sub-title2 text-12px text-center">{{ get_phrase('Discount') }}</p>
                                                <p class="sub-title2 text-12px text-center">{{ currency($purchased->discount) }}</p>
                                            </td>


                                            <td class="mw-120">
                                                <p class="sub-title2 text-12px text-center">{{ get_phrase('Tax') }}</p>
                                                <p class="sub-title2 text-12px text-center">{{ currency($purchased->tax) }}</p>
                                            </td>

                                            <td class="mw-120">
                                                <p class="sub-title2 text-12px text-center">{{ get_phrase('Commission') }}</p>
                                                <p class="sub-title2 text-12px text-center">{{ currency($purchased->commission) }}</p>
                                            </td>

                                            <td class="mw-120">
                                                <p class="text-center">{{ currency($purchased->payable_amount) }}</p>
                                            </td>

                                            <td class="print-d-none">
                                                <div class="dropdown ol-icon-dropdown ol-icon-dropdown-transparent d-flex justify-content-center">
                                                    <button class="btn ol-btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <span class="fi-rr-menu-dots-vertical"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('purchase.history.invoice', $purchased->invoice) }}">
                                                                {{ get_phrase('View') }}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>


                        <x-pagination :reference="$purchase_history" />
                    @else
                        @include('core.no_data')
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
