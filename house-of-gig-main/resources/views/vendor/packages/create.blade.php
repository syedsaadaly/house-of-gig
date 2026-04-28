@extends('vendor.layouts.app')

@section('content')
    @include('vendor.layouts.partials.topbar')

    <div class="content">
        <!-- Header Section -->
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <div class="row flex-between-center">
                    <div class="col-md">
                        <h5 class="mb-0">Add New Package</h5>
                        <small class="text-muted">Fill in the details below to add a new package.</small>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('vendor.packages.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Package Form -->
        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('vendor.packages.store') }}" method="POST">
                    @csrf

                    <!-- Package Name Field -->
                    <div class="mb-3">
                        <label class="form-label">Package Name</label>
                        <input type="text" class="form-control" name="name" required placeholder="Enter package name">
                    </div>

                    <!-- Package Price Field -->
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" class="form-control" name="price" required placeholder="Enter price">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select Services</label>
                        <select
                            name="services[]"
                            class="form-control select2"
                            multiple
                            required>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">
                                    {{ $service->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">You can select multiple services</small>
                    </div>

                    <!-- Package Description Field -->
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" required placeholder="Short description about this package"></textarea>
                    </div>


                        <div class="mb-4" id="pricing-container">
                            <label class="form-label d-block"><strong>Pricing Plans</strong></label>

                            <div class="pricing-row border p-3 mb-3 rounded bg-light">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="small">Plan Name (e.g. Monthly)</label>
                                        <input type="text" name="pricing_name[]" class="form-control" placeholder="Monthly Plan" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small">Price ($)</label>
                                        <input type="number" step="0.01" name="pricing_price[]" class="form-control" placeholder="19.99" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small">Interval</label>
                                        <select name="pricing_interval[]" class="form-control">
                                            <option value="month:1">Monthly</option>
                                            <option value="month:6">6 Months</option>
                                            <option value="year">Yearly</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger w-100" onclick="this.closest('.pricing-row').remove()">Remove</button>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-primary btn-sm mb-3" id="add-pricing-btn">
                                + Add More Pricing Plan
                            </button>
                        </div>

                        <hr>
                    <!-- Package Details Section (Dynamic) -->
                    <div class="mb-3" id="details-container">
                        <label class="form-label">Package Details</label>

                        <!-- Initial Detail Input Field -->
                        <div class="input-group mb-2">
                            <span class="input-group-text">Detail 1</span>
                            <input
                                type="text"
                                class="form-control"
                                name="details[]"
                                required
                                placeholder="e.g. 2 Photographers">
                            <button class="btn btn-outline-danger" type="button" onclick="this.closest('.input-group').remove()">Remove</button>
                        </div>

                        <!-- Button to Add More Detail Inputs -->
                        <button type="button" class="btn btn-primary mt-2" id="add-detail-btn">
                            + Add Another Detail
                        </button>
                    </div>

                    <!-- Save Package Button -->
                    <button type="submit" class="btn btn-success w-100 py-2">
                        <i class="fas fa-save"></i> Save Package
                    </button>
                </form>

            </div>
        </div>
    </div>

@endsection

@push('custom-script')
    <script>

        document.getElementById('add-pricing-btn').addEventListener('click', function() {
            const container = document.getElementById('pricing-container');
            const newRow = document.createElement('div');
            newRow.classList.add('pricing-row', 'border', 'p-3', 'mb-3', 'rounded', 'bg-light');

            newRow.innerHTML = `
            <div class="row">
                <div class="col-md-4">
                    <label class="small">Plan Name</label>
                    <input type="text" name="pricing_name[]" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="small">Price ($)</label>
                    <input type="number" step="0.01" name="pricing_price[]" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="small">Interval</label>
                    <select name="pricing_interval[]" class="form-control">
                        <option value="month:6">Monthly</option>
                        <option value="month:6">6 Months</option>
                        <option value="year">Yearly</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-danger w-100" onclick="this.closest('.pricing-row').remove()">Remove</button>
                </div>
            </div>
        `;
            this.before(newRow);
        });
        // Adding New Detail Fields Dynamically
        document.getElementById('add-detail-btn').addEventListener('click', function() {
            const container = document.getElementById('details-container');
            const detailCount = container.querySelectorAll('.input-group').length;

            const newInputGroup = document.createElement('div');
            newInputGroup.classList.add('input-group', 'mb-2');

            newInputGroup.innerHTML = `
                <span class="input-group-text">Detail ${detailCount + 1}</span>
                <input
                    type="text"
                    class="form-control"
                    name="details[]"
                    required>
                <button class="btn btn-outline-danger" type="button" onclick="this.closest('.input-group').remove()">Remove</button>
            `;

            this.before(newInputGroup); // Insert new input field before the button
        });
    </script>
    <script>
        $(document).ready(function () {
            $('.select2').select2({
                placeholder: "Select services",
                allowClear: true,
                width: '100%'
            });
        });
    </script>
@endpush
