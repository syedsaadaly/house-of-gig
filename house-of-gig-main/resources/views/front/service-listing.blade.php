@extends('front.include.app')
@section('content')
<style>
    .filter-wrapper {
    margin-bottom: 30px;
}

.filter-wrapper h6 {
    font-weight: 600;
    margin-bottom: 10px;
}

.tags-wrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.tag {
    position: relative;
    display: inline-block;
    cursor: pointer;
}

.tag input[type="checkbox"] {
    display: none;
}

.tag span {
    display: inline-block;
    padding: 6px 15px;
    border-radius: 20px;
    background-color: #f1f1f1;
    color: #333;
    transition: all 0.3s ease;
    font-size: 14px;
    border: 1px solid #ddd;
}

.tag input[type="checkbox"]:checked + span {
    background-color: #dc3545;
    color: #fff;
    border-color: #dc3545;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

.tag span:hover {
    background-color: #dc3545;
    color: #fff;
}

</style>
    <div class="innerBan">
        <img src="{{ $pageData['Banner Vendor']['Background Image'] ?? asset('front/images/innerbnr1.png') }}" class="w-100"
            alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>{{ $pageData['Banner Vendor']['Heading'] ?? 'Vendor Listing' }}</h2>
                        <h3>{{ $category->name ?? '' }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="vendorlist-sec">
        <div class="container-fluid p-0">
            <div class="toplogin">
                <h3 class="mainHead">{{ $pageData['Explore Top Vendors']['Heading'] ?? 'Explore Top Vendors' }}</h3>
                <p>{!! $pageData['Explore Top Vendors']['Paragraph'] ?? 'Find trusted professionals for your event or special day.' !!}</p>
            </div>
            <h6 class="text-light mb-3" style="align-content: center;justify-content: center;text-align: center;display: flex;">Filter by Tags</h6>
            <div class="filter-wrapper" style="align-content: center;justify-content: center;text-align: center;display: flex;">
                <div class="tags-wrapper">
                    @foreach ($subcategories as $sub)
                        <label class="tag">
                            <input type="checkbox" name="subcategories[]" value="{{ $sub->id }}">
                            <span>{{ ucwords($sub->name) }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <div class="filter-main">
                        <h2>Filters</h2>
                        <form class="filter-form" id="filterForm" action="{{ route('front.search.service') }}"
                            method="GET">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select name="category_id" class="form-control" id="category_id">
                                            <option value="">Select Category</option>
                                            @foreach ($vendorCategory as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <input type="hidden" name="vendor_listing" value="vendor_listing">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Location</label>
                                        <select name="location" class="form-control" id="location_id">
                                            <option value="">Select location</option>
                                            @foreach ($locations as $location)
                                                <option
                                                    value="{{ $location->city }}, {{ $location->state }}, {{ $location->country }}">
                                                    {{ $location->city }}, {{ $location->state }},
                                                    {{ $location->country }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-danger w-100">Submit</button>
                        </form>

                        <a href="#" id="resetFilters" class="btn btn-secondary mt-2">Reset Filters</a>

                    </div>
                </div>

                <div class="col-md-12 col-sm-12">
                    <div class="listing-main">
                        <div id="vendorContainer">
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    @if ($services->isNotEmpty())
                                        <h2>Showing {{ $services->count() }} Services</h2>
                                    @endif
                                </div>
                                @foreach ($services as $service)
                                    <div class="col-md-4 col-sm-6 service-item">
                                        <a href="{{ route('front.services.show', $service->id) }}"
                                            class="text-decoration-none">
                                            <div class="listing-wrapp">

                                                <figure>
                                                    @if ($service->hasMedia('service_image'))
                                                        <img src="{{ $service->getFirstMediaUrl('service_image') }}"
                                                            class="img-fluid" alt="{{ $service->name }}">
                                                    @elseif($service->hasMedia('gallery'))
                                                        <img src="{{ $gallery0?->getUrl() ?? asset('front/images/services-placeholder.webp') }}"
                                                            class="img-fluid" alt="{{ $service->name }}">
                                                    @elseif($service->hasMedia('logo'))
                                                        <img src="{{ $service->getFirstMediaUrl('logo') }}"
                                                            class="img-fluid" alt="{{ $service->name }}">
                                                    @else
                                                        <img src="{{ asset('front/images/listimg1.png') }}"
                                                            class="img-fluid" alt="{{ $service->name }}">
                                                    @endif
                                                </figure>

                                                <div class="listing-overlay">
                                                    <div class="listing-content">
                                                        <h3>{{ $service->name }}</h3>
                                                        <p class="text-black opacity-75">
                                                            {{ Str::limit(strip_tags($service->description), 70) }}
                                                        </p>
                                                        <a href="#"
                                                            class="themeBtn mt-2">{{ $service->category->name ?? 'No Category' }}</a>
                                                    </div>
                                                    <div class="listingcontent mt-2">
                                                        <ul class="listing-info">
                                                            <li><i
                                                                    class="fas fa-map-marker-alt"></i>{{ $service->location ?? 'Location not set' }}
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach

                            </div>
                        </div>

                        <div id="serviceContainer" style="display: none;">
                            <div id="serviceResults"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
   <script>
        $(document).on('change','#category_id', function(){
            const getLocationsUrl = "{{ route('front.get.location') }}";
            let categoryId = $(this).val();

            $.ajax({
                url: getLocationsUrl,
                type: 'POST',
                data: {
                    category_id: categoryId,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    let $locationSelect = $('#location_id');
                    $locationSelect.empty();

                    if(response.status && response.locations.length > 0) {
                        $locationSelect.append('<option value="">Select location</option>');

                        $.each(response.locations, function(index, loc) {
                            let optionText = `${loc.city}, ${loc.state}, ${loc.country}`;
                            $locationSelect.append(
                                `<option value="${optionText}">${optionText}</option>`
                            );
                        });
                    } else {
                        $locationSelect.append('<option value="">No location available</option>');
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        });
   </script>
   <script>
    document.getElementById('resetFilters').addEventListener('click', function(e) {
        e.preventDefault();

        const form = document.getElementById('filterForm');
        form.reset();
        document.querySelectorAll('input[name="subcategories[]"]').forEach(cb => cb.checked = false);

    });
</script>
@endpush
