@extends('front.include.app')
@section('content')

<div class="innerBan">
    <img src="{{ $pageData['Banner Vendor']['Background Image'] ?? asset('front/images/innerbnr1.png') }}" class="w-100" alt="">
    <div class="overlay">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <h2>{{ $pageData['Banner Vendor']['Heading'] ?? 'Vendor Services' }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="vendor-services-sec">
    <div class="container-fluid p-0">
        <div class="row">
            <div class="col-md-12">
                <div class="profile-flex">
                    <div class="profile-overlay">
                        <figure class="profile-img">
                            <img src="{{ $vendor->getFirstMediaUrl('profile_image') ?? asset('front/images/profile1.png') }}" class="img-fluid" alt="{{ $vendor->user->name ?? 'Vendor' }}">
                        </figure>
                        <div class="profile-content">
                            <h4>{{ $vendor->user->name ?? 'Vendor Name' }}</h4>
                            <p>{{ $vendor->tagline ?? 'Premium services tailored for your special events.' }}</p>
                            <div class="profile-info">
                                <ul>
                                    <li><a href="#"><i class="fas fa-star"></i>4.9 (127 reviews)</a></li>
                                    <li><a href="#"><i class="fas fa-map-marker-alt"></i>{{ $vendor->location ?? 'Location not set' }}</a></li>
                                </ul>
                                <span>{{ $vendor->profession ?? 'Profession' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-8">
                <h2 class="top-heading">Services Offered</h2>

                @if($vendor->services->count())
                    @foreach($vendor->services as $service)
                        <div class="studioleft-main mb-4 p-3 border rounded">
                            <div class="studio-flex justify-content-between">
                                <h3>{{ $service->name ?? '' }}</h3>
                                <h5>${{ $service->price ?? '' }}</h5>
                            </div>
                            <p>{{ $service->description ?? '' }}</p>
                            <p>{{ $service->location ?? '' }}</p>

                            @if(!empty($service->details))
                                <ul class="studiolist">
                                    @foreach($service->details as $detail)
                                        <li><i class="fal fa-check"></i> {{ $detail }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No services available.</p>
                @endif
            </div>

            <div class="col-md-4">
                <h3>Packages</h3>
                @foreach($vendor->packages as $package)
                    <div class="studioright-main mb-3 p-3 border rounded">
                        <h4>{{ $package->name }}</h4>
                        <h5>${{ $package->price }}</h5>
                        @if(!empty($package->details))
                            <ul class="studiolist">
                                @foreach($package->details as $detail)
                                    <li><i class="fal fa-check"></i> {{ $detail }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <a href="{{ route('checkout.index', $package->id) }}" class="themeBtn w-100 text-center">Select Package</a>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
</section>

@endsection
