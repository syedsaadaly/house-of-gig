@extends('vendor.layouts.app')

@section('content')
    @include('vendor.layouts.partials.topbar')

    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <div class="row flex-between-center">
                <div class="col-md">
                    <h5 class="mb-1">Edit Service</h5>
                    <small class="text-muted">Update your service information.</small>
                </div>
                <div class="col-auto">
                    <a href="{{ route('vendor.services.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('vendor.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Service Name</label>
                        <input type="text" class="form-control" name="name" value="{{ $service->name }}"
                            placeholder="Enter service name" required>
                    </div>

                    {{-- <div class="col-md-6">
                        <label class="form-label fw-bold">Price</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" name="price" min="1"
                                value="{{ $service->price }}" placeholder="Enter price" required>
                        </div>
                    </div> --}}

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Locations</label>

                        <div class="input-group mb-2">

                            <select name="location" class="form-control" required>
                                <option value="">Select a location</option>

                                @foreach ($locations as $location)
                                    @php
                                        $fullLocation =
                                            $location->city . ', ' . $location->state . ', ' . $location->country;
                                    @endphp
                                    <option value="{{ $fullLocation }}"
                                        {{ $service->location == $fullLocation ? 'selected' : '' }}>
                                        {{ $fullLocation }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Categories</label>

                        <div class="input-group mb-2">

                            <select name="vendor_category_id" class="form-control">
                                <option value="">Select Category</option>
                                @foreach ($vendorCategories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $service->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Sub Categories (Tags)</label>

                        <select name="sub_categories[]" class="form-control select2" multiple>
                            @foreach($subCategories as $sub)
                                <option value="{{ $sub->name }}"
                                    {{ in_array($sub->name, $selectedSubCategories) ? 'selected' : '' }}>
                                    {{ $sub->name }}
                                </option>
                            @endforeach
                        </select>

                        <small class="text-muted">Type & press enter to add new tag</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Service Image</label>
                        @if($remainingImages > 0 || $remainingImages === 'unlimited')
                            <input type="file" class="form-control" name="service_image" accept="image/*">
                        @else
                            <p class="text-danger">
                                Image upload limit reached
                            </p>
                        @endif

                        @if ($service->hasMedia('service_image'))
                            <div class="mt-2">
                                <img src="{{ $service->getFirstMediaUrl('service_image') }}" class="img-fluid rounded"
                                    style="height:120px;object-fit:cover">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Service Logo</label>

                        @if($remainingImages > 0 || $remainingImages === 'unlimited')
                            <input type="file" class="form-control" name="logo" accept="image/*">
                        @else
                            <p class="text-danger">
                                Image upload limit reached
                            </p>
                        @endif

                        @if ($service->hasMedia('logo'))
                            <div class="mb-2">
                                <img src="{{ $service->getFirstMediaUrl('logo') }}" class="img-fluid rounded border mt-3"
                                    style="height:120px;object-fit:cover">
                            </div>
                        @endif

                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Service Gallery</label>
                        @if($remainingImages > 0 || $remainingImages === 'unlimited')
                            <button type="button" class="btn btn-outline-primary w-100" id="openGalleryModal">
                                Manage Gallery
                            </button>
                        @else
                            <p class="text-danger">
                                Image upload limit reached
                            </p>
                        @endif
                        @if($remainingImages > 0 || $remainingImages === 'unlimited')
                            <input type="file" id="galleryInput" name="gallery[]" multiple accept="image/*" hidden>
                            <small class="text-muted">
                                @if($remainingImages === 'unlimited')
                                    You can upload unlimited images
                                @else
                                    You can upload {{ $remainingImages }} more image(s)
                                @endif
                            </small>
                        @endif

                        <input type="hidden" name="remove_gallery" id="removeGalleryInput">
                    </div>



                    <div class="col-md-12">
                        <label class="form-label fw-bold">Description</label>
                        <textarea class="form-control" name="description" rows="4" placeholder="Describe your service..." required>{{ $service->description }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" class="form-control" name="email" placeholder="Enter service Email" required value="{{ $service->content['email'] ?? '' }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Phone</label>
                        <input type="number" class="form-control" name="phone" placeholder="Enter service phone" required value="{{ $service->content['phone'] ?? '' }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Service Details</label>

                        @php
                            $details = $service->details;
                        @endphp

                        @if (is_array($details))
                            @foreach ($details as $index => $detail)
                                <div class="input-group mb-2">
                                    <span class="input-group-text">Detail {{ $index + 1 }}</span>
                                    <input type="text" class="form-control" name="details[]" value="{{ $detail }}"
                                        required>
                                    <button class="btn btn-outline-danger" type="button"
                                        onclick="this.closest('.input-group').remove()">Remove</button>
                                </div>
                            @endforeach
                        @else
                            <p class="text-danger">No details found or invalid format.</p>
                        @endif

                        <button type="button" class="btn btn-primary mt-2" id="add-detail-btn">
                            + Add Another Detail
                        </button>
                    </div>

                </div>

                <div class="text-end mt-4">
                    <button type="reset" class="btn btn-secondary me-2">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Service
                    </button>
                </div>

            </form>

        </div>
    </div>

    <div class="modal fade" id="galleryModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Manage Service Gallery</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="text-center mb-3">
                        <button type="button" class="btn btn-primary" id="chooseImagesBtn">
                            <i class="fas fa-upload me-1"></i> Add Images
                        </button>
                    </div>

                    <div class="row" id="galleryPreview">

                        @if (isset($service))
                            @foreach ($service->getMedia('gallery') as $media)
                                <div class="col-md-2 mb-3 gallery-item" data-id="{{ $media->id }}">
                                    <div class="position-relative">
                                        <img src="{{ $media->getUrl() }}" class="img-fluid rounded border"
                                            style="height:120px;object-fit:cover">

                                        <button type="button"
                                            class="btn btn-danger btn-sm position-absolute top-0 end-0 remove-existing">
                                            ✕
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="button" class="btn btn-success" id="doneGalleryBtn">
                        Done
                    </button>
                </div>

            </div>
        </div>
    </div>


@endsection

@push('custom-script')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $('.select2').select2({
            tags: true,
            width: '100%',
            placeholder: 'Select sub categories'
        });
    </script>
    <script>
        document.getElementById('add-detail-btn').addEventListener('click', function() {
            const parentDiv = this.closest('.col-md-12');
            const detailCount = parentDiv.querySelectorAll('.input-group').length;

            const newInputGroup = document.createElement('div');
            newInputGroup.classList.add('input-group', 'mb-2');

            newInputGroup.innerHTML = `
            <span class="input-group-text">Detail ${detailCount + 1}</span>
            <input type="text" class="form-control" name="details[]" required>
            <button class="btn btn-outline-danger" type="button" onclick="this.closest('.input-group').remove()">Remove</button>
        `;

            this.before(newInputGroup);
        });
    </script>
    <script>
        const openGalleryBtn = document.getElementById('openGalleryModal');
        const galleryInput = document.getElementById('galleryInput');
        const galleryPreview = document.getElementById('galleryPreview');
        const chooseImagesBtn = document.getElementById('chooseImagesBtn');
        const doneGalleryBtn = document.getElementById('doneGalleryBtn');
        const removeGalleryInput = document.getElementById('removeGalleryInput');

        const galleryModal = new bootstrap.Modal(
            document.getElementById('galleryModal')
        );

        let removedImages = [];

        openGalleryBtn.addEventListener('click', () => {
            galleryModal.show();
        });

        chooseImagesBtn.addEventListener('click', () => {
            galleryInput.click();
        });

        galleryInput.addEventListener('change', function() {
            Array.from(this.files).forEach(file => {
                const col = document.createElement('div');
                col.classList.add('col-md-2', 'mb-3');

                col.innerHTML = `
                <div class="position-relative">
                    <img src="${URL.createObjectURL(file)}"
                         class="img-fluid rounded border"
                         style="height:120px;object-fit:cover">
                </div>
            `;

                galleryPreview.appendChild(col);
            });
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-existing')) {
                const parent = e.target.closest('.gallery-item');
                const mediaId = parent.dataset.id;

                removedImages.push(mediaId);
                removeGalleryInput.value = removedImages.join(',');

                parent.remove();
            }
        });

        // done
        doneGalleryBtn.addEventListener('click', () => {
            galleryModal.hide();
        });
    </script>
@endpush
