@extends('layouts::website')

@section('content')
    <section class="wrapper overflow-hidden">
        <div class="container pt-19 pt-md-21 text-center position-relative">
            <div class="position-absolute" style="top: -15%; left: 50%; transform: translateX(-50%);" data-cue="fadeIn">
                <img src="{{ asset('assets/frontend/theme_1/img/photos/blurry.png') }}" alt="background">
            </div>
            <div class="row position-relative">
                <div class="col-lg-8 col-xxl-7 mx-auto position-relative">
                    <div class="position-absolute shape grape w-5 d-none d-lg-block" style="top: -5%; left: -15%;" data-cue="fadeIn" data-delay="1500">
                        <img src="{{ asset('assets/frontend/theme_1/img/svg/pie.svg') }}" class="svg-inject icon-svg w-100 h-100" alt="background-element" />
                    </div>
                    <div class="position-absolute shape violet w-10 d-none d-lg-block" style="bottom: 30%; left: -20%;" data-cue="fadeIn" data-delay="1500">
                        <img src="{{ asset('assets/frontend/theme_1/img/svg/scribble.svg') }}" class="svg-inject icon-svg w-100 h-100" alt="background-element" />
                    </div>
                    <div class="position-absolute shape fuchsia w-6 d-none d-lg-block" style="top: 0%; right: -25%; transform: rotate(70deg);" data-cue="fadeIn" data-delay="1500">
                        <img src="{{ asset('assets/frontend/theme_1/img/svg/tri.svg') }}" class="svg-inject icon-svg w-100 h-100" alt="background-element" />
                    </div>
                    <div class="position-absolute shape yellow w-6 d-none d-lg-block" style="bottom: 25%; right: -17%;" data-cue="fadeIn" data-delay="1500">
                        <img src="{{ asset('assets/frontend/theme_1/img/svg/circle.svg') }}" class="svg-inject icon-svg w-100 h-100" alt="background-element" />
                    </div>
                    <div data-cues="slideInDown" data-group="page-title">
                        <h1 class="display-1 fs-64 mb-5 mx-md-10 mx-lg-0">{{ get_phrase('Software that drives your business forward') }}<br>
                            <span class="rotator-fade text-primary">{{ implode(',', ['Directory Listing', 'E-Learning Platform', 'Project Manager', 'Social Network', 'E-commerce']) }}</span>
                        </h1>
                        <p class="lead fs-24 mb-8">{{ get_phrase('We blend imagination with innovation to create purposeful, high-impact digital products for modern businesses.') }}</p>
                    </div>
                    <div class="d-flex justify-content-center" data-cues="slideInDown" data-delay="600">
                        <span><a href="{{ route('products') }}" class="btn btn-lg btn-primary rounded-xl mx-1">{{ get_phrase('See Products') }}</a></span>
                        <span><a href="https://www.support.creativeitem.com" class="btn btn-lg btn-fuchsia rounded-xl mx-1">{{ get_phrase('Contact Us') }}</a></span>
                    </div>
                </div>
            </div>
        </div>


        <div class="container-fluid px-xl-0 pt-16 pt-md-18 pb-18 pb-md-20">
            <div class="swiper-container swiper-auto nav-color nav-bottom nav-far" data-margin="40" data-nav="true" data-centered="true" data-loop="true" data-items-auto="true">
                <div class="swiper overflow-visible">
                    <div class="swiper-wrapper">

                        @php $banners = DB::table('files')->where('type', 'banner')->get(); @endphp

                        @foreach ($banners as $banner)
                            <div class="swiper-slide">
                                <figure class="rounded-xl shadow-xl">
                                    <img src="{{ get_image($banner->name) }}" alt="product-banner" />
                                    <a class="item-link" href="./single-project.html"><i class="uil uil-arrow-up-right"></i></a>
                                </figure>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>


        <div class="container pt-6">
            <div class="row">
                <div class="col-md-11 col-lg-8 col-xl-7 col-xxl-6 mx-auto text-center">
                    <h2 class="display-2 mb-4">{{ get_phrase('Services for your business') }}</h2>
                    <p class="lead fs-lg mb-11">{{ get_phrase('We create smart digital solutions that streamline operations and drive growth.') }}</p>
                </div>
            </div>


            <div class="row gx-md-8 gy-8 text-center mb-14 mb-md-17">
                <div class="col-md-6 col-lg-3">
                    <div class="svg-bg svg-bg-lg bg-white rounded-xl shadow-xl mb-6">
                        <img src="{{ asset('assets/frontend/theme_1/img/icons/solid/pen-tool.svg') }}" class="svg-inject icon-svg solid-duo text-grape-fuchsia" alt="icon" />
                    </div>
                    <h3>{{ get_phrase('Web Design') }}</h3>
                    <p class="mb-3">{{ get_phrase('Conversion-focused websites designed to elevate your brand and grow your business.') }}</p>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="svg-bg svg-bg-lg bg-white rounded-xl shadow-xl mb-6">
                        <img src="{{ asset('assets/frontend/theme_1/img/icons/solid/seo-2.svg') }}" class="svg-inject icon-svg solid-duo text-grape-fuchsia" alt="icon" />
                    </div>
                    <h3>{{ get_phrase('Digital Marketing') }}</h3>
                    <p class="mb-3">{{ get_phrase('Result-driven strategies to increase visibility, attract leads, and drive measurable business growth.') }}</p>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="svg-bg svg-bg-lg bg-white rounded-xl shadow-xl mb-6">
                        <img src="{{ asset('assets/frontend/theme_1/img/icons/solid/shopping-basket.svg') }}" class="svg-inject icon-svg solid-duo text-grape-fuchsia" alt="icon" />
                    </div>
                    <h3>{{ get_phrase('UX & UI') }}</h3>
                    <p class="mb-3">{{ get_phrase('Designs that enhance digital experience, user engagement, and operational efficiency.') }}</p>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="svg-bg svg-bg-lg bg-white rounded-xl shadow-xl mb-6">
                        <img src="{{ asset('assets/frontend/theme_1/img/icons/solid/server.svg') }}" class="svg-inject icon-svg solid-duo text-grape-fuchsia" alt="icon" />
                    </div>
                    <h3>{{ get_phrase('Custom Application') }}</h3>
                    <p class="mb-3">{{ get_phrase('Scalable, business-specific applications designed to solve challenges and optimize operations.') }}</p>
                </div>

            </div>
        </div>
    </section>

    <section class="wrapper pattern-wrapper bg-image section-frame" data-image-src="{{ asset('assets/frontend/theme_1/img/pattern.png') }}">
        <div class="container pt-15 pt-md-17 pb-16 pb-md-18">
            <div class="row gx-lg-0 gy-10 align-items-center mb-18">
                <div class="col-lg-6 order-lg-2 ms-lg-auto">
                    <div class="card rounded-xl me-lg-6 bg-pale-grape">
                        <div class="card-body p-6">
                            <div class="d-flex flex-row w-100">
                                <div>
                                    <span class="icon btn btn-block btn-lg shadow-xl rounded-xl btn-white pe-none me-4"><span class="number text-grape">01</span></span>
                                </div>
                                <div>
                                    <h3 class="mb-1 text-grape">Collect Ideas</h3>
                                    <p class="mb-0">Discover Needs and Define Strategic Objectives.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card rounded-xl ms-lg-13 mt-6 bg-pale-fuchsia">
                        <div class="card-body p-6">
                            <div class="d-flex flex-row w-100">
                                <div>
                                    <span class="icon btn btn-block btn-lg shadow-xl rounded-xl btn-white pe-none me-4"><span class="number text-fuchsia">02</span></span>
                                </div>
                                <div>
                                    <h3 class="mb-1 text-fuchsia">Data Analysis</h3>
                                    <p class="mb-0">Analyze Insights to Guide Smarter Business Decisions.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card rounded-xl mx-lg-6 mt-6 bg-pale-green">
                        <div class="card-body p-6">
                            <div class="d-flex flex-row w-100">
                                <div>
                                    <span class="icon btn btn-block btn-lg shadow-xl rounded-xl btn-white pe-none me-4"><span class="number text-green">03</span></span>
                                </div>
                                <div>
                                    <h3 class="mb-1 text-green">Finalize Product</h3>
                                    <p class="mb-0">Deliver High-Quality Solutions Ready for Market Launch.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-lg-5 text-inverse">
                    <h2 class="display-2 mb-3 text-white">{{ get_phrase('How We Deliver Results') }}</h2>
                    <p class="lead fs-lg pe-lg-5">{{ get_phrase('From discovery to delivery, we work with you to create digital solutions that truly perform.') }}</p>
                    <p class="mb-6">{{ get_phrase('We follow a proven process focused on clarity, collaboration, and efficiency. Every project starts with understanding your business goals.') }}</p>
                </div>
            </div>

            <div class="row gx-lg-0 gy-10 align-items-center text-inverse">
                <div class="col-lg-6">
                    <figure><img class="img-auto" src="{{ theme_path('img/homepage/our-solutions.png') }}" alt="solution-graphics" /></figure>
                </div>
                <div class="col-lg-5 ms-lg-auto">
                    <h2 class="display-2 mb-3 text-white">Our Solutions</h2>
                    <p class="lead fs-lg pe-lg-5">We design thoughtful solutions that align with your business goals and support scalable, long-term growth.</p>
                    <p class="mb-6">We create strategic, scalable solutions that solve real business challenges and help you grow with confidence in a competitive digital world.</p>
                    <div class="row align-items-center counter-wrapper gy-6">
                        <div class="col-md-6">
                            <h3 class="counter counter-lg mb-1 text-white">99.7%</h3>
                            <h5 class="mb-1 text-white">Customer Satisfaction</h5>
                            <span class="ratings five text-red"></span>
                        </div>

                        <div class="col-md-6">
                            <h3 class="counter counter-lg mb-1 text-white">4x</h3>
                            <h5 class="mb-1 text-white">New Visitors</h5>
                            <span class="ratings five"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="wrapper overflow-hidden">
        <div class="container py-15 py-md-17">
            <div class="row">
                <div class="col-md-11 col-lg-8 col-xl-7 col-xxl-6 mx-auto text-center">
                    <h2 class="display-2 mb-4">What makes us different?</h2>
                    <p class="lead fs-lg mb-11">We blend strategy, design, and technology to deliver solutions that truly align with your business objectives.</p>
                </div>
            </div>

            <div class="row gx-lg-0 gy-10 align-items-center mb-15 mb-md-17">
                <div class="col-lg-7 position-relative">
                    <div class="position-absolute" style="top: 50%; left: 50%; width: 140%; height: auto; transform: translate(-50%,-50%); z-index:-1"><img class="w-100" src="{{ asset('assets/frontend/theme_1/img/photos/blurry.png') }}" alt="gradien-shade"></div>
                    <figure><img src="{{ theme_path('img/homepage/process-1.png') }}" alt="banner-1" /></figure>
                </div>

                <div class="col-lg-4 ms-auto">
                    <div class="d-flex flex-row mb-6">
                        <div>
                            <div class="svg-bg bg-white rounded-xl shadow-xl me-5">
                                <img src="{{ asset('assets/frontend/theme_1/img/icons/solid/puzzle.svg') }}" class="svg-inject icon-svg solid-duo text-grape-fuchsia" alt="icon" />
                            </div>
                        </div>
                        <div>
                            <h4 class="mb-1">Research</h4>
                            <p class="mb-0">A depth market study is at our heart of our production. We focus on the solution to people's problems.</p>
                        </div>
                    </div>
                    <div class="d-flex flex-row mb-6">
                        <div>
                            <div class="svg-bg bg-white rounded-xl shadow-xl me-5">
                                <img src="{{ asset('assets/frontend/theme_1/img/icons/solid/pen-tool.svg') }}" class="svg-inject icon-svg solid-duo text-grape-fuchsia" alt="icon" />
                            </div>
                        </div>
                        <div>
                            <h4 class="mb-1">Technology</h4>
                            <p class="mb-0">Most advanced technologies are used in our products and have always been updated with the latest trends.</p>
                        </div>
                    </div>
                    <div class="d-flex flex-row mb-6">
                        <div>
                            <div class="svg-bg bg-white rounded-xl shadow-xl me-5">
                                <img src="{{ asset('assets/frontend/theme_1/img/icons/solid/share.svg') }}" class="svg-inject icon-svg solid-duo text-grape-fuchsia" alt="icon" />
                            </div>
                        </div>
                        <div>
                            <h4 class="mb-1">Responsive Website</h4>
                            <p class="mb-0">We design responsive websites that adapt seamlessly across all devices and screens.</p>
                        </div>
                    </div>
                    <div class="d-flex flex-row">
                        <div>
                            <div class="svg-bg bg-white rounded-xl shadow-xl me-5">
                                <img src="{{ asset('assets/frontend/theme_1/img/icons/solid/share.svg') }}" class="svg-inject icon-svg solid-duo text-grape-fuchsia" alt="icon" />
                            </div>
                        </div>
                        <div>
                            <h4 class="mb-1">Data Security</h4>
                            <p class="mb-0">There is no compromise with our customers' data security, even a single bit.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row gx-lg-0 gy-10 align-items-center">
                <div class="col-lg-7 position-relative order-lg-2">
                    <div class="position-absolute" style="top: 50%; left: 50%; width: 140%; height: auto; transform: translate(-50%,-50%); z-index: -1"><img class="w-100" src="{{ asset('assets/frontend/theme_1/img/photos/blurry.png') }}" alt="gradient-shade"></div>
                    <figure><img src="{{ theme_path('img/homepage/process-2.png') }}" alt="banne-2" /></figure>
                </div>
                <div class="col-lg-4 me-auto">
                    <div class="d-flex flex-row mb-6">
                        <div>
                            <div class="svg-bg bg-white rounded-xl shadow-xl me-5">
                                <img src="{{ asset('assets/frontend/theme_1/img/icons/solid/devices.svg') }}" class="svg-inject icon-svg solid-duo text-grape-fuchsia" alt="icon" />
                            </div>
                        </div>
                        <div>
                            <h4 class="mb-1">Testing</h4>
                            <p class="mb-0">Every release of our products is adequately examined with multiple levels concerning bugs and user experience.</p>
                        </div>
                    </div>
                    <div class="d-flex flex-row mb-6">
                        <div>
                            <div class="svg-bg bg-white rounded-xl shadow-xl me-5">
                                <img src="{{ asset('assets/frontend/theme_1/img/icons/solid/devices.svg') }}" class="svg-inject icon-svg solid-duo text-grape-fuchsia" alt="icon" />
                            </div>
                        </div>
                        <div>
                            <h4 class="mb-1">Continuous Update</h4>
                            <p class="mb-0">Our products are updated with new features and bug fixes regularly.</p>
                        </div>
                    </div>
                    <div class="d-flex flex-row mb-6">
                        <div>
                            <div class="svg-bg bg-white rounded-xl shadow-xl me-5">
                                <img src="{{ asset('assets/frontend/theme_1/img/icons/solid/safe.svg') }}" class="svg-inject icon-svg solid-duo text-grape-fuchsia" alt="icon" />
                            </div>
                        </div>
                        <div>
                            <h4 class="mb-1">Documentation</h4>
                            <p class="mb-0">We properly described every single module of our products, which makes our customers' lives easy.</p>
                        </div>
                    </div>
                    <div class="d-flex flex-row">
                        <div>
                            <div class="svg-bg bg-white rounded-xl shadow-xl me-5">
                                <img src="{{ asset('assets/frontend/theme_1/img/icons/solid/globe-2.svg') }}" class="svg-inject icon-svg solid-duo text-grape-fuchsia" alt="icon" />
                            </div>
                        </div>
                        <div>
                            <h4 class="mb-1">Customer Support</h4>
                            <p class="mb-0">Customers can ask us questions anytime, and we are committed to answering them on time.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-11 col-lg-8 col-xl-7 col-xxl-6 mx-auto text-center">
                    <h2 class="display-2 mb-4">Smart Ideas. Powerful Solutions. Real Results.</h2>
                    <p class="lead fs-lg mb-11">Turning intelligent ideas into impactful solutions that support your business vision and deliver real-world success.</p>
                </div>
            </div>
        </div>

        <div class="swiper-container swiper-auto swiper-auto-xs mb-8" data-margin="40" data-nav="false" data-dots="false" data-centered="true" data-loop="true" data-items-auto="true" data-autoplay="true" data-autoplaytime="1" data-drag="false" data-resizeupdate="false" data-speed="7000">
            <div class="swiper overflow-visible pe-none">
                <div class="swiper-wrapper ticker">

                    @php
                        $screenshots = DB::table('files')->where('type', 'screenshot')->get();
                        $count = $screenshots->count();
                    @endphp

                    @foreach ($screenshots as $key => $screenshot)
                        @if ($key == $count / 2)
                            @break
                        @endif

                        <div class="swiper-slide">
                            <figure class="rounded-xl shadow-xl">
                                <img src="{{ get_image($screenshot->name) }}" alt="app-screenshot" />
                            </figure>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="swiper-container swiper-auto swiper-auto-xs" data-margin="40" data-nav="false" data-dots="false" data-centered="true" data-loop="true" data-items-auto="true" data-autoplay="true" data-autoplaytime="1" data-drag="false" data-resizeupdate="false" data-speed="7000">
            <div class="swiper overflow-visible pe-none" dir="rtl">
                <div class="swiper-wrapper ticker">
                    @php
                        $screenshots = DB::table('files')->where('type', 'screenshot')->get();
                        $count = $screenshots->count();
                    @endphp

                    @foreach ($screenshots as $key => $screenshot)
                        @if ($key < $count / 2)
                            @continue
                        @endif

                        <div class="swiper-slide">
                            <figure class="rounded-xl shadow-xl">
                                <img src="{{ get_image($screenshot->name) }}" alt="app-screenshot" />
                            </figure>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="text-center mt-8 mb-15 mb-md-18 mb-lg-25">
            <a class="btn btn-lg btn-primary rounded-xl" href="{{ route('products') }}">See Our Projects</a>
        </div>
    </section>

    <section class="wrapper pattern-wrapper bg-image section-frame" data-image-src="{{ asset('assets/frontend/theme_1/img/pattern.png') }}">
        <div class="container py-14 pt-md-16 pt-lg-0 pb-md-12">
            <div class="row text-center mb-13">
                <div class="col-lg-12 mx-auto">
                    <div class="mt-lg-n23 mt-xl-n21">
                        <section class="ci-elite-section">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="elite-img-title-wrap">
                                            <div class="elite-image">
                                                <img class="image" src="{{ asset('assets/frontend/theme_1/img/homepage/elite-image.png') }}" alt="">
                                            </div>
                                            <h2 class="elite-title">Power Elite Author</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="elite-category-cards">
                                            <div class="elite-category-card">
                                                <div class="elite-category-card-logo">
                                                    <img class="logo" src="{{ asset('assets/frontend/theme_1/img/homepage/elite-logo1.png') }}" alt="">
                                                </div>
                                                <h4 class="elite-category-card-title">Weekly Top Seller</h4>
                                            </div>
                                            <div class="elite-category-card">
                                                <div class="elite-category-card-logo">
                                                    <img class="logo" src="{{ asset('assets/frontend/theme_1/img/homepage/elite-logo2.png') }}" alt="">
                                                </div>
                                                <h4 class="elite-category-card-title">Monthly Top Seller</h4>
                                            </div>
                                            <div class="elite-category-card">
                                                <div class="elite-category-card-logo">
                                                    <img class="logo" src="{{ asset('assets/frontend/theme_1/img/homepage/elite-logo3.png') }}" alt="">
                                                </div>
                                                <h4 class="elite-category-card-title">Features Author</h4>
                                            </div>
                                            <div class="elite-category-card">
                                                <div class="elite-category-card-logo">
                                                    <img class="logo" src="{{ asset('assets/frontend/theme_1/img/homepage/elite-logo4.png') }}" alt="">
                                                </div>
                                                <h4 class="elite-category-card-title">Author Level 12</h4>
                                            </div>
                                            <!-- Without a tag -> if you need -->
                                            <div class="elite-category-card">
                                                <div class="elite-category-card-logo">
                                                    <img class="logo" src="{{ asset('assets/frontend/theme_1/img/homepage/elite-logo5.png') }}" alt="">
                                                </div>
                                                <h4 class="elite-category-card-title">Features Item</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
            <div class="row gx-md-8 gx-lg-12 gy-6 gy-lg-0 mb-13">

                <div class="col-lg-6">
                    <h1 class="display-2 mb-0 text-white">We craft award-winning digital designs powered by creativity and purpose.</h1>
                </div>
                <div class="col-lg-6">
                    <p class="lead fs-lg mb-3 text-inverse">Creativeitems is more than a software company — it’s your strategic digital partner, delivering impactful web solutions through creativity and innovation that strengthen brands, engage customers, and support sustainable business growth across
                        every digital touchpoint.</p>
                    <a href="{{ route('about.us') }}" class="more link-white hover">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <section class="overflow-hidden">
        <div class="container pt-18 pt-md-20 pb-5 pb-md-7">
            <div class="row gx-lg-8 gx-xl-12 gy-10 align-items-center mb-15 mb-md-17">
                <div class="col-lg-7 position-relative">
                    <div class="position-absolute d-none d-md-block" style="top: 50%; left: 50%; width: 130%; height: auto; transform: translate(-50%,-50%); z-index:-1"><img class="w-100" src="{{ asset('assets/frontend/theme_1/img/photos/blurry.png') }}" alt="gradient-shade"></div>
                    <div class="row gx-md-5 gy-5">
                        <div class="col-md-6 col-xl-5 align-self-end">
                            <div class="card shadow-xl rounded-xl">
                                <div class="card-body">
                                    <blockquote class="icon mb-0">
                                        <p>“Website with very good flexible functionality.”</p>
                                        <div class="blockquote-details">
                                            <div class="info p-0">
                                                <h5 class="mb-1">@josewilmerm1</h5>
                                                <p class="mb-0">Atlas</p>
                                            </div>
                                        </div>
                                    </blockquote>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 align-self-end">
                            <div class="card shadow-xl rounded-xl">
                                <div class="card-body">
                                    <blockquote class="icon mb-0">
                                        <p>“Great work! Clean secure code. Looking forward to working with you on custom theme.”</p>
                                        <div class="blockquote-details">
                                            <div class="info p-0">
                                                <h5 class="mb-1">@excellonit</h5>
                                                <p class="mb-0">Neoflex</p>
                                            </div>
                                        </div>
                                    </blockquote>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-5 offset-xl-1">
                            <div class="card shadow-xl rounded-xl">
                                <div class="card-body">
                                    <blockquote class="icon mb-0">
                                        <p>“Good Code quality and Design quality and the support is good”</p>
                                        <div class="blockquote-details">
                                            <div class="info p-0">
                                                <h5 class="mb-1">@AfricerTech</h5>
                                                <p class="mb-0">Sociopro (Social Network)</p>
                                            </div>
                                        </div>
                                    </blockquote>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 align-self-start">
                            <div class="card shadow-xl rounded-xl">
                                <div class="card-body">
                                    <blockquote class="icon mb-0">
                                        <p>“Complete system, good development quality and great functions! Clean and organized system.”</p>
                                        <div class="blockquote-details">
                                            <div class="info p-0">
                                                <h5 class="mb-1">@maksonramos</h5>
                                                <p class="mb-0">Academy LMS</p>
                                            </div>
                                        </div>
                                    </blockquote>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <h2 class="display-2 mb-2 mt-lg-n6">Our Community</h2>
                    <p class="lead fs-lg mb-4">Your satisfaction is our greatest success. Hear directly from our happy clients.</p>
                    <p>We prioritize client feedback with a dedicated team that actively analyzes concerns, delivers timely solutions, and ensures a smooth, responsive experience — reinforcing trust and excellence in every business interaction.</p>
                    <a href="{{ route('products') }}" class="btn btn-primary rounded-xl mt-3">{{ get_phrase('Browse products') }}</a>
                </div>
            </div>

        </div>
    </section>
@endsection
