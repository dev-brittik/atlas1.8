<footer class="bg-dark text-inverse">
    <div class="container pt-10 pt-md-12 pb-4">
        <div class="row gy-6 gy-lg-0">
            <div class="col-md-4 order-3 order-md-1">
                <div class="widget">
                    <a href="{{ route('home') }}">
                        <img class="mb-4" src="{{ get_image(get_system_logo('dark')) }}" width="180px" alt="system-logo" />
                    </a>
                    <p class="mb-4 fs-14">{{ get_settings('footer_text') }}</p>
                    <nav class="nav social social-white">
                        <a href="{{ get_settings('facebook') }}" target="_blank"><i class="uil uil-facebook-f"></i></a>
                        <a href="{{ get_settings('instagram') }}" target="_blank"><i class="uil uil-instagram"></i></a>
                        <a href="{{ get_settings('linkedin') }}" target="_blank"><i class="uil uil-linkedin"></i></a>
                        <a href="{{ get_settings('youtube') }}" target="_blank"><i class="uil uil-youtube"></i></a>
                        <a href="{{ get_settings('discord') }}" target="_blank"><i class="uil uil-discord"></i></a>
                    </nav>

                </div>
            </div>

            <div class="col-md-3 offset-lg-1 order-1 order-md-2">
                <div class="widget" id="footer-links">
                    <h4 class="widget-title text-white mb-3">{{ get_phrase('Useful Links') }}</h4>
                    <ul class="list-unstyled  mb-0">
                        <li class="fs-14"><a href="{{ route('products') }}">{{ get_phrase('Products') }}</a></li>
                        <li class="fs-14"><a href="{{ route('documentations') }}">{{ get_phrase('Documentation') }}</a></li>
                        <li class="fs-14"><a href="https://m.me/creativeitemApps">{{ get_phrase('Live Chat') }}</a></li>
                        <li class="fs-14"><a href="https://www.youtube.com/@Creativeitem">{{ get_phrase('Video Tutorial') }}</a></li>
                    </ul>
                </div>
            </div>


            <div class="col-md-5 col-lg-4 order-2 order-md-3">
                <div class="widget">
                    <h4 class="widget-title text-white mb-3">{{ get_phrase('Contact Us') }}</h4>

                    <a class="fs-14" href="https://www.support.creativeitem.com">{{ get_phrase('Zendesk Support') }}</a><br>
                    <address class="fs-14">{{ get_settings('system_address') }}</address>

                    <a href="https://elite.envato.com/wall-of-fame/" target="_blank" class="d-sm-none d-md-flex envato-badge align-items-center mt-5">
                        <div class="icon">
                            <img src="{{ asset('assets/global/img/envato-badge.webp') }}" class="w-12" alt="power-elite-badge">
                        </div>
                        <div class="content">
                            <h3 class="title mb-2 pb-0 fs-18 lh-1">Power elite author</h3>
                            <p class="info mb-0 fs-14 lh-1">Sold $1 Million in envato</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <p class="fs-14 mt-4 mb-0 text-center border-top py-5 border-dark">© All Rights Reserved at Creativeitem 2011-{{ date('Y', strtotime('now')) }}.</p>
</footer>
