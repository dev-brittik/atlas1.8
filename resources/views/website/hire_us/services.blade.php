<div class="container">
    <div class="row align-items-center">
        @php
            $services_per_package = ceil(($services ? $services->count() : 0) / 2);
        @endphp

        <div class="col-lg-12 col-xl-4">
            <h2 class="fs-16 text-uppercase text-muted mb-3">{{ get_phrase('Get Our Services') }}</h2>
            <h3 class="display-4 mb-3">
                <span>{{ get_phrase('Custom services for') }}</span>
                <span class="rotator-fade text-primary">{{ implode(',', $products ?? ['No products']) }}</span>
            </h3>

            <p>{{ get_phrase('Perfectly crafted services tailored to meet your unique needs and goals.') }}</p>

            <div class="d-flex justify-content-between align-items-center flex-row-reverse mb-lg-5">
                <button type="submit" class="btn btn-primary rounded-pill mt-2">
                    {{ get_phrase('Make Purchase') }}
                </button>
                <p class="display-5 mb-0" id="total-service-price">{{ currency(0) }}</p>
            </div>
        </div>

        @if ($services_per_package > 0)
            @foreach ($services as $service)
                @if ($loop->first || $loop->iteration % $services_per_package == 1)
                    <div class="col-sm-12 col-md-6 col-lg-6 col-xl-4">
                        <div class="card p-5">
                @endif

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="id[]" value="{{ $service->id }}" id="service-{{ $service->id }}" />
                    <label class="form-check-label d-flex justify-content-between" for="service-{{ $service->id }}">
                        <span>{{ $service->title }}</span>
                        <span data-price="service-price">{{ $service->title == 'Custom Service' ? '+' : null }} {{ currency($service->price) }}</span>
                    </label>
                </div>

                @if ($loop->iteration % $services_per_package == 0 || $loop->last)
    </div>
</div>
@endif
@endforeach
@endif
</div>
</div>

