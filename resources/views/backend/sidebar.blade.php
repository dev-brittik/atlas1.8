@php $current_route = Route::currentRouteName(); @endphp

<div class="sidebar-logo-area">
    <a href="#" class="sidebar-logos">
        <img class="sidebar-logo-lg" height="50px" src="{{ get_image(get_system_logo()) }}" alt="logo-lg">
        <img class="sidebar-logo-sm" height="40px" src="{{ get_image(get_system_logo()) }}" alt="logo-sm">
    </a>
    <button class="sidebar-cross menu-toggler d-block d-lg-none">
        <span class="fi-rr-cross"></span>
    </button>
</div>

<h3 class="sidebar-title fs-12px px-30px pb-20px mt-3 text-uppercase">{{ get_phrase('Main Menu') }}</h3>
<div class="sidebar-nav-area">
    <nav class="sidebar-nav">
        <ul class="px-14px pb-24px">

            <!-- dashboard -->
            @if (has_permission(['dashboard']))
                <li class="sidebar-first-li {{ is_active('dashboard') }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="fi fi-rr-dashboard-panel"></i>

                        <div class="text"><span>{{ get_phrase('Dashboard') }}</span></div>
                    </a>
                </li>
            @endif


            <!-- manage user permissions -->
            @if (has_permission(['users', 'roles', 'roles.create', 'roles.edit', 'permissions']))
                <li class="sidebar-first-li first-li-have-sub {{ is_active(['users', 'roles', 'roles.create', 'roles.edit', 'permissions']) }}">
                    <a href="javascript:void(0);">
                        <i class="fi fi-rr-users-alt"></i>

                        <div class="text"><span>{{ get_phrase('Manage Users') }}</span></div>
                    </a>

                    <ul class="first-sub-menu">
                        <li class="first-sub-menu-title fs-14px mb-18px">{{ get_phrase('Manage Users') }}</li>

                        @if (has_permission(['users']))
                            <li class="sidebar-second-li {{ is_active('users') }}"><a href="{{ route('users') }}">{{ get_phrase('All Users') }}</a></li>
                        @endif

                        @if (has_permission(['roles']))
                            <li class="sidebar-second-li {{ is_active(['roles', 'roles.create', 'roles.edit']) }}"><a href="{{ route('roles') }}">{{ get_phrase('User Roles') }}</a></li>
                        @endif

                        @if (has_permission(['permissions']))
                            <li class="sidebar-second-li {{ is_active('permissions') }}"><a href="{{ route('permissions') }}">{{ get_phrase('Permissions') }}</a></li>
                        @endif
                    </ul>
                </li>
            @endif


            <!-- manage products -->
            @if (has_permission(['manage.products']))
                <li class="sidebar-first-li {{ is_active(['manage.products', 'manage.products.show', 'articles.show']) }}">
                    <a href="{{ route('manage.products') }}">
                        <i class="fi fi-rr-apps"></i>

                        <div class="text"><span>{{ get_phrase('Manage Products') }}</span></div>
                    </a>
                </li>
            @endif


            <!-- projects -->
            @if (has_permission(['projects', 'projects.create', 'projects.edit', 'projects.show', 'milestones.invoice']))
                <li class="sidebar-first-li {{ is_active(['projects', 'projects.create', 'projects.edit', 'projects.show', 'milestones.invoice']) }}">
                    <a href="{{ route('projects') }}">
                        <i class="fi fi-rr-folder"></i>

                        <div class="text"><span>{{ get_phrase('Manage Projects') }}</span></div>
                    </a>
                </li>
            @endif


            <!-- purchase history -->
            @if (has_permission(['purchase.history']))
                <li class="sidebar-first-li {{ is_active(['purchase.history', 'purchase.history.invoice']) }}">
                    <a href="{{ route('purchase.history') }}">
                        <i class="fi fi-rr-order-history"></i>

                        <div class="text"><span>{{ get_phrase('Purchase History') }}</span></div>
                    </a>
                </li>
            @endif


            <!-- service packages -->
            @if (has_permission(['services', 'packages', 'packages.show']))
                <li class="sidebar-first-li first-li-have-sub {{ is_active(['services', 'packages', 'packages.show']) }}">
                    <a href="javascript:void(0);">
                        <i class="fi fi-rr-tool-box"></i>

                        <div class="text"><span>{{ get_phrase('Service Packages') }}</span></div>
                    </a>

                    <ul class="first-sub-menu">
                        <li class="first-sub-menu-title fs-14px mb-18px">{{ get_phrase('Service Packages') }}</li>

                        @if (has_permission(['services']))
                            <li class="sidebar-second-li {{ is_active('services') }}"><a href="{{ route('services') }}">{{ get_phrase('Manage Services') }}</a></li>
                        @endif

                        @if (has_permission(['packages', 'packages.show']))
                            <li class="sidebar-second-li {{ is_active(['packages', 'packages.show']) }}"><a href="{{ route('packages') }}">{{ get_phrase('Manage Packages') }}</a></li>
                        @endif
                    </ul>
                </li>
            @endif


            <!-- web pages -->
            @if (has_permission(['pages', 'html.blocks', 'pages.builder', 'pages.seo']))
                <li class="sidebar-first-li first-li-have-sub {{ is_active(['pages', 'html.blocks', 'pages.builder', 'pages.seo']) }}">
                    <a href="javascript:void(0);">
                        <i class="fi fi-rr-window-alt"></i>
                        <div class="text"><span>{{ get_phrase('Manage Pages') }}</span></div>
                    </a>

                    <ul class="first-sub-menu">
                        <li class="first-sub-menu-title fs-14px mb-18px">{{ get_phrase('Manage Pages') }}</li>

                        @if (has_permission(['html.blocks']))
                            <li class="sidebar-second-li {{ is_active('html.blocks') }}"><a href="{{ route('html.blocks') }}">{{ get_phrase('Html Blocks') }}</a></li>
                        @endif

                        @if (has_permission(['pages.builder']))
                            <li class="sidebar-second-li {{ is_active(['pages', 'pages.builder', 'pages.seo']) }}"><a href="{{ route('pages') }}">{{ get_phrase('Web Pages') }}</a></li>
                        @endif
                    </ul>
                </li>
            @endif


            <!-- case studies -->
            @if (has_permission(['case.studies', 'case.studies.create', 'case.studies.edit']))
                <li class="sidebar-first-li {{ is_active(['case.studies', 'case.studies.create', 'case.studies.edit']) }}">
                    <a href="{{ route('case.studies') }}">
                        <i class="fi fi-rr-search-alt"></i>

                        <div class="text"><span>{{ get_phrase('Case Studies') }}</span></div>
                    </a>
                </li>
            @endif


            <!-- webinar -->
            @if (has_permission(['manage.webinars', 'manage.webinars.create', 'manage.webinars.edit']))
                <li class="sidebar-first-li {{ is_active(['manage.webinars', 'manage.webinars.create', 'manage.webinars.edit']) }}">
                    <a href="{{ route('manage.webinars') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" id="Layer_1" data-name="Layer 1" viewBox="0 0 24 24" width="20" height="20">
                            <path
                                d="M16.5,7.223v-2.445c0-.592,.636-.966,1.153-.679l2.201,1.223c.532,.296,.532,1.061,0,1.357l-2.201,1.223c-.517,.287-1.153-.087-1.153-.679Zm-4.5-1.223c0-3.309,2.691-6,6-6s6,2.691,6,6-2.691,6-6,6-6-2.691-6-6Zm2,0c0,2.206,1.794,4,4,4s4-1.794,4-4-1.794-4-4-4-4,1.794-4,4Zm-3.5,2.5c0-1.381-1.119-2.5-2.5-2.5s-2.5,1.119-2.5,2.5,1.119,2.5,2.5,2.5,2.5-1.119,2.5-2.5Zm12.5,3.5c-.553,0-1,.448-1,1v2c0,1.654-1.346,3-3,3H5c-1.654,0-3-1.346-3-3V7c0-1.654,1.346-3,3-3h5c.553,0,1-.448,1-1s-.447-1-1-1H5C2.243,2,0,4.243,0,7V15c0,2.757,2.243,5,5,5h6v2H7c-.553,0-1,.447-1,1s.447,1,1,1h10c.553,0,1-.447,1-1s-.447-1-1-1h-4v-2h6c2.757,0,5-2.243,5-5v-2c0-.552-.447-1-1-1Zm-15,0c-1.761,0-3.343,1.064-3.937,2.649-.193,.517,.068,1.093,.586,1.287,.513,.191,1.093-.067,1.287-.586,.303-.808,1.132-1.351,2.063-1.351s1.761,.543,2.063,1.351c.193,.523,.783,.778,1.287,.586,.518-.194,.779-.771,.586-1.287-.594-1.585-2.176-2.649-3.937-2.649Z" />
                        </svg>

                        <div class="text"><span>{{ get_phrase('Webinars') }}</span></div>
                    </a>
                </li>
            @endif


            <!-- manage blogs -->
            @if (has_permission(['manage.blogs', 'blog.categories', 'manage.blogs.create', 'manage.blogs.edit']))
                <li class="sidebar-first-li first-li-have-sub {{ is_active(['manage.blogs', 'blog.categories', 'manage.blogs.create', 'manage.blogs.edit']) }}">
                    <a href="javascript:void(0);">
                        <i class="fi fi-rr-blog-text"></i>

                        <div class="text"><span>{{ get_phrase('Manage Blogs') }}</span></div>
                    </a>

                    <ul class="first-sub-menu">
                        <li class="first-sub-menu-title fs-14px mb-18px">{{ get_phrase('Manage Blogs') }}</li>

                        @if (has_permission(['blog.categories']))
                            <li class="sidebar-second-li {{ is_active('blog.categories') }}"><a href="{{ route('blog.categories') }}">{{ get_phrase('Categories') }}</a></li>
                        @endif

                        @if (has_permission(['manage.blogs', 'manage.blogs.edit']))
                            <li class="sidebar-second-li {{ is_active(['manage.blogs', 'manage.blogs.edit']) }}"><a href="{{ route('manage.blogs') }}">{{ get_phrase('All Blogs') }}</a></li>
                        @endif

                        @if (has_permission(['manage.blogs.create']))
                            <li class="sidebar-second-li {{ is_active('manage.blogs.create') }}"><a href="{{ route('manage.blogs.create') }}">{{ get_phrase('Add Blog') }}</a></li>
                        @endif
                    </ul>
                </li>
            @endif


            <!-- my profile -->
            @if (has_permission(['my.profile']))
                <li class="sidebar-first-li {{ is_active(['my.profile']) }}">
                    <a href="{{ route('my.profile') }}">
                        <i class="fi fi-rr-admin-alt"></i>

                        <div class="text"><span>{{ get_phrase('My Profile') }}</span></div>
                    </a>
                </li>
            @endif


            <!-- settings -->
            @if (has_permission(['system.settings', 'website.settings']))
                <li class="sidebar-first-li first-li-have-sub {{ is_active(['system.settings', 'website.settings']) }}">
                    <a href="javascript:void(0);">
                        <i class="fi fi-rr-settings"></i>

                        <div class="text"><span>{{ get_phrase('Settings') }}</span></div>
                    </a>

                    <ul class="first-sub-menu">
                        <li class="first-sub-menu-title fs-14px mb-18px">{{ get_phrase('Settings') }}</li>

                        @if (has_permission(['system.settings']))
                            <li class="sidebar-second-li {{ is_active('system.settings') }}"><a href="{{ route('system.settings') }}">{{ get_phrase('System settings') }}</a></li>
                        @endif

                        @if (has_permission(['website.settings']))
                            <li class="sidebar-second-li {{ is_active('website.settings') }}"><a href="{{ route('website.settings') }}">{{ get_phrase('Website settings') }}</a></li>
                        @endif
                    </ul>
                </li>
            @endif

            <!-- logout -->
            <li class="sidebar-first-li">
                <a href="javascript:void(0)" id="logout">
                    <i class="fi fi-rr-sign-out-alt"></i>

                    <div class="text"><span>{{ get_phrase('Logout') }}</span></div>
                </a>
                <form action="{{ route('logout') }}" method="post" id="logout-form">@csrf</form>
            </li>
        </ul>
    </nav>
</div>

@push('js')
    <script>
        $(document).ready(function() {
            $('#logout').click(function(e) {
                e.preventDefault();
                $('#logout-form').submit();
            });
        });
    </script>
@endpush
