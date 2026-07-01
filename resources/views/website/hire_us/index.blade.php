@extends('layouts::website')

@section('content')
    <section class="wrapper bg-soft-primary">
        <div class="container pt-15 pb-3 text-center">
            <div class="row">
                <div class="col-sm-10 col-md-8 col-lg-6 col-xl-6 col-xxl-5 mx-auto">
                    <h1 class="display-1 mb-3">{{ get_phrase('Our Services') }}</h1>
                    <nav class="d-inline-block" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ get_phrase('Home') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('hire.us') }}">{{ get_phrase('Services') }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>


    <section class="wrapper bg-light pb-11">
        <div class="container pb-11" id="products-wrapper"></div>

        <div class="our-services pb-13">

            <h2 class="fs-16 text-uppercase text-center text-muted mb-3">{{ get_phrase('Pricing Packages') }}</h2>
            <h3 class="display-4 text-center mb-5">{{ get_phrase('Choose suitable package') }}</h3>

            <div class="container">
                <div class="row" id="package-cards">
                    @include('website::hire_us.packages')
                </div>
            </div>

            <div id="custom-services">
                <form action="{{ route('purchase.service') }}" method="post">@csrf
                    @include('website::hire_us.services')
                </form>
            </div>
        </div>

    </section>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $('#products-wrapper').on('click', 'button', function() {
                $('#products-wrapper button').removeClass('btn-primary text-white').addClass('btn-soft-ash');
                $(this).removeClass('btn-soft-ash').addClass('btn-primary text-white');

                let route = "{{ route('fetch.package.services') }}";
                let data = {
                    product_id: $(this).attr('id')
                };

                ajaxReq(route, 'get', data);
            });

            $(document).on("change", ".form-check-input", function() {
                let total = 0;

                $(".form-check-input:checked").each(function() {
                    let price = parseFloat($(this).closest('.form-check').find('[data-price]').text().replace(/[^0-9.]/g, '')) || 0;
                    total += price;
                });

                $("#total-service-price").text('$' + total.toFixed(2));
            });
        });
    </script>
@endpush
