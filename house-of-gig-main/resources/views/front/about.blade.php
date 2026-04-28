@extends('front.include.app')
@section('content')

    <div class="innerBan about-banner">
        <img src="{{ $pageData['Banner About']['Image'] ?? '' }}" class="w-100" alt="">
        {{-- <img src="{{ asset('front/images/innerbnr1.png') }}" class="w-100" alt=""> --}}
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>
                            {{ $pageData['Banner About']['Heading'] ?? '' }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- <section class="about-sec">
                    <div class="container">
                        <div class="row align-items-center" data-aos="fade-up" data-duration="3000">
                            <div class="col-md-5">
                                <figure class="about-imag">
                                    <img src="{{ asset('front/images/aboutimg.webp') }}" class="img-fluid" alt="">
                                </figure>
                            </div>
                            <div class="col-md-7">
                                <div class="about-content">
                                    <h3 class="subHead">about us</h3>
                                    <h2 class="mainHead">House of Gigs</h2>
                                    <p>Welcome to House of Gigs, your premier destination for all your
                                        entertainment and party planning services! Whether you’re planning
                                        a wedding, a corporate event, a private party, or any other special
                                        occasion, we’ve got you covered.</p>
                                    <p>At House of Gigs, we believe that every event deserves the perfect entertainment. That’s why we’ve brought together a diverse and talented roster of bands, singers, DJs, party planners, and more to make your occasion unforgettable. Our mission is to take the stress out of event planning by providing a seamless and enjoyable booking experience.</p>
                                    <ul class="houselist">
                                        <li><i class="fas fa-star"></i> Expert party planners to help you create the perfect atmosphere.</li>
                                        <li><i class="fas fa-star"></i> Hassle-free booking and wedding planning services from start to finish.</li>
                                        <li><i class="fas fa-star"></i> A wide selection of live bands, solo artists, DJs, and more for every taste and style.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </section> -->

    <section class="about-sec">
        <div class="container">
            <div class="row align-items-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-5">
                    <figure class="about-imag">
                        <img src="{{ $pageData['About Us']['Image'] ?? '' }}" class="img-fluid" alt="">
                        {{-- <img src="{{ asset('front/images/aboutimg.webp') }}" class="img-fluid" alt=""> --}}
                    </figure>
                </div>
                <div class="col-md-6">
                    <div class="about-content">

                        <h2 class="mainHead">{{ $pageData['About Us']['Heading'] ?? '' }}</h2>

                        <p>{!! $pageData['About Us']['Paragraph'] ?? '' !!}</p>
                        {{-- <p>At House of Gigs, we believe that every event deserves the perfect entertainment. That’s why we’ve brought together a diverse and talented roster of bands, singers, DJs, party planners, and more to make your occasion unforgettable. Our mission is to take the stress out of event planning by providing a seamless and enjoyable booking experience.</p> --}}
                        {{-- <ul class="custom-list mt-5">
                            <li>Expert party planners to help you create the perfect atmosphere.</li>
                            <li>Hassle-free booking and wedding planning services from start to finish.</li>
                            <li>A wide selection of live bands, solo artists, DJs, and more for every taste and style.</li>
                        </ul> --}}
                        <ul class="custom-list mt-5">
                            @if (is_array($pageData['About Us']['Points'] ?? null))
                                @foreach ($pageData['About Us']['Points'] as $description)
                                    <li>{!! $description !!}</li>
                                @endforeach
                            @else
                                <li>{{ $pageData['About Us']['Points'] ?? '' }}</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="services-sec">
        <div class="container">
            <h3 class="subHead">
                {{ $pageData['Easy Steps to Create Your Perfect Event']['Heading'] ?? 'Easy Steps to Create Your Perfect Event' }}
            </h3>
            <h2 class="mainHead">
                {{ $pageData['Easy Steps to Create Your Perfect Event']['Sub Heading'] ?? 'The Client Process' }}</h2>

            <div class="row justify-content-center pt-5">
                <!-- 1 -->
                @if (isset($pageData['Easy Steps to Create Your Perfect Event - Data']['_items']))
                    @foreach ($pageData['Easy Steps to Create Your Perfect Event - Data']['_items'] as $easySteps)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="services-wrapp">
                                <div class="no">
                                    <h4 class="mainHead">{{ $loop->iteration }}</h4>
                                </div>
                                <figure class="services-imag mt-5">
                                    <img src="{{ $easySteps['Image'] ?? '' }}" class="img-fluid" alt="">
                                </figure>
                                <div class="services-content">
                                    <h4>{{ $easySteps['Heading'] ?? '' }}</h4>
                                    <p>{!! $easySteps['Paragraph'] ?? '' !!}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif


                <!-- 2 -->
                {{-- <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">2.</h4>
                        </div>
                        <figure class="services-imag mt-5">
                            <img src="{{ asset('front/images/client2.png') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Select Your Service</h4>
                            <p>Once you find a service that meets your needs, click on it to view more details, including availability, pricing, and reviews from other clients. This makes it easy to compare options, from wedding planners in United States to DJs and photographers.</p>
                        </div>
                    </div>
                </div> --}}

                <!-- 3 -->
                {{-- <div class="col-md-4 mb-5">
                    <div class="services-wrapp">
                        <div class="no">
                            <h4 class="mainHead">3.</h4>
                        </div>
                        <figure class="services-imag mt-5">
                            <img src="{{ asset('front/images/client3.png') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Book with Ease</h4>
                            <p>Choose your preferred date and time, and book the service directly through our platform. You’ll receive a confirmation email with all the necessary details.</p>
                        </div>
                    </div>
                </div> --}}

                <!-- 4 -->
                {{-- <div class="col-md-4 mb-5">
                    <div class="services-wrapp ">
                        <div class="no">
                            <h4 class="mainHead">4.</h4>
                        </div>
                        <figure class="services-imag mt-5">
                            <img src="{{ asset('front/images/client4.png') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="services-content">
                            <h4>Enjoy Your Event</h4>
                            <p>Sit back and enjoy the entertainment provided by our skilled service providers. After your event, don’t forget to leave a review to help others make informed decisions when choosing event planners in United States.
                            </p>
                        </div>
                    </div>
                </div> --}}

                <!-- 5 -->
                <!-- <div class="col-md-4">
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
                            </div> -->

            </div>
        </div>
    </section>

    <section class="mission">
        <div class="container">
            <div class="row">
                @if (isset($pageData['Section 5']['_items']))
                    @foreach ($pageData['Section 5']['_items'] as $section5)
                        <div class="col-md-4">
                            <div class="mission-card">
                                <figure class="services-imag">
                                    <img src="{{ $section5['Image'] ?? 'front/images/mission1.png' }}" class="img-fluid"
                                        alt="">
                                </figure>
                                <div class="mission-content">
                                    <h4>{{ $section5['Heading'] ?? 'Missions' }}</h4>
                                    <p>{!! $section5['Paragraph'] ?? '' !!}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

                {{-- <div class="col-md-4">
                    <div>
                        <figure class="services-imag mt-5">
                            <img src="{{ asset('front/images/mission2.png') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="mission-content">
                            <h4>Vision</h4>
                            <p>To become the leading online marketplace for event planning, where every celebration, big or small, is made easier and more memorable. We strive to empower wedding planners in United States and professional party planners with a wide range of reliable vendors, fostering creativity, connection, and exceptional experiences for every occasion.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div>
                        <figure class="services-imag mt-5">
                            <img src="{{ asset('front/images/mission3.png') }}" class="img-fluid" alt="">
                        </figure>
                        <div class="mission-content">
                            <h4>Values</h4>
                            <p>Our values focus on quality, convenience, creativity, trust, and customer satisfaction. We connect clients with reliable vendors, making event planning easy and seamless. We encourage creativity while ensuring trust and professionalism, delivering exceptional experiences for every celebration.</p>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>

    <section class="about-sec p-5">
        <div class="container">
            <div class="row align-items-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-7">
                    <div class="about-content">
                        <!-- <h3 class="subHead">about us</h3> -->
                        <!-- <h2 class="mainHead">House of Gigs</h2> -->
                        <h2 class="mainHead">
                            {{ $pageData['Your Go-To Platform for Event Planning Services in Atlanta']['Heading'] ?? '' }}
                        </h2>
                        <p>{!! $pageData['Your Go-To Platform for Event Planning Services in Atlanta']['Paragraph'] ?? '' !!}</p>
                        {{-- <p>We are tailored specifically for event planners in United States, offering a variety of options to make your event unforgettable. Our platform features services like event concept design, venue selection, catering, photography, and more, all provided by trusted local vendors. Whatever your celebration needs, from wedding planners in United States to corporate event support, we’ve got you covered!</p> --}}

                        <ul class="custom-list mt-3">
                            @if (is_array($pageData['About Us']['Points'] ?? null))
                                @foreach ($pageData['About Us']['Points'] as $description)
                                    <li>{!! $description !!}</li>
                                @endforeach
                            @else
                                <li>{{ $pageData['About Us']['Points'] ?? '' }}</li>
                            @endif
                        </ul>

                        {{-- <ul class="custom-list mt-3">
                            <li> Event Concept & Theme Design</li>
                            <li>Catering & Menu Planning</li>
                            <li>Photography & Videography Services</li>
                            <li>Entertainment & DJs</li>
                            <li>Lighting & AV Equipment</li>
                            <li>And more</li>
                        </ul> --}}

                        <!-- <a href="{{ route('front.about') }}" class="themeBtn">More About Us </a> -->
                    </div>
                </div>
                <div class="col-md-5">
                    <figure>
                        <img src="{{ $pageData['Your Go-To Platform for Event Planning Services in Atlanta']['Image'] ?? 'front/images/aboutimg.png' }}"
                            class="img-fluid w-100" alt="">
                    </figure>
                </div>

            </div>
        </div>
    </section>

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
    <section class="meet-sec">
        <div class="container">
            <h2 class="mainHead text-center" data-aos="fade-up" data-duration="3000">
                {{ $homePage['Meet Our Awesome']['Heading'] ?? 'Meet Our Awesome Team' }}
            </h2>

            <div class="row justify-content-center" data-aos="fade-up" data-duration="3000">

                @if (isset($homePage['Meet Our Awesome Team']['_items']))
                    @foreach ($homePage['Meet Our Awesome Team']['_items'] as $member)
                        <div class="col-md-4">
                            <div class="meet-wrapp text-center">

                                <figure class="meet-img">
                                    <img src="{{ $member['Image'] ?? '' }}" class="img-fluid"
                                        alt="{{ $member['Name'] ?? 'Team Member' }}">
                                </figure>

                                <div class="meet-content">
                                    <h4>{{ $member['Name'] ?? '' }}</h4>
                                    <ul class="meet-social d-flex justify-content-center p-0" style="list-style: none;">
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

    <section class="feedbak-sec">
        <div class="container">
            <div class="row justify-content-center" data-aos="fade-up" data-duration="3000">
                <div class="col-md-9">
                    <div class="swiper feedbakslider">
                        <div class="swiper-wrapper">
                            @if (isset($homePage['Feedback From Clients']['_items']))
                                @foreach ($homePage['Feedback From Clients']['_items'] as $client)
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

    <section class="dj">
        <div class="dj_text">
            <h3 class="subHead">
                {{ $pageData['Search for a wide variety of services']['Heading'] ?? 'Search for a wide variety of services' }}
            </h3>
            <h2 class="mainHead">
                {{ $pageData['Search for a wide variety of services']['Sub Heading'] ?? 'Easily Find Trusted Vendors for Your Event Needs' }}
            </h2>
            <p>{!! $pageData['Search for a wide variety of services']['Paragraph'] ??
                'Our user-friendly platform makes it simple to browse, compare, and book entertainment services with just a few clicks.' !!}</p>
            <a href="{{ route('front.category.services', ['id' => 0]) }}" class="themeBtn">FIND HELP FOR YOUR PARTY</a>
        </div>
    </section>

    @include('front.event-form')
@endsection