<section class="wrapper bg-light pt-14">
    <div class="container pb-18">
        <div class="row gx-lg-8 gx-xl-12 gy-10">
            <div class="col-lg-12 mb-0">
                <h2 class="fs-15 text-uppercase text-primary mb-3 text-center">FAQ</h2>
                <h3 class="display-5 mb-4 text-center">Can’t find the answer you’re looking for?</h3>
                <p class="lead mb-6 text-center">We’ve gathered answers to the most common questions about our Envato products, including licensing, support, updates, and more. Still need help? Feel free to reach out — we’re here to assist you. </p>
            </div>


            <div class="col-lg-6">
                <div id="faq-left" class="accordion-wrapper">

                    <div class="accordion" id="faq-left">
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-0">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-0" aria-expanded="false" aria-controls="accordion-collapse-3-0">
                                    What kind of software do you offer on this website?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-0" class="collapse" aria-labelledby="accordion-heading-3-0" data-bs-parent="#faq-left" style="">
                                <div class="card-body">
                                    <p>We offer premium web-based software, including Laravel applications, admin panels, tools, and scripts – all listed on Envato (CodeCanyon).</p>
                                </div>
                            </div>
                        </div>
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-1">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-1" aria-expanded="false" aria-controls="accordion-collapse-3-1">
                                    Are all your products available on Envato?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-1" class="collapse" aria-labelledby="accordion-heading-3-1" data-bs-parent="#faq-left" style="">
                                <div class="card-body">
                                    <p>Yes, every product showcased here is linked to its official Envato product page for secure purchase and download.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-3">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-3" aria-expanded="false" aria-controls="accordion-collapse-3-3">
                                    Can I try the software before buying?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-3" class="collapse" aria-labelledby="accordion-heading-3-3" data-bs-parent="#faq-left">
                                <div class="card-body">
                                    <p>Each product comes with a live demo link. You can explore the features and UI before making a decision.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-4">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-4" aria-expanded="false" aria-controls="accordion-collapse-3-4">
                                    Do your products come with documentation?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-4" class="collapse" aria-labelledby="accordion-heading-3-4" data-bs-parent="#faq-left">
                                <div class="card-body">
                                    <p>Absolutely. All our software includes detailed documentation to help you install, configure, and use the product.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-5">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-5" aria-expanded="false" aria-controls="accordion-collapse-3-5">
                                    Do you offer installation support?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-5" class="collapse" aria-labelledby="accordion-heading-3-5" data-bs-parent="#faq-left">
                                <div class="card-body">
                                    <p>Yes. Basic installation help is available. For extended setup or customization, we offer paid services.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-6">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-6" aria-expanded="false" aria-controls="accordion-collapse-3-6">
                                    Can I request customization of your software?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-6" class="collapse" aria-labelledby="accordion-heading-3-6" data-bs-parent="#faq-left">
                                <div class="card-body">
                                    <p>Definitely! Just contact us with your requirements, and we’ll get back to you with a quote and timeline.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-7">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-7" aria-expanded="false" aria-controls="accordion-collapse-3-7">
                                    Are there any ongoing updates for your products?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-7" class="collapse" aria-labelledby="accordion-heading-3-7" data-bs-parent="#faq-right">
                                <div class="card-body">
                                    <p>Yes, we continuously update our products for compatibility, features, and improvements. Buyers receive free updates through Envato.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>


            <div class="col-lg-6">
                <div id="faq-right" class="accordion-wrapper">

                    <div class="accordion" id="faq-right">
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-8">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-8" aria-expanded="false" aria-controls="accordion-collapse-3-8">
                                    What kind of license do I need?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-8" class="collapse" aria-labelledby="accordion-heading-3-8" data-bs-parent="#faq-right">
                                <div class="card-body">
                                    <p>You can choose between a Regular or Extended license on Envato. For most personal or business use, the Regular license is enough.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-9">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-9" aria-expanded="false" aria-controls="accordion-collapse-3-9">
                                    What technologies are used in your products?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-9" class="collapse" aria-labelledby="accordion-heading-3-9" data-bs-parent="#faq-right">
                                <div class="card-body">
                                    <p>Most of our products are built using Laravel, PHP, Vue.js, Bootstrap, and other modern web technologies.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-10">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-10" aria-expanded="false" aria-controls="accordion-collapse-3-10">
                                    Can I use your software for multiple clients/projects?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-10" class="collapse" aria-labelledby="accordion-heading-3-10" data-bs-parent="#faq-right">
                                <div class="card-body">
                                    <p>Each Envato license is valid for a single end product. For multiple projects, you need to purchase multiple licenses.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-11">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-11" aria-expanded="false" aria-controls="accordion-collapse-3-11">
                                    How secure is your software?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-11" class="collapse" aria-labelledby="accordion-heading-3-11" data-bs-parent="#faq-right">
                                <div class="card-body">
                                    <p>We follow modern security standards during development and testing. Our Laravel-based products use built-in security features.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-12">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-12" aria-expanded="false" aria-controls="accordion-collapse-3-12">
                                    if I need help after purchase, how can I contact you?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-12" class="collapse" aria-labelledby="accordion-heading-3-12" data-bs-parent="#faq-right">
                                <div class="card-body">
                                    <p>You can reach us through the contact form on this website or through the support section on our Envato profile.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-13">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-13" aria-expanded="false" aria-controls="accordion-collapse-3-13">
                                    What is your refund policy?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-13" class="collapse" aria-labelledby="accordion-heading-3-13" data-bs-parent="#faq-right">
                                <div class="card-body">
                                    <p>Refunds are handled through Envato and are subject to their refund policy. We do our best to resolve issues before it comes to that.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card accordion-item">
                            <div class="card-header" id="accordion-heading-3-14">
                                <button class="collapsed" data-bs-toggle="collapse" data-bs-target="#accordion-collapse-3-14" aria-expanded="false" aria-controls="accordion-collapse-3-14">
                                    Future feature updates based on user feedback?
                                </button>
                            </div>
                            <div id="accordion-collapse-3-14" class="collapse" aria-labelledby="accordion-heading-3-14" data-bs-parent="#faq-right">
                                <div class="card-body">
                                    <p>Yes! We love feedback. If a feature is requested frequently, we consider it for future releases.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
