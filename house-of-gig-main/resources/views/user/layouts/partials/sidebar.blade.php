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
        <a class="navbar-brand" href="{{ route('user.dashboard') }}">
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
                    <a class="nav-link {{ request()->is('user/dashboard*') ? 'active' : '' }}"
                        href="{{ route('user.dashboard') }}" role="button">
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
                        aria-expanded="{{ request()->is('user/profile*') ? 'true' : 'false' }}"
                        aria-controls="profile-menu">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><i class="fas fa-user"></i></span>
                            <span class="nav-link-text ps-1">Profile</span>
                        </div>
                    </a>

                    <div class="collapse {{ request()->is('user/profile*') ? 'show' : '' }}" id="profile-menu">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('user/profile') ? 'active' : '' }}"
                                    href="{{ route('user.profile.index') }}">My Profile</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('user/profile/edit') ? 'active' : '' }}"
                                    href="{{ route('user.profile.edit') }}">Edit Profile</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                    <div class="col-auto navbar-vertical-label">Subscription</div>
                    <div class="col ps-0">
                        <hr class="mb-0 navbar-vertical-divider">
                    </div>
                </div>

                <a class="nav-link dropdown-indicator" href="#subscriptions-menu" role="button" data-bs-toggle="collapse"
                    aria-expanded="{{ request()->is('user/subscriptions*') ? 'true' : 'false' }}"
                    aria-controls="subscriptions-menu">
                    <div class="d-flex align-items-center">
                        <span class="nav-link-icon" style="color: #c5d2e9;"><i class="fas fa-store"></i></span>
                        <span class="nav-link-text ps-1" style="color: #c5d2e9;">Subscription</span>
                    </div>
                </a>

                <ul class="nav collapse {{ request()->is('user/subscriptions*') ? 'show' : '' }}" id="subscriptions-menu">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('user/subscriptions') ? 'active' : '' }}"
                            href="{{ route('user.subscriptions.index') }}">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-text ps-1">All Subscription</span>
                            </div>
                        </a>
                    </li>
                </ul>
                <li class="nav-item">
                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Orders</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link dropdown-indicator" href="#orders-menu" role="button" data-bs-toggle="collapse"
                        aria-expanded="{{ request()->is('user/orders*') ? 'true' : 'false' }}"
                        aria-controls="orders-menu">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><i class="fas fa-box"></i></span>
                            <span class="nav-link-text ps-1">Orders</span>
                        </div>
                    </a>

                    <div class="collapse {{ request()->is('user/orders*') ? 'show' : '' }}" id="orders-menu">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('user/orders') ? 'active' : '' }}"
                                    href="{{ route('user.orders.index') }}">My Orders</a>
                            </li>

                        </ul>
                    </div>
                </li>
        </div>
    </div>
</nav>
