@extends('front.include.app')
@section('content')
    <div class="preLoader black">
        <video autoplay muted playsinline class="preloader-video">
            <source src="{{ asset('front/images/8 Sec.mp4') }}" type="video/mp4" />
        </video>
    </div>

    <section class="main-slider p-0" id="mainSlider">
        <div class="swiper-container homeSlider">
            <div class="swiper-wrapper">
                @if (isset($pageData['Banner Section']['_items']))
                    @foreach ($pageData['Banner Section']['_items'] as $banner)
                        {{-- <div class="swiper-slide"> --}}
                        <div class="slide-inner bg-image" data-background="{{ $banner['Banner Image'] ?? '' }}">
                            <div class="container">
                                <div class="row aic">
                                    <div class="col-lg-12">

                                        <div class="slideOne">
                                            <h3>{{ $banner['First Heading'] ?? '' }}</h3>
                                            <h1 data-swiper-parallax="-200">{{ $banner['Second Heading'] ?? '' }}</h1>
                                            <p data-swiper-parallax="-200">{!! $banner['Banner Description'] ?? '' !!}</p>
                                            <form action="{{ route('front.search.service') }}" class="main-form">
                                                @csrf

                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">

                                                            <input type="text" name="service"
                                                                class="form-control first-control"
                                                                placeholder="What are you looking for?"
                                                                value="{{ old('service') }}">

                                                            <select name="location" class="form-control">
                                                                <option value="">Select a location</option>
                                                                @foreach ($locations as $location)
                                                                    <option
                                                                        value="{{ $location->city }}, {{ $location->state }}, {{ $location->country }}">
                                                                        {{ $location->city }}, {{ $location->state }},
                                                                        {{ $location->country }}
                                                                    </option>
                                                                @endforeach
                                                            </select>

                                                            <span>
                                                                <select name="category_id" class="form-control">
                                                                    <option value="">Select Category</option>
                                                                    @foreach ($vendorCategory as $category)
                                                                        <option value="{{ $category->id }}">
                                                                            {{ $category->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>

                                                                {{-- <button type="submit">
                                                                        <i class="far fa-search"></i>
                                                                    </button> --}}
                                                                <button type="submit"
                                                                    style="
        height:52px;
        width:60px;
        background:#e53935;
        border:none;
        border-radius:0 10px 10px 0;
        display:flex;
        align-items:center;
        justify-content:center;
        color:#fff;
        font-size:20px;
        cursor:pointer;
        transition:all 0.3s ease;
    "
                                                                    onmouseover="this.style.background='#c62828'"
                                                                    onmouseout="this.style.background='#e53935'">
                                                                    <i class="far fa-search"></i>
                                                                </button>

                                                            </span>

                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
            </div>
            @endforeach
            @endif
        </div>
        <div class="swiper-pagination"></div>
        </div>
    </section>

    @if (isset($services))
        <section class="services-sec">
            <div class="container">

                <h3 class="subHead">Search Results</h3>
                @if ($services->isNotEmpty())
                    <h2 class="mainHead">
                        {{ $services->count() }} Services Found
                    </h2>
                @endif

                <div class="row justify-content-center pt-5">

                    @forelse ($services as $service)
                        <div class="col-md-4 mb-5">
                            <div class="services-wrapp">

                                <div class="no">
                                    <h4 class="mainHead">{{ $loop->iteration }}</h4>
                                </div>
                                @php
                                    $gallery0 = $service
                                        ->getMedia('gallery')
                                        ->first(fn($media) => str_contains($media->name, 'gallery_0'));
                                @endphp

                                <figure class="services-imag">
                                    <img src="{{ $service->getFirstMediaUrl('service_image') ?? asset('front/images/services-placeholder.webp') }}"
                                        class="img-fluid" alt="{{ $service->name }}">
                                </figure>

                                <div class="services-content">
                                    <a href="{{ route('front.services.show', $service->id) }}">
                                        <h4>{{ $service->name }}</h4>
                                    </a>
                                    <p>
                                        {{ Str::limit($service->description, 120) }}
                                    </p>

                                    <p class="mb-1">
                                        <strong>Location:</strong> {{ $service->location }}
                                    </p>
                                </div>

                            </div>
                        </div>
                    @empty
                        <div class="col-md-12 text-center">
                            <p></p>
                        </div>
                    @endforelse

                </div>

            </div>
        </section>
    @endif


<section class="brand-sec">
    <div class="container">
        <h2 class="mainHead text-center">or select a category to find the best party planning services</h2>
        <div class="swiper partySlider">
            <div class="swiper-wrapper">
                @foreach ($categories as $category)
                    <div class="swiper-slide">
                        <a href="{{ route('front.category.services', $category->id) }}" class="brand-link-wrapper">
                            <div class="brand-wrapp"
                                 data-hover-img="{{ $category->getFirstMediaUrl('category_zoom_image') }}"
                                 data-default-img="{{ $category->getFirstMediaUrl('category_image') }}">

                                <figure class="brand-imag">
                                    <img src="{{ $category->getFirstMediaUrl('category_image') ?? '' }}"
                                        class="img-fluid main-cat-img" alt="{{ $category->slug }}">
                                </figure>

                                <div class="brand-content ml-3">
                                    <h5>{{ $category->name }}</h5>
                                    <span class="read-more-btn">Read More <i class="fal fa-arrow-right"></i></span>
                                </div>

                                <img src="{{ $category->getFirstMediaUrl('category_zoom_image') }}" alt="img"
                                    class="hover-img">
                            </div>
                        </a>
                    </div>
                @endforeach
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

    <section class="services-sec">
        <div class="container">
            <h3 class="subHead">{{ $pageData['Our Platform']['Heading'] ?? 'Our Platform' }}</h3>
            <h2 class="mainHead">{{ $pageData['Our Platform']['Sub Heading'] ?? 'The Vendor Process' }}</h2>

            <div class="row justify-content-center pt-5">

                <!-- 1 -->
                @if (isset($pageData['Our Platform Data']['_items']))
                    @foreach ($pageData['Our Platform Data']['_items'] as $platformItem)
                        <div class="col-lg-4 col-md-6 mb-5">
                            <div class="services-wrapp">
                                <div class="no">
                                    <h4 class="mainHead">{{ $loop->iteration }}</h4>
                                </div>
                                <figure class="services-imag">
                                    <img src="{{ $platformItem['Image'] ?? asset('front/images/services-placeholder.webp') }}"
                                        class="img-fluid" alt="">
                                </figure>
                                <div class="services-content">
                                    <h4>{{ $platformItem['Heading'] ?? '' }}</h4>
                                    <p>{!! $platformItem['Paragraph'] ?? '' !!}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

                {{-- <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">1.</h4>
                        </div>
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services4.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Create Your Profile</h4>
                            <p>Sign up and create a detailed profile showcasing your skills, experience, and portfolio.
                                The more details you provide, the easier it will be for clients to choose your services,
                                whether they’re looking for event planners in United States or trusted wedding planners in
                                United States.</p>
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
                            <h4>List Your Services</h4>
                            <p>Add your offerings with descriptions, pricing, and availability. Include high-quality photos
                                and videos to attract potential clients searching for wedding planning services or
                                professional party planners.</p>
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
                            <h4>Receive Bookings</h4>
                            <p>Clients can book your services directly through our platform. You’ll get notifications with
                                booking details so you can prepare with ease, ideal for busy United States event planners.
                            </p>
                        </div>
                    </div>
                </div> --}}

                <!-- 4 -->
                {{-- <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">4.</h4>
                        </div>
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services7.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Provide Exceptional Service</h4>
                            <p>Deliver with excellence, ensuring a memorable experience for your clients. Positive reviews
                                build your reputation and strengthen your profile among the best party planners in the area.
                            </p>
                        </div>
                    </div>
                </div> --}}

                <!-- 5 -->
                {{-- <div class="col-md-4">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">5.</h4>
                        </div>
                        <figure class="services-imag">
                            <img src="{{ asset('front/images/services8.webp') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Get Paid</h4>
                            <p>Clients pay providers directly for services rendered, ensuring fast and hassle-free
                                payments.</p>
                        </div>
                    </div>
                </div> --}}

            </div>
        </div>
    </section>

    <section class="about-sec">
        <div class="container">
            <div class="row align-items-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-5">
                    <figure class="about-imag">
                        <img src="{{ $pageData['Bringing Your Celebration to Life']['Image'] ?? asset('front/images/aboutimg.webp') }}"
                            class="img-fluid" alt="">
                    </figure>
                </div>
                <div class="col-md-6">
                    <div class="about-content">

                        <h2 class="mainHead">
                            {!! $pageData['Bringing Your Celebration to Life']['Heading'] ?? 'Bringing Your Celebration to Life' !!}
                        </h2>
                        <p>{!! $pageData['Bringing Your Celebration to Life']['Paragraph'] ??
                            'Your one-stop platform for all party needs, where party planners and
                                                                                                                                                                                                                                                                                                                        vendors showcase their services, from entertainment to venues, helping you plan the perfect event with ease. Whether you need trusted United States event planners for corporate functions, expert wedding planners in United States, or reliable vendors for private celebrations, our platform makes it simple to connect with the right professionals.' !!}</p>

                        {{-- <ul class="custom-list mt-5">
                            <li>Event Concept & Theme Design</li>
                            <li>Venue Selection & Decoration</li>
                            <li>Catering & Menu Planning</li>
                            <li>Photography & Videography Services</li>
                            <li>Event Staffing & Coordination</li>
                        </ul> --}}
                        <ul class="custom-list mt-5">
                            @if (is_array($pageData['Bringing Your Celebration to Life']['Points'] ?? null))
                                @foreach ($pageData['Bringing Your Celebration to Life']['Points'] as $description)
                                    <li>{!! $description !!}</li>
                                @endforeach
                            @else
                                <li>{{ $pageData['Bringing Your Celebration to Life']['Points'] ?? '' }}</li>
                            @endif
                        </ul>

                        <!-- <a href="{{ route('front.about') }}" class="themeBtn">More About Us </a> -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-sec about2">
        <div class="container">
            <div class="row align-items-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-7">
                    <div class="about-content">
                        <h2 class="mainHead">
                            {{ $pageData['How it Works for Vendor']['Heading'] ?? 'How it Works for Vendor' }}</h2>
                        <p style="width: fit-content;">{!! $pageData['How it Works for Vendor']['Paragraph'] ??
                            'As a service provider, you can subscribe to our platform for free and gain access to a wide client base, marketing tools, and a seamless booking system. This free subscription boosts your visibility, helps grow your business, and ensures a smooth experience for both you and your clients. From wedding planning services to United States event planners, vendors gain exposure and more bookings.
                                                                                                                                                                                                                                                                                                                        Follow the simple steps to enjoy a hassle-free experience on our platform. For any questions, our support team is here to help.' !!}</p>


                        <h6>"{{ $pageData['How it Works for Vendor']['Sub Heading'] ?? 'Key details you can share about your business' }}"
                        </h6>
                        <ul class="custom-list mt-3">
                            @if (is_array($pageData['How it Works for Vendor']['Points'] ?? null))
                                @foreach ($pageData['How it Works for Vendor']['Points'] as $point)
                                    <li>{{ $point }}</li>
                                @endforeach
                            @else
                                <li>{{ $pageData['How it Works for Vendors']['Points'] ?? '' }}</li>
                            @endif
                        </ul>

                        <!-- <a href="{{ route('front.about') }}" class="themeBtn">More About Us </a> -->
                    </div>
                </div>
                <div class="col-md-5">
                    <figure>
                        <img src="{{ $pageData['How it Works for Vendor']['Image'] ?? asset('front/images/works-img.webp') }}"
                            class="img-fluid w-100" alt="">
                    </figure>
                </div>

            </div>
        </div>
    </section>

    <section class="solotuion-sec">
        <div class="container-fluid">
            <h3 class="subHead text-center">{{ $pageData['Discover']['Heading'] ?? 'Discover' }}</h3>
            <h2 class="mainHead" data-aos="fade-up" data-duration="3000">
                {{ $pageData['Discover']['Sub Heading'] ?? 'Solutions For Your Party Planning Needs' }}</h2>
            <div class="row justify-content-center" data-aos="fade-up" data-duration="3000">

                {{--                @if (isset($pageData['Discover Data']['_items'])) --}}
                {{--                    @foreach ($pageData['Discover Data']['_items'] as $discoverItem) --}}
                {{--                        <div class="col-md-3"> --}}
                {{--                            <div class="solotuion-wrapp"> --}}

                {{--                                <figure class="solotuion-img"> --}}
                {{--                                    <img src="{{ $discoverItem['Image'] ?? '' }}" class="img-fluid" --}}
                {{--                                        alt="{{ $discoverItem['Heading'] ?? '' }}"> --}}
                {{--                                </figure> --}}

                {{--                                <div class="solotuion-content"> --}}
                {{--                                    <h4>{{ $discoverItem['Heading'] ?? '' }}</h4> --}}
                {{--                                </div> --}}

                {{--                                <div class="solotuion-position"> --}}
                {{--                                    <h4>{{ $discoverItem['Heading'] ?? '' }}</h4> --}}
                {{--                                    <p>{!! $discoverItem['Paragraph'] ?? '' !!}</p> --}}
                {{--                                    <a href="{{ $discoverItem['Button'] ?? '#' }}" class="themeBtn">more details</a> --}}
                {{--                                </div> --}}

                {{--                            </div> --}}
                {{--                        </div> --}}
                {{--                    @endforeach --}}
                {{--                @endif --}}
                @if (isset($mainCat))
                    @foreach ($mainCat as $vendorCat)
                        <div class="col-md-3">
                            <div class="solotuion-wrapp">

                                <figure class="solotuion-img">
                                    <img src="{{ $vendorCat->getFirstMediaUrl('category_image') ?? '' }}"
                                        class="img-fluid" alt="{{ $vendorCat->name ?? '' }}">
                                </figure>

                                <div class="solotuion-content">
                                    <h4>{{ $vendorCat->name ?? '' }}</h4>
                                </div>

                                <div class="solotuion-position">
                                    <p>{{ ucwords($vendorCat->description) ?? '' }}</p>
                                    <a href="{{ route('front.category.services', ['id' => $vendorCat->id]) }}"
                                        class="themeBtn">more details</a>
                                </div>

                            </div>
                        </div>
                    @endforeach
                @endif

                <div class="col-md-12">
                    <div class="solution-btn text-center">
                        <a href="{{ route('front.category.services', ['id' => 0]) }}" class="themeBtn">View All
                            Solutions</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="meet-sec">
        <div class="container">
            <h2 class="mainHead" data-aos="fade-up" data-duration="3000">
                {{ $pageData['Meet Our Awesome']['Heading'] ?? 'Meet Our Awesome Team' }}</h2>

            <div class="row justify-content-center" data-aos="fade-up" data-duration="3000">

                @if (isset($pageData['Meet Our Awesome Team']['_items']))
                    @foreach ($pageData['Meet Our Awesome Team']['_items'] as $member)
                        <div class="col-md-4">
                            <div class="meet-wrapp">
                                <figure class="meet-img">
                                    <img src="{{ $member['Image'] ?? '' }}" class="img-fluid"
                                        alt="{{ $member['Name'] ?? 'Team Member' }}">
                                </figure>

                                <div class="meet-content">
                                    <h4>{{ $member['Name'] ?? '' }}</h4>
                                    <ul class="meet-social">
                                        <li><a href="{{ $member['Facebook Link'] ?? '#' }}"><i
                                                    class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="{{ $member['Instagram Link'] ?? '#' }}"><i
                                                    class="fab fa-instagram"></i></a></li>
                                        <li><a href="{{ $member['Twitter Link'] ?? '#' }}"><i
                                                    class="fab fa-twitter"></i></a></li>
                                        <li><a href="{{ $member['Linkedin Link'] ?? '#' }}"><i
                                                    class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
    <section class="products-sec">
        <div class="container">
            <h2 class="mainHead" data-aos="fade-up" data-duration="3000">
                {{ $pageData['Featured Products']['Heading'] ?? 'Featured Products' }}</h2>
            <div class="row" data-aos="fade-up" data-duration="3000">
                @if (isset($pageData['Featured Products Data']['_items']))
                    @foreach ($pageData['Featured Products Data']['_items'] as $product)
                        <div class="col-md-3">
                            <div class="products-wrapp">

                                <figure class="products-img">
                                    <img src="{{ $product['Image'] ?? '' }}" class="img-fluid"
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
            </div>
        </div>
    </section>

    <section class="feedbak-sec">
        <div class="container">
            <div class="row justify-content-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-9">
                    <div class="swiper feedbakslider">
                        <div class="swiper-wrapper">
                            @if (isset($pageData['Feedback From Clients']['_items']))
                                @foreach ($pageData['Feedback From Clients']['_items'] as $client)
                                    <div class="swiper-slide">
                                        <div class="feedbak-content">
                                            <h2 class="mainHead">
                                                {{ $client['Heading'] ?? '' }}
                                            </h2>
                                            <p>
                                                {!! $client['Paragraph'] ?? '' !!}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            @endif

                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
            <img src="{{ asset('front/images/feedbakimg1.webp') }}" class="img-fluid feedbakimg1" alt="">
            <img src="{{ asset('front/images/feedbakimg2.webp') }}" class="img-fluid feedbakimg2" alt="">
        </div>
    </section>

    <section class="best-sec">
        <div class="container-fluid">
            <div class="best_bg">
                <div class="container">
                    <div class="row justify-content-between align-items-center">
                        <div class="col-md-5">
                            <h2 class="mainHead">
                                {!! $pageData['Services']['Heading'] ??
                                    'find reliable
                                                                                                                                                                                                                                                                                                                                                                                                party planning
                                                                                                                                                                                                                                                                                                                                                                                                services in United States
                                                                                                                                                                                                                                                                                                                                                                                                area' !!}
                            </h2>
                            <a href="{{ route('front.category.services', ['id' => 0]) }}" class="themeBtn">View All
                                Solutions</a>
                        </div>

                        <div class="col-md-4">
                            {{-- <figure>
                                <img src="{{ $pageData['Services']['Image'] ?? asset('front/images/best-right') }}"
                                    alt="img" class="img-fluid">
                            </figure> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- <div id="brand-modal" class="modal">
        <div class="modal-overlay"></div>
        <div class="modal-content">
            <button class="close-btn">&times;</button>

            <img id="modal-img" src="" alt="Brand Preview">

            <div class="modal-footer">
                <a href="#" id="modal-category-link" class="themeBtn">Go to Category</a>
            </div>
        </div>
    </div> --}}

    @include('front.event-form')
@endsection

@push('scripts')
    {{-- <script>
        $(document).ready(function() {
            const $modal = $('#brand-modal');
            const $modalImg = $('#modal-img');
            const $modalCategoryLink = $('#modal-category-link');

            $('.brand-link-wrapper').on('click', function(e) {
                e.preventDefault();

                const newSrc = $(this).data('image');
                const newUrl = $(this).data('url');

                if (newSrc && newUrl) {
                    $modalImg.attr('src', newSrc);
                    $modalCategoryLink.attr('href', newUrl);
                    $modal.addClass('is-active');
                }
            });

            $('.close-btn, .modal-overlay').on('click', function() {
                $('#brand-modal').removeClass('is-active');
                $modalImg.attr('src', '');
            });

            $(document).on('keydown', function(e) {
                if (e.key === "Escape") {
                    $('#brand-modal').removeClass('is-active');
                    $modalImg.attr('src', '');
                }
            });
        });
    </script> --}}
@endpush
