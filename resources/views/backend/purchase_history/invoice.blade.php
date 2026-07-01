@extends('layouts::backend')
@push('title', get_phrase('Invoice') . ' - ' . $invoice->invoice)

@section('content')
    <div class="row print-d-none">
        <div class="col-12">
            <div class="section-container">
                <h4 class="section-title d-flex align-items-center gap-3">
                    <a class="btn ol-btn-outline-secondary" href="{{ route('purchase.history') }}">
                        <i class="fi fi-rr-arrow-left"></i>
                        {{ get_phrase('Back') }}
                    </a>
                    {{ get_phrase('Purchase Invoice') }}
                </h4>
            </div>
        </div>
    </div>




    <div class="ol-card mb-30px" id="invoice">
        <div class="ol-card-body p-5">
            <div class="row mb-5">
                <div class="col-md-6">
                    <div class="mb-20px">
                        <h5 class="title fs-16px mb-10px text-capitalize">{{ get_phrase('Invoice') }}</h5>
                        <p class="sub-title fs-16px text-break">#{{ $invoice->invoice }}</p>
                    </div>
                    <ul class="">
                        <li class="row">
                            <span class="col-md-5 title fs-16px fw-normal text-capitalize">{{ get_phrase('Issue Date') }}</span>
                            <span class="col-md-7 mb-sm-3 mb-md-1 title2 fs-16px">{{ $invoice->created_at->format('d M Y') }}</span>
                        </li>

                        <li class="row">
                            <span class="col-md-5 title fs-16px fw-normal text-capitalize">{{ get_phrase('Purchase Date') }}</span>
                            <span class="col-md-7 mb-sm-3 mb-md-1 title2 fs-16px">{{ $invoice->created_at->format('d M Y') }}</span>
                        </li>
                    </ul>
                </div>

                <div class="col-md-6">
                    <h4 class="title fs-18px text-capitalize mb-20px">{{ get_phrase('Invoice To') }}</h4>
                    <ul class="">
                        <li class="row">
                            <span class="col-md-5 title fs-16px fw-normal text-capitalize">{{ get_phrase('Name') }}</span>
                            <span class="col-md-7 mb-sm-3 mb-md-1 title2 fs-16px">{{ $invoice->user->name }}</span>
                        </li>

                        <li class="row">
                            <span class="col-md-5 title fs-16px fw-normal text-capitalize">{{ get_phrase('Email') }}</span>
                            <span class="col-md-7 mb-sm-3 mb-md-1 title2 fs-16px">{{ $invoice->user->email }}</span>
                        </li>

                        <li class="row">
                            <span class="col-md-5 title fs-16px fw-normal text-capitalize">{{ get_phrase('Address') }}</span>
                            <span class="col-md-7 mb-sm-3 mb-md-1 title2 fs-16px">{{ $invoice->user->address }}</span>
                        </li>
                    </ul>
                </div>
            </div>


            <div class="invoice-table-wrap">
                <!-- Table  -->
                <div class="table-responsive">
                    <table class="table ol-table mb-3 text-nowrap">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{ get_phrase('Description') }}</th>
                                <th scope="col" class="text-center">{{ get_phrase('Reference') }}</th>
                                <th scope="col" class="text-center">{{ get_phrase('Discount') }}</th>
                                <th scope="col" class="text-center">{{ get_phrase('Price') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invoice->reference_items as $reference)
                                <tr>
                                    <td>{{ $loop->iteration }}.</td>
                                    <td>{{ $reference['title'] }}</td>
                                    <td class="text-center">{{ $invoice->reference() }}</td>
                                    <td class="text-center">{{ currency($reference['discount']) }}</td>
                                    <td class="text-center">{{ currency($reference['price']) }}</td>
                                </tr>
                            @endforeach

                            <tr>
                                <td></td>
                                <td colspan="3">{{ get_phrase('Total') }}</td>
                                <td class="text-center">{{ currency($invoice->total_unit_price()) }}</td>
                            </tr>

                            <tr>
                                <td></td>
                                <td colspan="3">{{ get_phrase('Discount') }}</td>
                                <td class="text-center">{{ currency($invoice->total_unit_discount()) }}</td>
                            </tr>

                            <tr>
                                <td></td>
                                <td colspan="3">{{ get_phrase('Payable') }}</td>
                                <td class="text-center">{{ currency($invoice->payable_amount) }}</td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <p>
                        <span>{{ get_phrase('Visit Website :') }}</span>
                        <a href="{{ config('app.url') }}" class="text-primary">{{ config('app.name') }}</a>
                    </p>
                    <button data-btn="pdf" data-table="invoice" class="btn ol-btn-light-primary ol-btn-rounded print-d-none">{{ get_phrase('Print') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection
