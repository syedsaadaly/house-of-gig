@extends('front.include.app')
@section('content')
    <section class="profile-sec">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-md-12">
                    <div class="profile-flex">
                        <div class="profile-overlay">
                            <figure class="profile-img">
                                <img src="{{ $vendor->getFirstMediaUrl('profile_image') ?? asset('front/images/profile1.png') }}"
                                    class="img-fluid" alt="{{ $vendor->user->name ?? 'Vendor' }}">
                            </figure>

                            <div class="profile-content">
                                <h4>{{ $vendor->user->name ?? 'Vendor Name' }}</h4>
                                <p>{{ $vendor->tagline ?? 'Premium services tailored for your special events.' }}</p>
                                <div class="profile-info">
                                    <ul>
                                        {{-- <li><a href=""><i class="fas fa-star"></i>4.9 (127 reviews)</a></li> --}}
                                        <li><a href=""><i
                                                    class="fas fa-map-marker-alt"></i>{{ $vendor->location ?? 'Location not set' }}</a>
                                        </li>
                                    </ul>
                                    <span>{{ $vendor->profession ?? 'Profession' }}</span>
                                </div>
                            </div>
                        </div>
                        {{-- <figure class="profiel-sub"> --}}
                        {{-- <img src="{{ $vendor->getFirstMediaUrl('portfolio_image') ?? asset('front/images/profile2.png') }}" class="img-fluid" alt="Portfolio"> --}}
                        {{-- <h5>View Portfolio</h5>
                        </figure> --}}


                        <figure class="profiel-sub">
                            <h5 id="viewPortfolioBtn" style="cursor:pointer;">
                                View Portfolio
                            </h5>
                        </figure>

                        <div id="profileImageModal" class="custom-modal" style="display: none">
                            <div class="modal-overlay">
                                <div class="modal-content">
                                    @if ($vendor->getFirstMediaUrl('portfolio_image'))
                                        <img src="{{ $vendor->getFirstMediaUrl('portfolio_image') }}"
                                            class="img-fluid rounded" alt="Portfolio Image">
                                    @else
                                        <p class="text-muted">No portfolio image uploaded.</p>
                                    @endif

                                    <button id="closeModalBtn" class="btn btn-secondary btn-sm mt-3">
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="studio-sec inner">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-md-8">
                    <div class="studio-overlay">
                        <div class="studioleft-main">
                            <h3>About {{ $vendor->user->name ?? 'Vendor' }}</h3>
                            <p>{{ $vendor->about ?? 'Description not available.' }}</p>
                            <h4>Experience: <span>{{ $vendor->experience ?? 'Not mentioned' }}</span></h4>
                        </div>

                        <h2 class="top-heading">Services Offered</h2>
                        @if ($vendor->services->count())
                            @foreach ($vendor->services as $service)
                                <div class="studioleft-main">
                                    <div class="studio-flex">
                                        <h3>{{ $service->name ?? ''}}</h3>
                                        {{-- <h5>${{ $service->price ?? ''}}</h5> --}}
                                    </div>
                                    <p>{{ $service->description ?? ''}}</p>
                                    <p>{{ $service->location ?? '' }}</p>

                                    @if (!empty($service->details))
                                        <ul class="studiolist text-white">
                                            @foreach ($service->details as $detail)
                                                <li><a href=""><i class="fal fa-check"></i> {{ $detail }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted">No services available.</p>
                        @endif

                        {{-- <h2 class="top-heading">Customer Reviews</h2>
                        <div class="studioleft-main">
                            <div class="studio-flex">
                                <h3>Emily Roberts</h3>
                                <ul class="star">
                                    @for ($i = 0; $i < 5; $i++)
                                        <li><a href=""><i class="fas fa-star"></i></a></li>
                                    @endfor
                                </ul>
                            </div>
                            <p>November 29, 2025</p>
                            <h6>Sarah did an amazing job on my wedding day! My makeup looked flawless and lasted all day and
                                night. Highly recommend!</h6>
                        </div> --}}
                    </div>
                </div>

                {{-- <div class="col-md-4">
                    @foreach ($vendor->packages as $package)
                        <div class="studioright-main"
                            style="padding: 15px; border: 1px solid #ddd; margin-bottom: 20px; box-sizing: border-box;">
                            <h3>{{ $package->name }}</h3>
                            <h4>${{ $package->price }}</h4>

                            <ul class="studiolist" style="padding-left: 20px; margin-bottom: 15px;">
                                @if (!empty($package->details))
                                    @foreach ($package->details as $detail)
                                        <li><a href="#"><i class="fal fa-check"></i> {{ $detail }}</a></li>
                                    @endforeach
                                @endif
                            </ul>

                            <a href="{{ route('checkout.index', $package->id) }}" class="themeBtn"
                                style="display: inline-block; padding: 10px 15px; text-align: center; width: 100%; box-sizing: border-box; text-decoration: none;">
                                Select Package
                            </a>
                        </div>
                    @endforeach

                    <div class="studioright-bottom" style="margin-top: 20px;">
                        <a href="#" class="themeBtn"
                            style="display: inline-block; padding: 10px 15px; text-align: center; width: 100%; margin-bottom: 10px; text-decoration: none;">
                            Book Service
                        </a>

                        <div class="studioright-bottombox" style="padding-top: 10px;">
                            <p>Have questions? Contact {{ $vendor->user->name ?? 'Vendor' }} directly to discuss your
                                needs.</p>
                            <a href="{{ route('front.contact') }}" class="themeBtn"
                                style="display: inline-block; padding: 10px 15px; text-align: center; width: 100%; text-decoration: none;">
                                Send Message
                            </a>
                        </div>
                    </div>
                </div> --}}


                <div class="col-md-4">
                    @foreach ($vendor->packages as $package)
                        <div class="studioright-main">
                            <h3>{{ $package->name }}</h3>
                            <h4>${{ $package->price }}</h4>
                            <ul class="studiolist">
                                @if ($package->services->isNotEmpty())
                                    @foreach ($package->services as $service)
                                        <li>
                                            <a href="javascript:void(0)">
                                                <i class="fal fa-check"></i> {{ $service->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                            <a href="{{ route('pricing.index', $package->id) }}" class="themeBtn"
                                >
                                Select Package
                            </a>

                            {{-- <a href="{{ route('checkout.index', $package->id) }}" class="themeBtn">
                                Select Package
                            </a> --}}

                        </div>
                    @endforeach

                    <div class="studioright-bottom">
                        {{-- <a href="#" class="themeBtn"
                            style="display: inline-block; width: 100%; padding: 10px 20px; text-align: center;
          background-color: var(--primary); color: #fff; border-radius: 5px; text-decoration: none;">
                            Book Service
                        </a> --}}

                        <div class="studioright-bottombox">
                            <p>Have questions? Contact {{ $vendor->user->name ?? 'Vendor' }} directly to discuss your
                                needs.</p>
                            <a href="{{ route('front.contact') }}" class="themeBtn">Send Message</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.getElementById('viewPortfolioBtn').addEventListener('click', function() {
            document.getElementById('profileImageModal').style.display = 'block';
        });

        document.getElementById('closeModalBtn').addEventListener('click', function() {
            document.getElementById('profileImageModal').style.display = 'none';
        });

        document.querySelector('.modal-overlay').addEventListener('click', function(e) {
            if (e.target === this) {
                document.getElementById('profileImageModal').style.display = 'none';
            }
        });
    </script>
@endpush
