@extends('vendor.layouts.app')
@section('content')
    @include('vendor.layouts.partials.topbar')

    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <div class="row flex-between-center">
                <div class="col-md">
                    <h5 class="mb-1">Add New Service</h5>
                    <small class="text-muted">Create a new service offering.</small>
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

            <form action="{{ route('vendor.services.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Service Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter service name" required>
                    </div>

                    {{-- <div class="col-md-6">
                        <label class="form-label fw-bold">Price</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" name="price" placeholder="Enter price"
                                min="1" required>
                        </div>
                    </div> --}}

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Locations</label>

                        <div class="input-group mb-2">

                            <select name="location" class="form-control" required>
                                <option value="">Select Location</option>

                                @foreach ($locations as $location)
                                    <option value="{{ $location->city }}, {{ $location->state }}, {{ $location->country }}">
                                        {{ $location->city }}, {{ $location->state }}, {{ $location->country }}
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

                                @foreach ($vendorCategories as $vendorCategory)
                                    <option value="{{ $vendorCategory->id ?? '' }}">
                                        {{ $vendorCategory->name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Sub Categories (Tags)</label>

                        <select name="sub_categories[]" class="form-control select2" multiple>
                            @foreach($subCategories as $sub)
                                <option value="{{ $sub->name }}">{{ $sub->name }}</option>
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
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Service Gallery</label>
                        @if($remainingImages > 0 || $remainingImages === 'unlimited')
                            <button type="button" class="btn btn-outline-primary w-100" id="openGalleryModal">
                                Select Gallery Images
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
                    </div>


                    <div class="col-md-8">
                        <label class="form-label fw-bold">Description</label>
                        <textarea class=" form-control" name="description" rows="4" placeholder="Describe your service..." required></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" class="form-control" name="email" placeholder="Enter service Email" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Phone</label>
                        <input type="number" class="form-control" name="phone" placeholder="Enter service phone" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Service Details</label>

                        <div class="input-group mb-2">
                            <span class="input-group-text">Detail 1</span>
                            <input type="text" class="form-control" name="details[]" placeholder="Enter detail" required>
                            <button class="btn btn-outline-danger" type="button"
                                onclick="this.closest('.input-group').remove()">Remove</button>
                        </div>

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
                        <i class="fas fa-save me-1"></i> Save Service
                    </button>
                </div>

            </form>

        </div>
    </div>

    <div class="modal fade" id="galleryModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Select Gallery Images</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="text-center mb-3">
                        <button type="button" class="btn btn-primary" id="chooseImagesBtn">
                            <i class="fas fa-upload me-1"></i> Choose Images
                        </button>
                    </div>

                    <div class="row" id="galleryPreview"></div>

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
            <input type="text" class="form-control" name="details[]" placeholder="Enter detail" required>
            <button class="btn btn-outline-danger" type="button" onclick="this.closest('.input-group').remove()">Remove</button>
        `;

            this.before(newInputGroup);
        });
    </script>
    <script>
        const openModalBtn = document.getElementById('openGalleryModal');
        const galleryModal = new bootstrap.Modal(document.getElementById('galleryModal'));
        const chooseImagesBtn = document.getElementById('chooseImagesBtn');
        const galleryInput = document.getElementById('galleryInput');
        const galleryPreview = document.getElementById('galleryPreview');
        const doneGalleryBtn = document.getElementById('doneGalleryBtn');

        let selectedFiles = [];

        openModalBtn.addEventListener('click', () => {
            galleryModal.show();
        });

        chooseImagesBtn.addEventListener('click', () => {
            galleryInput.click();
        });

        galleryInput.addEventListener('change', function() {
            selectedFiles = Array.from(this.files);
            galleryPreview.innerHTML = '';

            selectedFiles.forEach((file, index) => {
                const col = document.createElement('div');
                col.classList.add('col-md-3', 'mb-3');

                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.classList.add('img-fluid', 'rounded', 'border');
                img.style.height = '120px';
                img.style.objectFit = 'cover';

                col.appendChild(img);
                galleryPreview.appendChild(col);
            });
        });

        doneGalleryBtn.addEventListener('click', () => {
            if (selectedFiles.length > 0) {
                openModalBtn.innerText = selectedFiles.length + ' Images Selected';
            }
            galleryModal.hide();
        });
    </script>
@endpush
