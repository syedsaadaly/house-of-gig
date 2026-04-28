<header>
    @php
        $websiteLogo = \App\Models\Setting::where('key', 'website_logo')->first();
        $logoUrl =
            $websiteLogo && $websiteLogo->getFirstMediaUrl('logos')
                ? $websiteLogo->getFirstMediaUrl('logos')
                : asset('front/images/logo.webp');
    @endphp

    <nav class="navbar navbar-expand-lg p-0">
        <div class="container">
            <a class="navbar-brand" href="{{ route('front.index') }}">
                <img src="{{ $logoUrl }}" alt="Website Logo" class="img-fluid" style="max-height:60px;">
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navMenu"
                aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="fas fa-bars"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="{{ route('front.index') }}">Home <span
                                class="sr-only">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('front.about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('front.vendor-listing') }}">Vendor</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('front.how-it-works') }}">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('front.membership') }}">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('front.client-booking') }}">Client Booking</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('front.contact') }}">Contact</a>
                    </li>

                    @auth
                        @php
                            $user = Auth::user();
                            $dashboardRoute = '';
                            $dashboardText = 'Dashboard';

                            if ($user->hasRole('admin')) {
                                $dashboardRoute = route('admin.dashboard');
                                $dashboardText = 'Admin Dashboard';
                            } elseif ($user->hasRole('vendor')) {
                                $dashboardRoute = route('vendor.dashboard');
                                $dashboardText = 'Vendor Dashboard';
                            } else {
                                $dashboardRoute = route('user.dashboard');
                                $dashboardText = 'Dashboard';
                            }
                        @endphp

                        <li class="nav-item">
                            <a class="nav-link" href="{{ $dashboardRoute }}" target="_blank">
                                {{ $dashboardText }}
                            </a>
                        </li>
                    @endauth
                </ul>
                <div class="form-inline">

                    @auth
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="themeBtn">Logout</button>
                        </form>
                    @else
                        <div class="d-flex align-items-center justify-content-end">
                            <a href="{{ route('front.vendor-sign') }}" class="themeBtn px-4 py-3 mr-2"
                                >
                                Login as Vendor
                            </a>
                            <a href="{{ route('login') }}" class="themeBtn px-4 py-3"
                                >
                                Login as User
                            </a>
                        </div>
                        @endif

                    </div>
                </div>
            </div>
        </nav>
    </header>
