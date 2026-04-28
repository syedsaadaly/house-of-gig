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
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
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
                    <a class="nav-link {{ request()->is('admin/dashboard*') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}" role="button">
                        <div class="d-flex align-items-center"><span class="nav-link-icon"><span
                                    class="fas fa-chart-pie"></span></span><span
                                class="nav-link-text ps-1">Dashboard</span>
                        </div>
                    </a>

                </li>
                <li class="nav-item">

                    {{-- <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Page Builder
                        </div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>
                    <a class="nav-link dropdown-indicator" href="#email" role="button" data-bs-toggle="collapse"
                        aria-expanded="false" aria-controls="email">
                        <div class="d-flex align-items-center"><span class="nav-link-icon"><span
                                    class="fas fa-envelope-open"></span></span><span class="nav-link-text ps-1">Page
                                Builder</span>
                        </div>
                    </a>
                    <ul class="nav collapse" id="email">
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.cms-builder.pages.index') }}">
                                <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Pages</span>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="app/email/email-detail.html">
                                <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Email
                                        detail</span>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="app/email/compose.html">
                                <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Compose</span>
                                </div>
                            </a>
                        </li>
                    </ul> --}}

                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">CMS Pages</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link dropdown-indicator" href="#cms-builder" role="button" data-bs-toggle="collapse"
                        aria-expanded="false" aria-controls="cms-builder">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><span class="fas fa-file-alt"></span></span>
                            <span class="nav-link-text ps-1">CMS Pages</span>
                        </div>
                    </a>

                    <ul class="nav collapse {{ request()->is('admin/cms-builder/pages*') ? 'show' : '' }}"
                        id="cms-builder">
                        @foreach ($pages as $cmsPage)
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/cms-builder/pages/' . $cmsPage->id . '/view') ? 'active' : '' }}"
                                    href="{{ route('admin.cms-builder.pages.listable-sections.index', $cmsPage->id) }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">{{ $cmsPage->name }}</span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                        {{-- <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/cms-builder/pages*') && !request()->is('admin/cms-builder/pages/*/view') ? 'active' : '' }}"
                                href="{{ route('admin.cms-builder.pages.index') }}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-text ps-1">Manage Pages</span>
                                </div>
                            </a>
                        </li> --}}
                    </ul>

                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Vendor Categories</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link dropdown-indicator" href="#categories-menu" role="button"
                        data-bs-toggle="collapse"
                        aria-expanded="{{ request()->is('admin/vendorcategories*') ? 'true' : 'false' }}">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><i class="fas fa-tags"></i></span>
                            <span class="nav-link-text ps-1">Vendor Categories</span>
                        </div>
                    </a>

                    <ul class="nav collapse {{ request()->is('admin/vendorcategories*') ? 'show' : '' }}"
                        id="categories-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/vendorcategories*') ? 'active' : '' }}"
                                href="{{ route('admin.vendorcategories.index') }}">
                                <span class="nav-link-text ps-1">All Categories</span>
                            </a>
                        </li>
                    </ul>

                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Vendors</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link dropdown-indicator" href="#vendors-menu" role="button" data-bs-toggle="collapse"
                        aria-expanded="{{ request()->is('admin/vendors*') ? 'true' : 'false' }}"
                        aria-controls="vendors-menu">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><i class="fas fa-store"></i></span>
                            <span class="nav-link-text ps-1">Vendors</span>
                        </div>
                    </a>

                    <ul class="nav collapse {{ request()->is('admin/vendors*') ? 'show' : '' }}" id="vendors-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/vendors') ? 'active' : '' }}"
                                href="{{ route('admin.vendors.index') }}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-text ps-1">All Vendors</span>
                                </div>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/vendors/pending') ? 'active' : '' }}"
                                href="{{ route('admin.vendors.pending') }}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-text ps-1">Pending Vendors</span>
                                    @php
                                        $pendingCount = \App\Models\User::role('vendor')
                                            ->where('status', 'pending')
                                            ->count();
                                    @endphp
                                    @if ($pendingCount > 0)
                                        <span class="badge bg-danger ms-auto">{{ $pendingCount }}</span>
                                    @endif
                                </div>
                            </a>
                        </li>
                    </ul>


                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Users</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link dropdown-indicator" href="#users-menu" role="button" data-bs-toggle="collapse"
                        aria-expanded="{{ request()->is('admin/users*') ? 'true' : 'false' }}"
                        aria-controls="users-menu">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><i class="fas fa-users"></i></span>
                            <span class="nav-link-text ps-1">Users</span>
                        </div>
                    </a>

                    <ul class="nav collapse {{ request()->is('admin/users*') ? 'show' : '' }}" id="users-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/users') ? 'active' : '' }}"
                                href="{{ route('admin.users.index') }}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-text ps-1">All Users</span>
                                </div>
                            </a>
                        </li>
                    </ul>

                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Subscription</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link dropdown-indicator" href="#subscriptions-menu" role="button" data-bs-toggle="collapse"
                        aria-expanded="{{ request()->is('admin/subscriptions*') ? 'true' : 'false' }}"
                        aria-controls="subscriptions-menu">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><i class="fas fa-sync-alt"></i></span>
                            <span class="nav-link-text ps-1">Subscription</span>
                        </div>
                    </a>

                    <ul class="nav collapse {{ request()->is('admin/subscriptions*') ? 'show' : '' }}" id="subscriptions-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/subscriptions') ? 'active' : '' }}"
                                href="{{ route('admin.subscriptions.index') }}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-text ps-1">All Subscription</span>
                                </div>
                            </a>
                        </li>
                    </ul>

                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Membership Plans</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link dropdown-indicator" href="#membership-menu" role="button" data-bs-toggle="collapse"
                        aria-expanded="{{ request()->is('admin/memberships*') ? 'true' : 'false' }}"
                        aria-controls="membership-menu">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><i class="fas fa-id-badge"></i></span>
                            <span class="nav-link-text ps-1">Membership Plans</span>
                        </div>
                    </a>

                    <ul class="nav collapse {{ request()->is('admin/membership*') ? 'show' : '' }}" id="membership-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/memberships') ? 'active' : '' }}"
                                href="{{ route('admin.memberships.index') }}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-text ps-1">All Membership Plans</span>
                                </div>
                            </a>
                        </li>
                    </ul>

                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Services</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link {{ request()->is('admin/services*') ? 'active' : '' }}"
                        href="{{ route('admin.services.index') }}">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><i class="fas fa-concierge-bell"></i></span>
                            <span class="nav-link-text ps-1">All Services</span>
                        </div>
                    </a>


                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Reviews</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link {{ request()->is('admin/reviews*') ? 'active' : '' }}"
                        href="{{ route('admin.reviews.index') }}">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <i class="fas fa-star"></i>
                            </span>
                            <span class="nav-link-text ps-1">Service Reviews</span>
                        </div>
                    </a>


                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col-auto navbar-vertical-label">Events</div>
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider">
                        </div>
                    </div>

                    <a class="nav-link dropdown-indicator" href="#events-menu" role="button"
                        data-bs-toggle="collapse"
                        aria-expanded="{{ request()->is('admin/events*') ? 'true' : 'false' }}"
                        aria-controls="events-menu">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </span>
                            <span class="nav-link-text ps-1">Events</span>
                        </div>
                    </a>

                    <ul class="nav collapse {{ request()->is('admin/events*') ? 'show' : '' }}" id="events-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/events*') ? 'active' : '' }}"
                                href="{{ route('admin.events.index') }}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-text ps-1">All Events</span>
                                </div>
                            </a>
                        </li>
                    </ul>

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
                            <a class="nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}" href="#orders"
                                role="button" data-bs-toggle="collapse" aria-expanded="false"
                                aria-controls="orders">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-shopping-cart"></span></span>
                                    <span class="nav-link-text ps-1">Orders</span>
                                </div>
                            </a>
                            <ul class="nav collapse" id="orders">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}"
                                        href="{{ route('admin.orders.index') }}">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text ps-1">All Orders</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                            <div class="col-auto navbar-vertical-label">Marketing</div>
                            <div class="col ps-0">
                                <hr class="mb-0 navbar-vertical-divider">
                            </div>
                        </div>

                        <a class="nav-link dropdown-indicator" href="#newsletter-menu" role="button"
                            data-bs-toggle="collapse"
                            aria-expanded="{{ request()->is('admin/newsletters*') ? 'true' : 'false' }}"
                            aria-controls="newsletter-menu">

                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon"><i class="fas fa-envelope"></i></span>
                                <span class="nav-link-text ps-1">Newsletters</span>
                            </div>
                        </a>

                        <ul class="nav collapse {{ request()->is('admin/newsletters*') ? 'show' : '' }}"
                            id="newsletter-menu">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/newsletters*') ? 'active' : '' }}"
                                    href="{{ route('admin.newsletters.index') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">All Subscribers</span>
                                    </div>
                                </a>
                            </li>
                        </ul>

                        <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                            <div class="col-auto navbar-vertical-label">Settings</div>
                            <div class="col ps-0">
                                <hr class="mb-0 navbar-vertical-divider">
                            </div>
                        </div>

                        <a class="nav-link dropdown-indicator" href="#settings-menu" role="button"
                            data-bs-toggle="collapse"
                            aria-expanded="{{ request()->is('admin/settings*') || request()->is('admin/profile-settings*') ? 'true' : 'false' }}"
                            aria-controls="settings-menu">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon"><span class="fas fa-cog"></span></span>
                                <span class="nav-link-text ps-1">Settings</span>
                            </div>
                        </a>

                        <ul class="nav collapse {{ request()->is('admin/settings*') || request()->is('admin/profile-settings*') ? 'show' : '' }}"
                            id="settings-menu">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/settings*') ? 'active' : '' }}"
                                    href="{{ route('admin.settings.index') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">Website Settings</span>
                                    </div>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('admin/profile-settings*') ? 'active' : '' }}"
                                    href="{{ route('admin.profile.settings') }}">
                                    <div class="d-flex align-items-center">
                                        <span class="nav-link-text ps-1">Profile Settings</span>
                                    </div>
                                </a>
                            </li>

                        </ul>


                        @if ($modules->count() > 0)
                            <li class="nav-item">
                                <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                                    <div class="col-auto navbar-vertical-label">Modules</div>
                                    <div class="col ps-0">
                                        <hr class="mb-0 navbar-vertical-divider">
                                    </div>
                                </div>
                            </li>

                            @foreach ($modules as $module)
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->is('admin/pages/' . $module->id . '*') ? 'active' : '' }}"
                                        href="{{ route('admin.cms-builder.pages.listable-sections.index', $module->id) }}">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-icon">
                                                <span class="{{ $module->icon ?? 'far fa-file' }}"></span>
                                            </span>
                                            <span class="nav-link-text ps-1">{{ $module->name }}</span>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        @endif
                    </ul>
        </div>
    </div>
</nav>
