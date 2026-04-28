@extends('front.include.app')
@section('content')

    {{-- <div class="innerBan">
    <img src="{{ $pageData['Banner Vendor']['Background Image'] ?? asset('front/images/innerbnr1.png') }}"
         class="w-100" alt="">
    <div class="overlay">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <h2>{{ $service->name }}</h2>
                </div>
            </div>
        </div>
    </div>
</div> --}}
    {{-- <section class="main-slider p-0 innerBan" id="serviceSlider">
        <div class="swiper-container homeSlider innerBannerSwiper">
            <div class="swiper-wrapper">

                @php
                    $serviceImages = $service->hasMedia('gallery') ? $service->getMedia('gallery') : collect();

                    $imagesToShow = [];

                    foreach ($serviceImages as $media) {
                        $imagesToShow[] = $media->getFullUrl();
                    }

                    $defaultImages = [asset('front/images/innerbnr1.png'), asset('front/images/innerbnr2.png')];

                    if (count($imagesToShow) === 0) {
                        $imagesToShow = $defaultImages;
                    }

                    if (count($imagesToShow) === 1) {
                        $imagesToShow[] = $defaultImages[0];
                    }
                @endphp

                @foreach ($imagesToShow as $image)
                    <div class="swiper-slide">
                        <div class="slide-inner bg-image" data-background="{{ $image }}" style="height:450px;">

                            <div class="container">
                                <div class="row aic">
                                    <div class="col-lg-12 text-center">
                                        <div class="slideOne">
                                            <h1 class="text-white" data-swiper-parallax="-200">
                                                {{ $service->name }}
                                            </h1>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach

            </div>

            <!-- SAME pagination like index -->
            <div class="swiper-pagination"></div>
        </div>
    </section> --}}

    <section class="service-gallery">
        <div class="container">
            <div class="swiper gallerySlider">
                <div class="swiper-wrapper">

                    @php
                        $serviceImages = $service->hasMedia('gallery') ? $service->getMedia('gallery') : collect();

                        $imagesToShow = [];

                        foreach ($serviceImages as $media) {
                            $imagesToShow[] = $media->getFullUrl();
                        }

                        $defaultImages = [asset('front/images/innerbnr1.png'), asset('front/images/innerbnr2.png')];

                        if (count($imagesToShow) === 0) {
                            $imagesToShow = $defaultImages;
                        }

                        if (count($imagesToShow) === 1) {
                            $imagesToShow[] = $defaultImages[0];
                        }
                    @endphp

                    @foreach ($imagesToShow as $image)
                        <div class="swiper-slide">
                            <div class="slide-inner bg-image" data-background="{{ $image }}" style="height:450px; background-repeat:no-repeat !important; background-position: center !important;background-size: cover !important;">

                                <div class="container">
                                    <div class="row aic">
                                        <div class="col-lg-12 text-center">
                                            <div class="slideOne">
                                                {{-- <h1 class="text-white" data-swiper-parallax="-200">
                                                {{ $service->name }}
                                            </h1> --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>


    <section class="service-detail py-5">
        <div class="container">

            <div class="row mb-5">
                <div class="col-md-8">
                    <div class="d-flex align-items-start mb-4">

                        @if ($service->hasMedia('logo'))
                            <div class="flex-shrink-0 mr-4">
                                <figure class="m-0"
                                    style="width: 120px; background: #fff; padding: 10px; border-radius: 12px;">
                                    <img src="{{ $service->getFirstMediaUrl('logo') }}" class="img-fluid"
                                        alt="{{ $service->name }}">
                                </figure>
                            </div>
                        @endif

                        <div class="flex-grow-1">
                            <h3 class="text-white mb-2">{{ $service->name }}</h3>

                            <p class="text-white opacity-75" style="white-space: pre-line;">
                                {{ $service->description ?? 'No description available for this service.' }}
                            </p>

                            @if(!empty($service->details))
                                @php
                                    $details = is_array($service->details) ? $service->details : json_decode($service->details, true);
                                @endphp

                                @if($details && count($details))
                                    <ul class="text-white opacity-75" style="list-style: disc inside; padding-left: 20px;">
                                        @foreach($details as $point)
                                            <li>{{ $point ?? '' }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="sticky-sidebar">
                        <div class="studioright-main p-4 mb-4">
                            <h3 class="mb-4">Contact Information</h3>
                            @if (!empty($service->location))
                                <div id="serviceMap" style="width:100%; height:250px; border-radius:10px; margin-bottom:15px;"></div>
                            @endif

                            <ul class="studiolist text-white list-unstyled">
                                @if (!empty($service->content['contact']['phone']))
                                    <li class="mb-3">
                                        <i class="fas fa-phone-alt mr-2 text-primary"></i>
                                        <strong>Phone:</strong> {{ $service->content['contact']['phone'] }}
                                    </li>
                                @endif

                                @if (!empty($service->content['contact']['email']))
                                    <li class="mb-3">
                                        <i class="fas fa-envelope mr-2 text-primary"></i>
                                        <strong>Email:</strong> {{ $service->content['contact']['email'] }}
                                    </li>
                                @endif

                                @if (!empty($service->location))
                                    <li class="mb-3">
                                        <i class="fas fa-map-marker-alt mr-2 text-primary"></i>
                                        <strong>Address:</strong> {{ $service->location }}
                                    </li>
                                @endif

                                @if (!empty($service->content['contact']['website']))
                                    <li class="mb-3">
                                        <i class="fas fa-globe mr-2 text-primary"></i>
                                        <strong>Website:</strong>
                                        <a href="{{ $service->content['contact']['website'] }}" target="_blank"
                                            class="text-white text-underline">
                                            {{ $service->content['contact']['website'] }}
                                        </a>
                                    </li>
                                @endif
                            </ul>

                            <button class="btn btn-danger w-100 mt-3" data-toggle="modal" data-target="#contactModal">
                                Contact Message
                            </button>

                        </div>
                    </div>
                </div>


            </div>

            <div class="row">
                <div class="col-md-12">
                    <h3 class="mb-4 text-white">Packages for this Service</h3>
                </div>

                @forelse ($service->packages as $package)
                    <div class="col-md-4">
                        <div class="studioright-main mb-4">
                            <h3>{{ $package->name }}</h3>
                            <h4>${{ $package->price }}</h4>

                            <ul class="studiolist text-white">
                                @foreach ($package->services as $pkgService)
                                    <li>
                                        <i class="fal fa-check"></i>
                                        {{ $pkgService->name }}
                                    </li>
                                @endforeach
                            </ul>

                            <a href="{{ route('pricing.index', $package->id) }}" class="themeBtn"
                                style="display:block;width:100%;text-align:center;">
                                Select
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12">
                        <p>No packages available for this service.</p>
                    </div>
                @endforelse




            </div>
            <div class="col-md-8 mt-4">
                    <div class="review-wrapper">

                        <div class="review-summary text-white mb-4 d-flex align-items-center">
                            <div class="me-4 text-center">
                                <h1 style="color:red; font-size: 3rem; margin: 0;">
                                    {{ number_format($average['rating'], 1) }}</h1>
                                <small>{{ $totalReviews }} Reviews</small>
                            </div>

                            <div class="flex-grow-1 ml-4">
                                @foreach (['rating', 'atmosphere', 'personel', 'price'] as $category)
                                    <div class="mb-2">
                                        <div class="d-flex justify-content-between">
                                            <span>{{ ucfirst(str_replace('personel', 'Personnel', $category)) }}</span>
                                            <span>{{ number_format($average[$category], 1) }}/5</span>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar" role="progressbar"
                                                style="width: {{ $percentages[$category] }}%; background-color: red;"
                                                aria-valuenow="{{ $percentages[$category] }}" aria-valuemin="0"
                                                aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @if ($service->reviews->count())
                            <div class="reviews-list mt-4">
                                @php
                                    $reviews = $service->reviews;
                                    $displayCount = min(3, $reviews->count());
                                    $showMoreButton = $reviews->count() > 3;
                                @endphp

                                {{-- Display first 3 reviews --}}
                                @foreach ($reviews->take(3) as $review)
                                    <div class="single-review mb-3 review-item">
                                        <strong>{{ $review->user->name }}</strong>

                                        <div class="stars">Rating:
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span class="star {{ $i <= $review->rating ? 'filled' : '' }}">★</span>
                                            @endfor
                                        </div>

                                        <div class="stars">Atmosphere:
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span class="star {{ $i <= $review->atmosphere ? 'filled' : '' }}">★</span>
                                            @endfor
                                        </div>

                                        <div class="stars">Personnel:
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span class="star {{ $i <= $review->personel ? 'filled' : '' }}">★</span>
                                            @endfor
                                        </div>

                                        <div class="stars">Price Tags:
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span class="star {{ $i <= $review->price ? 'filled' : '' }}">★</span>
                                            @endfor
                                        </div>

                                        <h5>{{ $review->title }}</h5>
                                        <p>{{ $review->comment }}</p>
                                        <small>{{ $review->created_at->format('F d, Y') }}</small>
                                    </div>
                                @endforeach

                                @if ($showMoreButton)
                                    <div id="more-reviews" style="display: none;">
                                        @foreach ($reviews->slice(3) as $review)
                                            <div class="single-review mb-3 review-item">
                                                <strong>{{ $review->user->name }}</strong>

                                                <div class="stars">Rating:
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <span
                                                            class="star {{ $i <= $review->rating ? 'filled' : '' }}">★</span>
                                                    @endfor
                                                </div>

                                                <div class="stars">Atmosphere:
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <span
                                                            class="star {{ $i <= $review->atmosphere ? 'filled' : '' }}">★</span>
                                                    @endfor
                                                </div>

                                                <div class="stars">Personnel:
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <span
                                                            class="star {{ $i <= $review->personel ? 'filled' : '' }}">★</span>
                                                    @endfor
                                                </div>

                                                <div class="stars">Price Tags:
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <span
                                                            class="star {{ $i <= $review->price ? 'filled' : '' }}">★</span>
                                                    @endfor
                                                </div>

                                                <h5>{{ $review->title }}</h5>
                                                <p>{{ $review->comment }}</p>
                                                <small>{{ $review->created_at->format('F d, Y') }}</small>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            {{-- Read More Button --}}
                            @if ($showMoreButton)
                                <div class="text-center mt-3">
                                    <button id="read-more-btn" class="btn btn-outline-danger text-white">
                                        Read More Reviews ({{ $reviews->count() - 3 }} more)
                                    </button>
                                    <button id="read-less-btn" class="btn btn-outline-danger" style="display: none;">
                                        Show Less
                                    </button>
                                </div>
                            @endif
                        @endif

                        {{-- Write a Review Form --}}
                        {{-- Form code remains the same --}}
                        <h2 class="mt-4">Write a Review</h2>
                        @auth
                            <form id="review-form" method="POST" action="{{ route('front.reviews.store', $service->id) }}">
                                @csrf
                                <div class="rating-section">
                                    <div class="rating-item">
                                        <div class="rating-label">Rating*</div>
                                        <div class="stars" id="rating-stars">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span class="star {{ $i <= old('rating', 0) ? 'filled' : '' }}"
                                                    data-value="{{ $i }}">★</span>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="rating" id="rating">
                                    </div>

                                    <div class="rating-item">
                                        <div class="rating-label">Personnel*</div>
                                        <div class="stars" id="personel-stars">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span class="star {{ $i <= old('personel', 0) ? 'filled' : '' }}"
                                                    data-value="{{ $i }}">★</span>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="personel" id="personel">
                                    </div>

                                    <div class="rating-item">
                                        <div class="rating-label">Atmosphere*</div>
                                        <div class="stars" id="atmosphere-stars">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span class="star {{ $i <= old('atmosphere', 0) ? 'filled' : '' }}"
                                                    data-value="{{ $i }}">★</span>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="atmosphere" id="atmosphere">
                                    </div>

                                    <div class="rating-item">
                                        <div class="rating-label">Price Tags*</div>
                                        <div class="stars" id="price-stars">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span class="star {{ $i <= old('price', 0) ? 'filled' : '' }}"
                                                    data-value="{{ $i }}">★</span>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="price" id="price">
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="title">Title of your Review</label>
                                    <input type="text" id="title" name="title" required>
                                </div>

                                <div class="form-group mt-2">
                                    <label for="comment">Comment</label>
                                    <textarea id="comment" name="comment" required></textarea>
                                </div>

                                <button type="submit" class="submit-btn mt-2">Submit</button>
                            </form>
                        @else
                            <p>Please <a href="{{ route('login') }}">login</a> to submit a review.</p>
                        @endauth

                    </div>
                </div>
        </div>
    </section>
    <!-- Contact Modal -->
    <div class="modal fade" id="contactModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white">

                <div class="modal-header border-0">
                    <h5 class="modal-title text-white ">Send a Message</h5>
                </div>

                <div class="modal-body">

                    @if (session('contact_success'))
                        <div class="alert alert-success">
                            {{ session('contact_success') }}
                        </div>
                    @endif

                    <form action="{{ route('service.contact.vendor', $service->id) }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>

                        <div class="form-group mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                        </div>

                        <div class="form-group mb-3">
                            <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                        </div>

                        <div class="form-group mb-3">
                            <textarea name="message" rows="4" class="form-control" placeholder="Your Message" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 ">
                            Send Message
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection
@push('scripts')
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD0NGfUbZL-gpeZoUrwG-uj7E5giBFyGFY"></script>
    @if (!empty($service->location))
        <script>
            function initServiceMap() {
                var geocoder = new google.maps.Geocoder();

                geocoder.geocode({ address: "{{ $service->location }}" }, function(results, status) {
                    if (status === "OK") {

                        var map = new google.maps.Map(document.getElementById("serviceMap"), {
                            zoom: 13,
                            center: results[0].geometry.location,
                            disableDefaultUI: false,
                        });

                        new google.maps.Marker({
                            map: map,
                            position: results[0].geometry.location
                        });

                    } else {
                        console.error("Geocode failed: " + status);
                    }
                });
            }

            google.maps.event.addDomListener(window, "load", initServiceMap);
        </script>
    @endif

    <script>
        var innerBannerSwiper = new Swiper('.innerBannerSwiper', {
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    </script>

    <script>
        const starGroups = document.querySelectorAll('.stars');

        starGroups.forEach(group => {
            const stars = group.querySelectorAll('.star');

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const value = parseInt(this.getAttribute('data-value'));

                    stars.forEach((s, index) => {
                        if (index < value) {
                            s.classList.add('filled');
                        } else {
                            s.classList.remove('filled');
                        }
                    });
                });

                star.addEventListener('mouseenter', function() {
                    const value = parseInt(this.getAttribute('data-value'));

                    stars.forEach((s, index) => {
                        if (index < value) {
                            s.style.color = '#00d4d4';
                        } else {
                            s.style.color = '#ddd';
                        }
                    });
                });
            });

            group.addEventListener('mouseleave', function() {
                stars.forEach(s => {
                    if (s.classList.contains('filled')) {
                        s.style.color = '#00d4d4';
                    } else {
                        s.style.color = '#ddd';
                    }
                });
            });
        });

        document.querySelectorAll('.stars').forEach(group => {
            const stars = group.querySelectorAll('.star');
            const hiddenInput = group.nextElementSibling || group.querySelector('input[type=hidden]');

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const value = parseInt(this.getAttribute('data-value'));
                    stars.forEach((s, index) => {
                        s.classList.toggle('filled', index < value);
                    });
                    hiddenInput.value = value;
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const readMoreBtn = document.getElementById('read-more-btn');
            const readLessBtn = document.getElementById('read-less-btn');
            const moreReviews = document.getElementById('more-reviews');

            if (readMoreBtn && moreReviews) {
                readMoreBtn.addEventListener('click', function() {
                    moreReviews.style.display = 'block';

                    readMoreBtn.style.display = 'none';
                    if (readLessBtn) {
                        readLessBtn.style.display = 'block';
                    }

                    moreReviews.scrollIntoView({
                        behavior: 'smooth',
                        block: 'nearest'
                    });
                });
            }

            if (readLessBtn) {
                readLessBtn.addEventListener('click', function() {
                    if (moreReviews) {
                        moreReviews.style.display = 'none';
                    }

                    if (readMoreBtn) {
                        readMoreBtn.style.display = 'block';
                    }
                    readLessBtn.style.display = 'none';

                    document.querySelector('.reviews-list').scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                });
            }
        });
    </script>
@endpush
