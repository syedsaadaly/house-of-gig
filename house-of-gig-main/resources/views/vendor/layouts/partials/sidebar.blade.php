<nav class="navbar navbar-light navbar-vertical navbar-expand-xl navbar-vibrant">
    <script>
        var navbarStyle = localStorage.getItem("navbarStyle");
        if (navbarStyle && navbarStyle !== 'transparent') {
            document.querySelector('.navbar-vertical').classList.add(`navbar-${navbarStyle}`);
        }
    </script>
    <div class="d-flex align-items-center">
        <div class="toggle-icon-wrapper">

            <button class="btn navbar-toggler-humburger-icon navbar-vertical-toggle" data-bs-toggle="tooltip"
                data-bs-placement="left" title="Toggle Navigation"><span class="navbar-toggle-icon"><span
                        class="toggle-line"></span></span></button>

        </div>
        <a class="navbar-brand" href="{{ route('vendor.dashboard') }}">
            <div class="d-flex align-items-center py-3">@php
                $dashboardLogo = \App\Models\Setting::where('key', 'dashboard_logo')->first();
            @endphp
                @if ($dashboardLogo && $dashboardLogo->getFirstMediaUrl('logos'))
                    <img class="me-2" src="{{ $dashboardLogo->getFirstMediaUrl('logos') }}" alt="Logo"
                        width="40">
                @else
                    <img class="me-2" src="{{ asset('admin/assets/img/icons/spot-illustrations/falcon.png') }}"
                        alt="" width="40">
                @endif
                <span
                    class="font-sans-serif ">{{ \App\Models\Setting::getValue('dashboard_title', 'Dashboard') }}</span>
            </div>
        </a>
    </div>
    <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
        <div class="navbar-vertical-content scrollbar"
            style="background-color: {{ \App\Models\Setting::getValue('sidebar_bg_color', '#2c7be5') }} !important;">
            <ul class="navbar-nav flex-column mb-3" id="navbarVerticalNav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('vendor/dashboard*') ? 'active' : '' }}"
                        href="{{ route('vendor.dashboard') }}" role="button">
                        <div class="d-flex align-items-center"><span class="nav-link-icon"><span
                                    class="fas fa-chart-pie"></span></span><span
                                class="nav-link-text ps-1">Dashboard</span>
                        </div>
                    </a>

                </li>
                <li class="nav-item">
                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Profile</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link dropdown-indicator" href="#profile-menu" role="button" data-bs-toggle="collapse"
                        aria-expanded="{{ request()->is('vendor/profile*') ? 'true' : 'false' }}"
                        aria-controls="profile-menu">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><i class="fas fa-user"></i></span>
                            <span class="nav-link-text ps-1">Profile</span>
                        </div>
                    </a>

                    <div class="collapse {{ request()->is('vendor/profile*') ? 'show' : '' }}" id="profile-menu">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('vendor/profile') ? 'active' : '' }}"
                                    href="{{ route('vendor.profile.index') }}">My Profile</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('vendor/profile/edit') ? 'active' : '' }}"
                                    href="{{ route('vendor.profile.edit') }}">Edit Profile</a>
                            </li>
                        </ul>
                    </div>

                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Services</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link dropdown-indicator" href="#services-menu" role="button"
                        data-bs-toggle="collapse"
                        aria-expanded="{{ request()->is('vendor/services*') ? 'true' : 'false' }}"
                        aria-controls="services-menu">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><i class="fas fa-briefcase"></i></span>
                            <span class="nav-link-text ps-1">Services</span>
                        </div>
                    </a>

                    <div class="collapse {{ request()->is('vendor/services*') ? 'show' : '' }}" id="services-menu">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('vendor/services') ? 'active' : '' }}"
                                    href="{{ route('vendor.services.index') }}">All Services</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('vendor/services/create') ? 'active' : '' }}"
                                    href="{{ route('vendor.services.create') }}">Add Service</a>
                            </li>
                        </ul>
                    </div>

                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Packages</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link dropdown-indicator" href="#packages-menu" role="button"
                        data-bs-toggle="collapse"
                        aria-expanded="{{ request()->is('vendor/packages*') ? 'true' : 'false' }}"
                        aria-controls="packages-menu">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><i class="fas fa-box"></i></span>
                            <span class="nav-link-text ps-1">Packages</span>
                        </div>
                    </a>

                    <div class="collapse {{ request()->is('vendor/packages*') ? 'show' : '' }}" id="packages-menu">
                        <ul class="nav nav-sm flex-column">

                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('vendor/packages') ? 'active' : '' }}"
                                    href="{{ route('vendor.packages.index') }}">
                                    All Packages
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('vendor/packages/create') ? 'active' : '' }}"
                                    href="{{ route('vendor.packages.create') }}">
                                    Add Package
                                </a>
                            </li>

                        </ul>
                    </div>

                <li class="nav-item">
                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Reviews</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('vendor/reviews*') ? 'active' : '' }}"
                        href="{{ route('vendor.reviews.index') }}">

                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <span class="fas fa-star"></span>
                            </span>
                            <span class="nav-link-text ps-1">Service Reviews</span>
                        </div>
                    </a>
                </li>

                <ul class="navbar-nav flex-column mb-3" id="navbarVerticalNav">

                    <li class="nav-item">
                        <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                            <div class="col-auto navbar-vertical-label">Orders</div>
                            <div class="col ps-0">
                                <hr class="mb-0 navbar-vertical-divider">
                            </div>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('vendor/orders*') ? '' : 'collapsed' }}"
                            href="#vendorOrders" role="button" data-bs-toggle="collapse"
                            aria-expanded="{{ request()->is('vendor/orders*') ? 'true' : 'false' }}"
                            aria-controls="vendorOrders">

                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span class="fas fa-shopping-cart"></span>
                                </span>
                                <span class="nav-link-text ps-1">Orders</span>
                            </div>
                        </a>

                        <ul class="nav collapse {{ request()->is('vendor/orders*') ? 'show' : '' }}"
                            id="vendorOrders">

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('vendor.orders.index') ? 'active' : '' }}"
                                    href="{{ route('vendor.orders.index') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">All Orders</span>
                                    </div>
                                </a>
                            </li>

                        </ul>
                    </li>

                </ul>
        </div>
    </div>
</nav>
