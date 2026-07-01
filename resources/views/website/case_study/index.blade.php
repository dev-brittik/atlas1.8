@extends('layouts::website')

@section('content')
    <section class="wrapper bg-gray">
        <div class="container pt-15 pb-3 text-center">
            <div class="row">
                <div class="col-sm-10 col-md-8 col-lg-6 col-xl-6 col-xxl-5 mx-auto">
                    <h1 class="display-1 mb-3">{{ get_phrase('Case Study') }}</h1>
                    <nav class="d-inline-block" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ get_phrase('Home') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('case.study') }}">{{ get_phrase('Case Study') }}</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>



    <section class="wrapper bg-light pb-11">
        <div class="container pt-9 pt-md-11">

            <div class="row">

                @forelse ($case_studies as $case_study)
                    <div class="col-md-4 py-3">
                        <article>
                            <div class="card">
                                <figure class="card-img-top overlay overlay-1 hover-scale">
                                    <a href="{{ route('case.study.show', $case_study->slug) }}" class="content-thumbnail-sm">
                                        <img src="{{ get_image($case_study->thumbnail) }}" alt="case-study-{{ $case_study->slug }}">
                                        <span class="bg"></span>
                                    </a>
                                    <figcaption>
                                        <h5 class="from-top mb-0">{{ get_phrase('See Project') }}</h5>
                                    </figcaption>
                                </figure>


                                <div class="card-body p-5">
                                    <div class="post-header">
                                        <h2 class="post-title h3 mt-1 mb-3">
                                            <a class="link-dark" href="{{ route('case.study.show', $case_study->slug) }}">{{ $case_study->title }}</a>
                                        </h2>
                                    </div>
                                    <div class="post-content">
                                        <p class="ellipsis-3">{{ $case_study->description }}</p>
                                        <a href="{{ route('case.study.show', $case_study->slug) }}" class="more hover link-purple">{{ get_phrase('See Project') }}</a>
                                    </div>
                                </div>

                            </div>
                        </article>
                    </div>
                @empty
                    @include('website::no_data')
                @endforelse

                {{ $case_studies->links('vendor.pagination.default') }}
            </div>
        </div>

    </section>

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
@endsection
