<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Name</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ old('name', $membership->name ?? '') }}"
               required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Membership For</label>
        <select name="user_type" id="user_type" class="form-control" required>
            <option value="">Select Type</option>
            <option value="user"
                {{ old('user_type', $membership->user_type ?? '') == 'user' ? 'selected' : '' }}>
                User
            </option>
            <option value="vendor"
                {{ old('user_type', $membership->user_type ?? '') == 'vendor' ? 'selected' : '' }}>
                Vendor
            </option>
        </select>
    </div>

    <div id="dynamic-fields-container">
        <div id="user-fields" class="row" style="display: none;">
            <div class="col-md-12 mb-3">
                <label class="form-label">Package Type (User) <span class="text-danger">*</span></label>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input user-package" type="radio" name="user_package_type" value="basic" id="user_basic"
                                {{ old('user_package_type', $membership->package_type ?? '') == 'basic' && old('user_type', $membership->user_type ?? '') == 'user' ? 'checked' : '' }}>
                            <label class="form-check-label" for="user_basic">
                                Basic
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input user-package" type="radio" name="user_package_type" value="standard" id="user_standard"
                                {{ old('user_package_type', $membership->package_type ?? '') == 'standard' && old('user_type', $membership->user_type ?? '') == 'user' ? 'checked' : '' }}>
                            <label class="form-check-label" for="user_standard">
                                Standard
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input user-package" type="radio" name="user_package_type" value="advanced" id="user_advanced"
                                {{ old('user_package_type', $membership->package_type ?? '') == 'advanced' && old('user_type', $membership->user_type ?? '') == 'user' ? 'checked' : '' }}>
                            <label class="form-check-label" for="user_advanced">
                                Advanced
                            </label>
                        </div>
                    </div>
                </div>
                <div id="user-package-error" class="text-danger small" style="display: none;">Please select a package type</div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Number of Vendor Listings <span class="text-danger">*</span></label>
                <input type="number"
                       name="vendor_listings_count"
                       id="vendor_listings_count"
                       class="form-control"
                       value="{{ old('vendor_listings_count', $membership->vendor_listings_count ?? '') }}"
                       min="1">
                <small class="text-muted">Number of vendors this user can view</small>
            </div>
        </div>

        <div id="vendor-fields" class="row" style="display: none;">
            <div class="col-md-12 mb-3">
                <label class="form-label">Package Type (Vendor) <span class="text-danger">*</span></label>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input vendor-package" type="radio" name="vendor_package_type" value="basic" id="vendor_basic"
                                {{ old('vendor_package_type', $membership->package_type ?? '') == 'basic' && old('user_type', $membership->user_type ?? '') == 'vendor' ? 'checked' : '' }}>
                            <label class="form-check-label" for="vendor_basic">
                                Basic
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input vendor-package" type="radio" name="vendor_package_type" value="standard" id="vendor_standard"
                                {{ old('vendor_package_type', $membership->package_type ?? '') == 'standard' && old('user_type', $membership->user_type ?? '') == 'vendor' ? 'checked' : '' }}>
                            <label class="form-check-label" for="vendor_standard">
                                Standard
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input vendor-package" type="radio" name="vendor_package_type" value="advanced" id="vendor_advanced"
                                {{ old('vendor_package_type', $membership->package_type ?? '') == 'advanced' && old('user_type', $membership->user_type ?? '') == 'vendor' ? 'checked' : '' }}>
                            <label class="form-check-label" for="vendor_advanced">
                                Advanced
                            </label>
                        </div>
                    </div>
                </div>
                <div id="vendor-package-error" class="text-danger small" style="display: none;">Please select a package type</div>
            </div>

            <div class="col-md-6 mb-3" id="photos-count-container">
                <label class="form-label">Number of Photos Allowed <span class="text-danger">*</span></label>
                <input type="number"
                    name="photos_allowed"
                    id="photos_allowed"
                    class="form-control"
                    value="{{ old('photos_allowed', isset($membership) && $membership->photos_allowed == 'unlimited' ? '' : (isset($membership) ? $membership->photos_allowed : '')) }}"
                    min="1">
                <small class="text-muted" id="photos-note">Number of photos vendor can upload</small>
            </div>

            <div class="col-md-6 mb-3" id="advanced-message" style="display: none;">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Advanced package allows unlimited photos upload
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label class="form-label">Description</label>
        <textarea name="description"
                  class="form-control summernote"
                  rows="3">{{ old('description', $membership->description ?? '') }}</textarea>
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Price <span class="text-danger">*</span></label>
        <input type="number"
               step="0.01"
               name="price"
               class="form-control"
               value="{{ old('price', $membership->price ?? '') }}"
               required
               @if (isset($membership->price))
                @readonly(true)
               @endif>
        @if(isset($membership->price))
            <small class="text-muted">
                Price cannot be edited once the membership is created.
            </small>
        @endif
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Interval <span class="text-danger">*</span></label>
        <select name="interval" class="form-control" required>
            <option value="">Select</option>
            <option value="month"
                {{ old('interval', $membership->interval ?? '') == 'month' ? 'selected' : '' }}>
                Monthly
            </option>
        </select>
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Interval Count <span class="text-danger">*</span></label>
        <select name="interval_count" class="form-control" required @if (isset($membership->interval_count))
        @disabled(true)
        @endif>
            @foreach([1,3,6,12] as $count)
                <option value="{{ $count }}"
                    {{ old('interval_count', $membership->interval_count ?? '') == $count ? 'selected' : '' }}>
                    {{ $count }}
                </option>
            @endforeach
        </select>
        @if(isset($membership->interval_count))
            <small class="text-muted">
                Interval count cannot be changed once the membership is created.
            </small>
        @endif
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
            <option value="1" {{ old('status', $membership->status ?? 1) == 1 ? 'selected' : '' }}>
                Active
            </option>
            <option value="0" {{ old('status', $membership->status ?? 1) == 0 ? 'selected' : '' }}>
                Inactive
            </option>
        </select>
    </div>
