<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="footer-top">
            <div class="row">
                <div class="col-md-6">
                    <h2 class="mainHead">
                        {{ \App\Models\Setting::getValue('signup_title', 'sign up for daily updates') }}
                    </h2>
                </div>

                <div class="col-md-6">
                    <form class="footer-form" action="{{ route('front.newsletter.subscribe') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group d-flex">
                                    <input type="email" name="email" class="form-control"
                                        placeholder="enter your email address" required>
                                    <button type="submit" class="themeBtn">sign up</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row justify-content-between">
            <div class="col-md-3">
                <a href="" class="footerlogo">
                    <figure>
                        <img src="{{ optional(\App\Models\Setting::where('key', 'footer_logo')->first())->getFirstMediaUrl('logos') ?: asset('front/images/footerlogo.webp') }}"
                            class="img-fluid" alt="Footer Logo">
                    </figure>
                </a>

                <p>
                    {{ \App\Models\Setting::getValue('footer_description', 'Default website footer description') }}
                </p>
            </div>
            <div class="col-md-2">
                <h3>quick links</h3>
                <ul class="footer-list">
                    <li><a href="{{ route('front.index') }}">Home</a></li>
                    <li><a href="{{ route('front.about') }}">About</a></li>
                    <li><a href="{{ route('front.vendors') }}">Vendors</a></li>
                    <li><a href="{{ route('front.how-it-works') }}"> How It Works</a></li>
                    {{-- <li><a href="{{ route('front.pricing') }}">Pricing</a></li> --}}
                    <li><a href="{{ route('front.contact') }}">Contact</a></li>
                    <li><a href="{{ route('front.vendor-privacy-policy') }}">Privacy Policy Vendor</a></li>
                    <li><a href="{{ route('front.client-privacy-policy') }}">Privacy Policy Client</a></li>
                </ul>
            </div>
            <div class="col-md-2">
    <h3>Popular Categories</h3>
    <ul class="footer-list">
        @foreach ($categories->take(6) as $category)
            <li>
                <a href="{{ route('front.category.services', $category->id) }}">
                    {{ $category->name }}
                </a>
            </li>
        @endforeach
    </ul>
</div>

            <div class="col-md-3">
                <h3>{{ \App\Models\Setting::getValue('contact_heading', 'contact info') }}</h3>

                <ul class="footer-items">
                    {{-- <li>
                        <a href="">{{ \App\Models\Setting::getValue('footer_address', 'Atlanta, Georgia') }}</a>
                    </li> --}}

                    <li>
                        <a
                            href="mailto:{{ \App\Models\Setting::getValue('footer_email', 'info@houseofgig.com') }}">
                            {{ \App\Models\Setting::getValue('footer_email', 'info@houseofgig.com') }}
                        </a>
                    </li>
                </ul>

                <ul class="footer-social">
                    <li>
                        <a href="{{ \App\Models\Setting::getValue('facebook_url', '#') }}" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ \App\Models\Setting::getValue('instagram_url', '#') }}" target="_blank">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </li>
                </ul>

            </div>
        </div>
        <div class="footer-bottom">
            <div class="row">
                <div class="col-md-12">
                    <p>{!! \App\Models\Setting::getValue(
                        'website_copyright',
                        'Copyright © 2025. <a href=\"\">House of Gig.</a> All rights reserved.',
                    ) !!}</p>
                </div>
            </div>
        </div>
    </div>
</footer>
