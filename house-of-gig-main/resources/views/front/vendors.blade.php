@extends('front.include.app')
@section('content')

    <div class="innerBan">
        <img src="{{ $pageData['Banner Vendor']['Image'] ?? asset('front/images/innerbnr1.png') }}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h3>{{ $pageData['Banner Vendor']['Heading'] ?? 'find out' }}</h3>
                        <h2>{{ $pageData['Banner Vendor']['Sub Heading'] ?? 'Vendors' }} </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="about-sec">
        <div class="container">
            <div class="row align-items-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-6">
                    <div class="about-content">
                        <h2 class="mainHead">
                            {{ $pageData['How it Works for Vendors']['Heading'] ?? 'How it Works for Vendors' }}</h2>
                        <p>{!! $pageData['How it Works for Vendors']['Paragraph'] ?? ('How it Works for Vendors' ?? '') !!} </p>
                        <h6>{{ $pageData['How it Works for Vendors']['Sub Heading'] ?? 'Key details you can share about your business' }}
                        </h6>

                        <ul class="custom-list mt-2">
                            @if (is_array($pageData['How it Works for Vendors']['Points'] ?? null))
                                @foreach ($pageData['How it Works for Vendors']['Points'] as $point)
                                    <li>{{ $point }}</li>
                                @endforeach
                            @else
                                <li>{{ $pageData['How it Works for Vendors']['Points'] ?? '' }}</li>
                            @endif
                        </ul>


                        <a href="{{ route('front.about') }}" class="themeBtn">Get Started</a>
                    </div>
                </div>
                <div class="col-md-5">
                    <figure class="about-imag">
                        <img src="{{ asset('front/images/aboutimg.webp') }}" class="img-fluid" alt="">
                    </figure>
                </div>

            </div>
        </div>
    </section>

    <!-- <section class="services-sec">
                <div class="container">
                    <div class="row" data-aos="fade-up" data-duration="3000">
                        <div class="col-md-4">
                            <div class="services-wrapp">
                                <figure class="services-imag">
                                    <img src="{{ asset('front/images/venimg1.png') }}" class="img-fluid" alt="">
                                </figure>
                                <div class="services-content">
                                    <div>
                                        <h4>Sign Up as a Vendor</h4>
                                        <p>Join our network at no cost and get your business listed. This limited-time offer is available to vendors in the Atlanta area, making it the perfect opportunity for Atlanta event planners and wedding planners in Atlanta GA to connect with local clients.
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="services-wrapp">
                                <figure class="services-imag">
                                    <img src="{{ asset('front/images/venimg2.png') }}" class="img-fluid" alt="">
                                </figure>
                                <div class="services-content">
                                    <div>
                                        <h4>Add Your Listing</h4>
                                        <p>Showcase what you offer to attract potential clients. Include all the important details about your business, contact information, social media links, services offered, and more. The more complete your listing, the better chance you have to stand out among event planners in Atlanta GA and trusted wedding planning services.</p>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="services-wrapp">
                                <figure class="services-imag">
                                    <img src="{{ asset('front/images/venimg3.png') }}" class="img-fluid" alt="">
                                </figure>
                                <div class="services-content">
                                    <div>
                                        <h4>Get Contacted</h4>
                                        <p>Individuals browsing our platform and exploring the marketplace will find your services and reach out directly. By showcasing your offerings, you’ll attract clients looking for professional party planners and vendors who can deliver unforgettable events.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section> -->
    <section class="services-sec">
        <div class="container">
            <h3 class="subHead">{{ $pageData['Our Platform']['Heading'] ?? 'Our Platform' }}</h3>
            <h2 class="mainHead">{{ $pageData['Our Platform']['Sub Heading'] ?? 'The Vendor Process' }}</h2>

            <div class="row justify-content-center pt-5">

                <!-- 1 -->

                @if (isset($pageData['Our Platform - Data']['_items']))
                    @foreach ($pageData['Our Platform - Data']['_items'] as $platformItem)
                        <div class="col-md-4 mb-5">
                            <div class="services-wrapp">
                                <div class="no">
                                    <h4 class="mainHead">{{ $loop->iteration }}</h4>
                                </div>

                                <figure class="services-imag">
                                    <img src="{{ $platformItem['Image'] ?? '' }}" class="img-fluid" alt="">
                                </figure>

                                <div class="services-content">
                                    <h4>{{ $platformItem['Heading'] ?? '' }}</h4>
                                    <p>{!! $platformItem['Paragraph'] ?? '' !!}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    {{-- <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">1.</h4>
                        </div>
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services4.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Sign Up as a Vendor</h4>
                            <p>Join our network at no cost and get your business listed. This limited-time offer is
                                available to vendors in the Atlanta area, making it the perfect opportunity for United
                                States event planners and wedding planners in United States to connect with local clients.
                            </p>
                        </div>
                    </div>
                </div> --}}

    <!-- 2 -->
    {{-- <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">2.</h4>
                        </div>
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services5.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Add Your Listing</h4>
                            <p>Showcase what you offer to attract potential clients. Include all the important details about
                                your business, contact information, social media links, services offered, and more. The more
                                complete your listing, the better chance you have to stand out among event planners in
                                Atlanta GA and trusted wedding planning services.</p>
                        </div>
                    </div>
                </div> --}}

    <!-- 3 -->
    {{-- <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">3.</h4>
                        </div>
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services6.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Get Contacted</h4>
                            <p>Individuals browsing our platform and exploring the marketplace will find your services and
                                reach out directly. By showcasing your offerings, you’ll attract clients looking for
                                professional party planners and vendors who can deliver unforgettable events.</p>
                        </div>
                    </div>
                </div> --}}



    <section class="faq-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <figure>
                        <img src="{{ $pageData['FAQ']['Image'] ?? 'front/images/faqs-img.webp' }}" class="w-100"
                            alt="">
                    </figure>
                    <h2 class="mainHead">{{ $pageData['FAQ']['Heading'] ?? 'FAQ' }}</h2>
                    <p>{!! $pageData['FAQ']['Paragraph'] ??
                        'This is what you need to know as a vendor, provides a quick overview of how to get started on the platform, including signing up for free, creating a detailed listing, and showcasing your services to attract clients.' !!}
                    </p>
                </div>
                <div class="col-md-6">
                    <div class="faq-container">

                        <div class="faq-list">
                            <!-- FAQ 1 -->
                            @if (isset($pageData['FAQ - Data']['_items']))
                                @foreach ($pageData['FAQ - Data']['_items'] as $faq)
                                    <article class="faq-item">
                                        <button class="faq-header" aria-expanded="false"
                                            aria-controls="faq-panel-{{ $loop->iteration }}"
                                            id="faq-trigger-{{ $loop->iteration }}">

                                            <span class="faq-question">
                                                {!! $faq['Main Paragraph'] ?? '' !!}
                                            </span>

                                            <span class="faq-icon" aria-hidden="true"></span>
                                        </button>

                                        <div class="faq-body" id="faq-panel-{{ $loop->iteration }}" role="region"
                                            aria-labelledby="faq-trigger-{{ $loop->iteration }}">

                                            <p>{!! $faq['Paragraph'] ?? '' !!}</p>
                                        </div>
                                    </article>
                                @endforeach
                            @endif

                            {{-- <article class="faq-item is-open">
                                    <button class="faq-header" aria-expanded="false" aria-controls="faq-panel-1"
                                        id="faq-trigger-1">
                                    <span class="faq-question">
                                        How does AI match candidates with job requirements?
                                    </span>
                                    <span class="faq-icon" aria-hidden="true"></span>
                                </button>
                                <div class="faq-body" id="faq-panel-1" role="region" aria-labelledby="faq-trigger-1">
                                    <p>
                                        Our AI analyzes skills, experience, and role requirements to define
                                        what a successful hire looks like, then scores each candidate
                                        against that profile. It continually learns from hiring outcomes to
                                        improve over time.
                                    </p>
                                </div>
                            </article> --}}

                            <!-- FAQ 2 -->
                            {{-- <article class="faq-item">
                                <button class="faq-header" aria-expanded="false" aria-controls="faq-panel-2"
                                    id="faq-trigger-2">
                                    <span class="faq-question">
                                        Is my company data safe when using your AI recruitment system?
                                    </span>
                                    <span class="faq-icon" aria-hidden="true"></span>
                                </button>
                                <div class="faq-body" id="faq-panel-2" role="region" aria-labelledby="faq-trigger-2">
                                    <p>
                                        Yes. Data is encrypted in transit and at rest, and access is limited
                                        to authorized users only. We follow industry best practices for
                                        security and compliance so your information stays protected.
                                    </p>
                                </div>
                            </article> --}}

                            <!-- FAQ 3 -->
                            {{-- <article class="faq-item">
                                <button class="faq-header" aria-expanded="false" aria-controls="faq-panel-3"
                                    id="faq-trigger-3">
                                    <span class="faq-question">
                                        How do HR managers search and filter candidates on the platform?
                                    </span>
                                    <span class="faq-icon" aria-hidden="true"></span>
                                </button>
                                <div class="faq-body" id="faq-panel-3" role="region" aria-labelledby="faq-trigger-3">
                                    <p>
                                        HR managers can filter by skills, experience level, location,
                                        salary range, availability, and more. Saved searches and smart
                                        suggestions make it easy to return to your favorite views in one
                                        click.
                                    </p>
                                </div>
                            </article> --}}

                            <!-- FAQ 4 -->
                            {{-- <article class="faq-item">
                                <button class="faq-header" aria-expanded="false" aria-controls="faq-panel-4"
                                    id="faq-trigger-4">
                                    <span class="faq-question">
                                        Can AI help reduce bias in the hiring process?
                                    </span>
                                    <span class="faq-icon" aria-hidden="true"></span>
                                </button>
                                <div class="faq-body" id="faq-panel-4" role="region" aria-labelledby="faq-trigger-4">
                                    <p>
                                        Our system focuses on skills, experience, and role requirements
                                        rather than demographic details. Combined with structured scorecards,
                                        this helps teams make decisions based on consistent, objective
                                        criteria.
                                    </p>
                                </div>
                            </article> --}}

                            <!-- FAQ 5 (default open) -->
                            {{-- <article class="faq-item">
                                <button class="faq-header" aria-expanded="true" aria-controls="faq-panel-5"
                                    id="faq-trigger-5">
                                    <span class="faq-question">
                                        How accurate are the AI-generated candidate recommendations?
                                    </span>
                                    <span class="faq-icon" aria-hidden="true"></span>
                                </button>
                                <div class="faq-body" id="faq-panel-5" role="region" aria-labelledby="faq-trigger-5">
                                    <p>
                                        The recommendation engine learns from job performance data, hiring
                                        patterns, and feedback from your team. While accuracy can vary by
                                        role and dataset size, most customers see higher-quality shortlists
                                        within the first few weeks of using the platform.
                                    </p>
                                </div>
                            </article> --}}

                            <!-- FAQ 6 -->
                            {{-- <article class="faq-item">
                                <button class="faq-header" aria-expanded="false" aria-controls="faq-panel-6"
                                    id="faq-trigger-6">
                                    <span class="faq-question">
                                        What types of roles work best with AI-assisted hiring?
                                    </span>
                                    <span class="faq-icon" aria-hidden="true"></span>
                                </button>
                                <div class="faq-body" id="faq-panel-6" role="region" aria-labelledby="faq-trigger-6">
                                    <p>
                                        AI is especially effective for repeatable roles in customer support,
                                        sales, operations, engineering, and marketing. The more data your
                                        team generates, the smarter and more precise the recommendations
                                        become.
                                    </p>
                                </div>
                            </article> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <section class="connecting">
        <div class="connecting_text">
            <h3 class="subHead">{{ $pageData['Sign Up as a Vendor']['Heading'] ?? 'Sign Up as a Vendor' }}</h3>
            <h2 class="mainHead">
                {{ $pageData['Sign Up as a Vendor']['Sub Heading'] ?? 'Create a Listing & Start Connecting with Clients' }}
            </h2>
            <p>{!! $pageData['Sign Up as a Vendor']['Paragraph'] ??
                'Signing up as a vendor at House of Gigs is simple and free! By joining our platform, you can showcase your services to potential clients looking for reliable event vendors. Create a detailed profile with your contact info, portfolio, and service offerings to stand out and start attracting bookings right away.' !!}</p>
            <a href="javascript:;" class="themeBtn">Get Started</a>
        </div>
    </section>

    <section class="brand-sec">
        <div class="container">
            <h2 class="mainHead">or select a category to find the best party planning services</h2>
            <div class="swiper partySlider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand18.webp') }}" class="img-fluid"
                                        alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>Bartenders</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand19.png') }}"
                                        class="img-fluid" alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>Catering</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand20.webp') }}" class="img-fluid"
                                        alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>DJs</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand21.webp') }}" class="img-fluid"
                                        alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>Kids</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand22.webp') }}" class="img-fluid"
                                        alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>Live Music</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand23.webp') }}" class="img-fluid"
                                        alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>Party Planners</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img
                                        src="{{ asset('front/images/brand24.webp') }}" class="img-fluid"
                                        alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>Photography</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapp">
                            <figure class="brand-imag">
                                <a href="{{ route('front.detail') }}"><img src="{{ asset('front/images/brand25.png') }}"
                                        class="img-fluid" alt="img"></a>
                            </figure>
                            <div class="brand-content">
                                <h5>Speakers</h5>
                                <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="swiper-slide">
                                <div class="brand-wrapp">
                                    <figure class="brand-imag">
                                        <img src="{{ asset('front/images/brand9.png') }}" class="img-fluid" alt="">
                                    </figure>
                                    <div class="brand-content">
                                        <h5>Bartenders</h5>
                                        <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="brand-wrapp">
                                    <figure class="brand-imag">
                                        <img src="{{ asset('front/images/brand10.png') }}" class="img-fluid" alt="">
                                    </figure>
                                    <div class="brand-content">
                                        <h5>Arts and crafts entertainment</h5>
                                        <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="brand-wrapp">
                                    <figure class="brand-imag">
                                        <img src="{{ asset('front/images/brand11.png') }}" class="img-fluid" alt="">
                                    </figure>
                                    <div class="brand-content">
                                        <h5>Comedians</h5>
                                        <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="brand-wrapp">
                                    <figure class="brand-imag">
                                        <img src="{{ asset('front/images/brand12.png') }}" class="img-fluid" alt="">
                                    </figure>
                                    <div class="brand-content">
                                        <h5>Games</h5>
                                        <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="brand-wrapp">
                                    <figure class="brand-imag">
                                        <img src="{{ asset('front/images/brand13.png') }}" class="img-fluid" alt="">
                                    </figure>
                                    <div class="brand-content">
                                        <h5>Karaoke</h5>
                                        <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="brand-wrapp">
                                    <figure class="brand-imag">
                                        <img src="{{ asset('front/images/brand14.png') }}" class="img-fluid" alt="">
                                    </figure>
                                    <div class="brand-content">
                                        <h5>Live performances</h5>
                                        <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="brand-wrapp">
                                    <figure class="brand-imag">
                                        <img src="{{ asset('front/images/brand15.png') }}" class="img-fluid" alt="">
                                    </figure>
                                    <div class="brand-content">
                                        <h5>Party buses</h5>
                                        <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="brand-wrapp">
                                    <figure class="brand-imag">
                                        <img src="{{ asset('front/images/brand16.png') }}" class="img-fluid" alt="">
                                    </figure>
                                    <div class="brand-content">
                                        <h5>Party themes (for adults and kids)</h5>
                                        <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="brand-wrapp">
                                    <figure class="brand-imag">
                                        <img src="{{ asset('front/images/brand17.png') }}" class="img-fluid" alt="">
                                    </figure>
                                    <div class="brand-content">
                                        <h5>Poetry</h5>
                                        <a href="{{ route('front.about') }}">Read More <i class="fal fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div> -->
                </div>
            </div>

            <div class="swiper-button-prevs party-prev">
                <i class="fas fa-chevron-left"></i>
            </div>
            <div class="swiper-button-nexts party-next">
                <i class="fas fa-chevron-right"></i>
            </div>
        </div>
    </section>



   <section class="products-sec">
        <div class="container">
            <h2 class="mainHead" data-aos="fade-up" data-duration="3000">
                {{ $homePage['Featured Products']['Heading'] ?? 'Featured Products' }}</h2>
            <div class="row" data-aos="fade-up" data-duration="3000">
                @if(isset($homePage['Featured Products Data']['_items']))
                    @foreach($homePage['Featured Products Data']['_items'] as $product)
                        <div class="col-md-3">
                            <div class="products-wrapp">

                                <figure class="products-img">
                                    <img src="{{ $product['Image'] ?? '' }}"
                                        class="img-fluid"
                                        alt="{{ $product['Heading'] ?? 'Product' }}">
                                </figure>

                                <div class="products-content">
                                    <a href="{{ $product['Link'] ?? route('front.vendors') }}">
                                        {{ $product['Heading'] ?? 'Product Name' }}
                                    </a>
                                </div>

                            </div>
                        </div>
                    @endforeach
                @endif

                {{-- <div class="col-md-3">
                    <div class="products-wrapp">
                        <figure class="products-img">
                            <img src="{{ asset('front/images/product1.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="products-content">
                            <a href="{{ route('front.vendors') }}">product name</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="products-wrapp">
                        <figure class="products-img">
                            <img src="{{ asset('front/images/product2.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="products-content">
                            <a href="{{ route('front.vendors') }}">product name</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="products-wrapp">
                        <figure class="products-img">
                            <img src="{{ asset('front/images/product3.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="products-content">
                            <a href="{{ route('front.vendors') }}">product name</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="products-wrapp">
                        <figure class="products-img">
                            <img src="{{ asset('front/images/product4.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="products-content">
                            <a href="{{ route('front.vendors') }}">product name</a>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>


    <section class="contact-sec">
        <div class="container">
            <div class="contact-top" data-aos="fade-up" data-duration="3000">
                <h2 class="mainHead">Create Your Event</h2>
                <p>Fill out the form below to publish your event</p>
            </div>
            <form class="contact-form" data-aos="fade-up" data-duration="3000">
                <div class="row justify-content-center">
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Event Name">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Description">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="date" class="form-control" placeholder="Event Date & Time">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <select name="location" class="form-control" required>
                                <option value="" disabled selected>Select a location</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->city }}, {{ $location->state }}, {{ $location->country }}">
                                        {{ $location->city }}, {{ $location->state }}, {{ $location->country }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="file" class="form-control" placeholder="Upload Image">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Ticket Info">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <h5>Organizer Info:</h5>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <input type="text" class="form-control contact-control" placeholder="Name">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <input type="text" class="form-control contact-control" placeholder="email">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <input type="text" class="form-control contact-control" placeholder="Phone Number">
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <button class="themeBtn">Publish Event</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