</div>

@push('custom-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const userTypeSelect = document.getElementById('user_type');
    const userFields = document.getElementById('user-fields');
    const vendorFields = document.getElementById('vendor-fields');
    const vendorListingsCount = document.getElementById('vendor_listings_count');
    const photosAllowed = document.getElementById('photos_allowed');
    const photosCountContainer = document.getElementById('photos-count-container');
    const photosNote = document.getElementById('photos-note');
    const advancedMessage = document.getElementById('advanced-message');

    const userPackageRadios = document.querySelectorAll('.user-package');
    const vendorPackageRadios = document.querySelectorAll('.vendor-package');

    const userPackageError = document.getElementById('user-package-error');
    const vendorPackageError = document.getElementById('vendor-package-error');

    const isEditMode = {{ isset($membership) && $membership->id ? 'true' : 'false' }};

    let initialUserType = '';
    let initialVendorListingsCount = '';
    let initialPhotosAllowed = '';
    let initialPackageType = '';

    if (isEditMode) {
        initialUserType = '{{ $membership->user_type ?? "" }}';
        initialVendorListingsCount = '{{ $membership->vendor_listings_count ?? "" }}';
        initialPhotosAllowed = '{{ $membership->photos_allowed ?? "" }}';
        initialPackageType = '{{ $membership->package_type ?? "" }}';
    }

    function updateRequiredAttributes(userType) {
        if (userType === 'user') {
            userPackageRadios.forEach(radio => {
                radio.required = true;
            });
            vendorListingsCount.required = true;

            vendorPackageRadios.forEach(radio => {
                radio.required = false;
            });
            photosAllowed.required = false;
        } else if (userType === 'vendor') {
            vendorPackageRadios.forEach(radio => {
                radio.required = true;
            });

            const advancedSelected = document.getElementById('vendor_advanced')?.checked;
            photosAllowed.required = !advancedSelected;

            userPackageRadios.forEach(radio => {
                radio.required = false;
            });
            vendorListingsCount.required = false;
        } else {
            userPackageRadios.forEach(radio => {
                radio.required = false;
            });
            vendorPackageRadios.forEach(radio => {
                radio.required = false;
            });
            vendorListingsCount.required = false;
            photosAllowed.required = false;
        }
    }

    userTypeSelect.addEventListener('change', function() {
        const selectedValue = this.value;
        const isInitialLoad = !userFields.style.display && !vendorFields.style.display;

        userFields.style.display = 'none';
        vendorFields.style.display = 'none';
        advancedMessage.style.display = 'none';

        if (selectedValue === 'user') {
            userFields.style.display = 'block';

            if (!(isEditMode && isInitialLoad && initialUserType === 'user')) {
                userPackageRadios.forEach(radio => {
                    radio.checked = false;
                });
                vendorListingsCount.value = '';
            }
        } else if (selectedValue === 'vendor') {
            vendorFields.style.display = 'block';

            if (!(isEditMode && isInitialLoad && initialUserType === 'vendor')) {
                vendorPackageRadios.forEach(radio => {
                    radio.checked = false;
                });
                photosAllowed.value = '';
                photosCountContainer.style.display = 'block';
                photosNote.textContent = 'Number of photos vendor can upload';
            }
        }

        userPackageError.style.display = 'none';
        vendorPackageError.style.display = 'none';

        updateRequiredAttributes(selectedValue);
    });

    vendorPackageRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'advanced' && this.checked) {
                photosCountContainer.style.display = 'none';
                advancedMessage.style.display = 'block';
                photosAllowed.value = 'unlimited';
                photosAllowed.required = false;
            } else {
                photosCountContainer.style.display = 'block';
                advancedMessage.style.display = 'none';
                photosAllowed.required = true;

                if (this.value !== 'advanced') {
                    if (!isEditMode || photosAllowed.value === 'unlimited') {
                        photosAllowed.value = '';
                    }
                }
            }

            updateRequiredAttributes('vendor');
        });
    });

    userPackageRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            updateRequiredAttributes('user');
        });
    });

    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const selectedUserType = userTypeSelect.value;
        let isValid = true;

        if (selectedUserType === 'user') {
            const userPackageSelected = Array.from(userPackageRadios).some(radio => radio.checked);
            if (!userPackageSelected) {
                userPackageError.style.display = 'block';
                isValid = false;
            } else {
                userPackageError.style.display = 'none';
            }

            if (!vendorListingsCount.value) {
                vendorListingsCount.classList.add('is-invalid');
                isValid = false;
            } else {
                vendorListingsCount.classList.remove('is-invalid');
            }
        } else if (selectedUserType === 'vendor') {
            const vendorPackageSelected = Array.from(vendorPackageRadios).some(radio => radio.checked);
            if (!vendorPackageSelected) {
                vendorPackageError.style.display = 'block';
                isValid = false;
            } else {
                vendorPackageError.style.display = 'none';
            }

            const advancedSelected = document.getElementById('vendor_advanced')?.checked;
            if (!advancedSelected && !photosAllowed.value) {
                photosAllowed.classList.add('is-invalid');
                isValid = false;
            } else {
                photosAllowed.classList.remove('is-invalid');
            }
        }

        if (!isValid) {
            e.preventDefault();
            const firstError = document.querySelector('.is-invalid, [style*="display: block"]');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });

    @if(isset($membership) && $membership->user_type)
        const userType = '{{ $membership->user_type }}';
        userTypeSelect.value = userType;

        updateRequiredAttributes(userType);

        if (userType === 'user') {
            userFields.style.display = 'block';
        } else if (userType === 'vendor') {
            vendorFields.style.display = 'block';

            @if($membership->package_type == 'advanced' && $membership->user_type == 'vendor')
                const vendorAdvancedRadio = document.getElementById('vendor_advanced');
                if (vendorAdvancedRadio) {
                    vendorAdvancedRadio.checked = true;

                    photosCountContainer.style.display = 'none';
                    advancedMessage.style.display = 'block';
                    photosAllowed.value = 'unlimited';
                    photosAllowed.required = false;
                }
            @endif
        }

    @else
        updateRequiredAttributes('');
    @endif

    updateRequiredAttributes(userTypeSelect.value);
});
</script>
@endpush
