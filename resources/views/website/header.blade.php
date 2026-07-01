<header>
    {{-- <div class="gradient-5 text-white fw-bold fs-15 mb-2 position-relative" style="z-index: 1;">
        <div class="container py-2 text-center">
            <p class="mb-0">✨ Sandbox is part of Envato's Biggest Sale to date, be quick and grab a <a href="#" class="link-white hover d-inline-flex align-items-center">copy <i class="uil uil-arrow-right fs-16"></i></a></p>
        </div>
    </div> --}}


    <nav class="navbar navbar-expand-lg center-nav transparent navbar-light position-absolute">
        <div class="container flex-lg-row flex-nowrap align-items-center">
            <div class="navbar-brand w-100">
                <a href="{{ route('home') }}">
                    <img src="{{ get_image(get_system_logo('light')) }}" width="180px" alt="system-logo" />
                </a>
            </div>


            <div class="navbar-collapse offcanvas offcanvas-nav offcanvas-start">
                <div class="offcanvas-header d-lg-none">
                    <h3 class="text-white fs-30 mb-0">
                        <a href="{{ route('home') }}">
                            <img src="{{ get_image(get_system_logo('dark')) }}" width="180px" alt="system-logo" />
                        </a>
                    </h3>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>


                <div class="offcanvas-body ms-lg-auto d-flex flex-column h-100">
                    <ul class="navbar-nav">

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">{{ get_phrase('Home') }}</a>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('products') }}">{{ get_phrase('Products') }}</a>
                        </li>


                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ get_phrase('Services') }}</a>
                            <ul class="dropdown-menu">
                                <li class="nav-item"><a class="dropdown-item" href="{{ route('hire.us') }}">{{ get_phrase('Hire Us') }}</a></li>
                                <li class="nav-item"><a class="dropdown-item" href="{{ route('case.study') }}">{{ get_phrase('Case Study') }}</a></li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('blogs') }}">{{ get_phrase('Blogs') }}</a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ get_phrase('Resources') }}</a>
                            <ul class="dropdown-menu">
                                <li class="nav-item"><a class="dropdown-item" href="{{ route('documentations') }}">{{ get_phrase('Documentation') }}</a></li>
                                <li class="nav-item"><a class="dropdown-item" href="{{ route('webinars') }}">{{ get_phrase('Webinars') }}</a></li>
                                <li class="nav-item"><a class="dropdown-item" href="https://www.support.creativeitem.com">{{ get_phrase('Support') }}</a></li>
                                <li class="nav-item"><a class="dropdown-item" href="https://www.youtube.com/@Creativeitem">{{ get_phrase('Video Tutorial') }}</a></li>
                                <li class="nav-item"><a class="dropdown-item" href="{{ get_settings('discord') }}">{{ get_phrase('Community') }}</a></li>
                                {{-- <li class="nav-item"><a class="dropdown-item" href="{{ route('about.us') }}">{{ get_phrase('About') }}</a></li> --}}
                            </ul>
                        </li>
                    </ul>

                    <div class="offcanvas-footer d-lg-none">
                        <div>
                            <a href="mailto:{{ get_settings('system_email') }}" class="link-inverse">{{ get_settings('system_email') }}</a>
                            <br /> {{ get_settings('system_phone') }} <br />
                            <nav class="nav social social-white mt-4">
                                <a href="{{ get_settings('facebook') }}" target="_blank"><i class="uil uil-facebook-f"></i></a>
                                <a href="{{ get_settings('twitter') }}" target="_blank"><i class="uil uil-twitter"></i></a>
                                <a href="{{ get_settings('instagram') }}" target="_blank"><i class="uil uil-instagram"></i></a>
                                <a href="{{ get_settings('linkedin') }}" target="_blank"><i class="uil uil-linkedin"></i></a>
                                <a href="{{ get_settings('youtube') }}" target="_blank"><i class="uil uil-youtube"></i></a>
                                <a href="{{ get_settings('dribble') }}" target="_blank"><i class="uil uil-dribbble"></i></a>
                                <a href="{{ get_settings('discord') }}" target="_blank"><i class="uil uil-discord"></i></a>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>


            <div class="navbar-other w-100 d-flex ms-auto">
                <ul class="navbar-nav flex-row align-items-center ms-auto">
                    <li class="nav-item @auth dropdown @endauth">
                        @guest
                            <div class="d-flex justify-content-center align-items-center gap-3">
                                <span><a class="nav-link" href="{{ route('login') }}">{{ get_phrase('Sign In') }}</a></span>
                            </div>
                        @else
                            <div class="avatar-section">
                                <img src="{{ get_image(auth()->user()->photo) }}" alt="avatar">
                            </div>

                            <ul class="dropdown-menu">
                                <li class="nav-item"><a class="dropdown-item" href="{{ route('dashboard') }}">{{ get_phrase('Dashboard') }}</a></li>

                                <li class="nav-item">
                                    <form action="{{ route('logout') }}" method="post">@csrf
                                        <button type="submit" class="dropdown-item bg-transparent d-flex">{{ get_phrase('Log Out') }}</button>
                                    </form>
                                </li>
                            </ul>
                        @endguest
                    </li>
                    <li class="nav-item d-lg-none">
                        <button class="d-flex align-items-center offcanvas-nav-btn bg-transparent border-0"><i class="fi fi-br-bars-staggered d-inline-flex"></i></button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
