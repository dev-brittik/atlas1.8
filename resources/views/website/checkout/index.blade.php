@extends('layouts::website')

@section('content')
    <section class="wrapper bg-soft-primary">
        <div class="container pt-15 pb-3 text-center">
            <div class="row">
                <div class="col-sm-10 col-md-8 col-lg-6 col-xl-6 col-xxl-5 mx-auto">
                    <h1 class="display-1 mb-3">{{ get_phrase('Payment Checkout') }}</h1>
                    <nav class="d-inline-block" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ get_phrase('Home') }}</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('hire.us') }}">{{ get_phrase('Hire us') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ get_phrase('Checkout') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <section class="wrapper bg-light">
        <div class="container py-14 py-md-16">
            <form action="{{ route('checkout') }}" method="post" id="stripe-payment-form">@csrf
                <input type="hidden" name="gateway" value="stripe">
                <div class="row gx-lg-8 mb-10 gy-5">

                    @if (check_customer_requirement())
                        <div class="col-lg-6">
                            <div class="row gx-4">
                                <h2 class="fs-15 text-uppercase text-muted mb-3">{{ get_phrase('Your requirements') }}</h2>

                                @guest
                                    <div class="form-floating mb-4">
                                        <input type="email" id="email" name="email" class="form-control" placeholder="User email" required>
                                        <label for="email">{{ get_phrase('User email') }}</label>
                                    </div>
                                @endguest

                                <div class="form-select-wrapper mb-4">
                                    <select class="form-select" id="form-select" name="product_id" required>
                                        <option value="">{{ get_phrase('Choose a product') }}</option>

                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->title }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-floating mb-4">
                                    <textarea id="form_message" name="message" class="form-control" placeholder="Your message" style="height: 150px" required></textarea>
                                    <label for="form_message">{{ get_phrase('Your message') }}</label>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="col-lg-6 @if (!check_customer_requirement()) offset-lg-3 @endif">
                        <h2 class="fs-15 text-uppercase text-muted mb-3 @if (!check_customer_requirement()) text-center @endif">{{ get_phrase('Order summary') }}</h2>
                        @include('website::checkout.payment_details', ['payment_details' => $payment_details])
                    </div>

                    <div class="col-12 d-flex flex-column align-items-center">
                        <div class="form-check mb-4">
                            <input class="form-check-input" name="terms_condition" type="checkbox" value="1" id="terms_condition" required>
                            <label class="form-check-label" for="terms_condition">
                                {{ get_phrase('I confirm my acceptance of the') }}
                                <a href="{{ route('privacy.policy') }}" class="hover">{{ get_phrase('Terms and Conditions.') }}</a>
                            </label>
                        </div>
                        <div class="load-gateway">
                            <button type="submit" class="btn btn-primary rounded-pill btn-send mb-3 text-capitalize" id="stripe-pay-btn" disabled>{{ get_phrase('Pay with stripe') }}</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('js')
    <script>
        // we need this if there are multiple gateways
        $(document).ready(function() {
            $('.card').on('click', function() {
                let selectedGateway = $(this).attr('id');

                $('.card').removeClass('border-success border-dashed active')
                    .addClass('border-transparent');

                $(this).addClass('border-success border-dashed active')
                    .removeClass('border-transparent');

                $('input[name="gateway"]').val(selectedGateway);

                ajaxReq("{{ route('load.gateway') }}", 'get', {
                    gateway: selectedGateway
                });
            });
        });

        $('#terms_condition').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('#stripe-pay-btn').prop('disabled', !isChecked);
        });

        $('#stripe-payment-form').on('submit', function(e) {
            if (!$('#terms_condition').is(':checked')) {
                e.preventDefault();
                error('You must agree to the terms and policy before proceeding.');
            }
        });
    </script>
@endpush
