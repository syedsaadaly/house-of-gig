@extends('front.include.app')
@section('content')
    <div class="innerBan">
        <img src="{{ $pageData['Banner Vendor']['Background Image'] ?? asset('front/images/innerbnr1.png') }}" class="w-100"
            alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>{{ $pageData['Banner Vendor']['Heading'] ?? 'Vendor Listing' }}</h2>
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
                                    <h2>Showing {{ $vendors->count() }} vendors</h2>
                                </div>

                                @foreach ($vendors as $index => $vendor)
                                    @php
                                        $isLocked = $index >= $allowedVendors;
                                    @endphp

                                    <div class="col-md-3 col-sm-6 vendor-item {{ $isLocked ? 'vendor-locked' : '' }}">
                                        <div class="listing-wrapp">

                                            <div class="vendor-blur-content">
                                                <figure>
                                                    <img src="{{ $vendor->getFirstMediaUrl('profile_image') ?: asset('front/images/listimg1.png') }}"
                                                        class="img-fluid" alt="{{ $vendor->name }}">
                                                </figure>

                                                <div class="listing-overlay">
                                                    <div class="listing-content">
                                                        <h3>{{ $vendor->name }}</h3>
                                                        <p>{{ $vendor->profession }}</p>
                                                    </div>

                                                    <div class="listingcontent">
                                                        <ul class="listing-info mt-2">
                                                            <li>
                                                                <i class="fas fa-map-marker-alt"></i>
                                                                {{ $vendor->location ?? 'Location not set' }}
                                                            </li>
                                                        </ul>

                                                        @if(!$isLocked)
                                                            <a href="{{ route('front.detail', $vendor->id) }}" class="themeBtn">
                                                                View Profile
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            @if($isLocked)
                                                <div class="vendor-overlay-text">
                                                    Upgrade Package to view
                                                </div>
                                            @endif

                                        </div>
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
        $(document).ready(function() {
            // 1. Handle Form Submit
            $('#filterForm').on('submit', function(e) {
                e.preventDefault();
                performSearch($(this).attr('action'), $(this).serialize());
            });

            // 2. Handle Pagination (The "Silent" way)
            // We use $(document) to ensure it works even after HTML is replaced
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault(); // STOP the URL change
                e.stopImmediatePropagation(); // STOP other scripts from interfering

                var url = $(this).attr('href');

                if (url && url !== '#') {
                    // We pass an empty object because the URL already has the filters
                    // inside it thanks to ->appends($request->all())
                    performSearch(url, {});
                }
            });

            function performSearch(url, data) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    data: data,
                    beforeSend: function() {
                        // visual feedback
                        $('#serviceResults').css('opacity', '0.5');
                    },
                    success: function(response) {
                        $('#serviceResults').css('opacity', '1');

                        // Toggle visibility
                        $('#vendorContainer').hide();
                        $('#serviceContainer').show();

                        // Inject the new HTML partial
                        $('#serviceResults').html(response);

                        // Scroll back to the top of the results smoothly
                        $('html, body').animate({
                            scrollTop: $('#serviceContainer').offset().top - 100
                        }, 400);
                    },
                    error: function() {
                        $('#serviceResults').css('opacity', '1');
                        alert('Error loading results.');
                    }
                });
            }

            // Reset filters
            $('#resetFilters').on('click', function(e) {
                e.preventDefault();

                // Reset the form
                $('#filterForm')[0].reset();

                // Hide service results
                $('#serviceContainer').hide();

                // Show original vendors
                $('#vendorContainer').show();
            });
        });
    </script>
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
@endpush
