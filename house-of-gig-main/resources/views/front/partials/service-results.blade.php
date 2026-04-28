@if($services->count())
    <div class="row">
        @foreach($services as $service)
            <div class="col-md-4 col-sm-6">
                <div class="listing-wrapp ">
                    <figure>
                        @if($service->hasMedia('service_image'))
                            {{-- Gets the first image from the gallery collection --}}
                            <img src="{{ $service->getFirstMediaUrl('service_image') ?? asset('front/images/services-placeholder.webp') }}" class="img-fluid" alt="{{ $service->name }}">
                        @elseif($service->hasMedia('logo'))
                            {{-- Fallback to logo if gallery is empty --}}
                            <img src="{{ $service->getFirstMediaUrl('logo') }}" class="img-fluid" alt="{{ $service->name }}">
                        @else
                            {{-- Final fallback to your default static image --}}
                            <img src="{{ asset('front/images/listimg1.png') }}" class="img-fluid" alt="{{ $service->name }}">
                        @endif
                    </figure>
                    <div class="listing-overlay">
                        <div class="listing-content">
                            <a href="{{ route('front.services.show', $service->id) }}">
                                <h3>{{ $service->name }}</h3>
                            </a>
                            <p>{{ $service->category->name ?? '' }}</p>
                        </div>
                        <div class="listingcontent">
                            <ul class="listing-info">
                                <li><i class="fas fa-map-marker-alt"></i>{{ $service->location ?? '' }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <p></p>
@endif
