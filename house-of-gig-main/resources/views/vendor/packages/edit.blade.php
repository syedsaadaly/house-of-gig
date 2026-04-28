@extends('vendor.layouts.app')

@section('content')
    @include('vendor.layouts.partials.topbar')

    <div class="content">
        <!-- Header Section -->
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <div class="row flex-between-center">
                    <div class="col-md">
                        <h5 class="mb-0">Edit Package</h5>
                        <small class="text-muted">Edit the details of your package below.</small>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('vendor.packages.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('vendor.packages.update', $package->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Package Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            value="{{ $package->name }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input
                            type="number"
                            class="form-control"
                            name="price"
                            value="{{ $package->price }}"
                            required>
                    </div>

                    <select name="services[]" class="form-control select2" multiple>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}"
                                {{ $package->services->contains($service->id) ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="mb-4" id="pricing-container">
                        <label class="form-label d-block"><strong>Pricing Plans</strong></label>
{{--@dd($package->pricings)--}}
                        {{-- LOOP through existing pricings --}}
                        @foreach($package->pricings as $pricing)
                            <div class="pricing-row border p-3 mb-3 rounded bg-light">
                                {{-- CRITICAL: Include the ID so the controller knows which one to update vs create --}}
                                <input type="hidden" name="pricing_id[]" value="{{ $pricing->id }}">

                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="small">Plan Name (e.g. Monthly)</label>
                                        <input type="text" name="pricing_name[]" class="form-control" value="{{ $pricing->name }}" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small">Price ($)</label>
                                        <input type="number" step="0.01" name="pricing_price[]" class="form-control" value="{{ $pricing->price }}" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small">Interval</label>
                                        <select name="pricing_interval[]" class="form-control">
                                            <option value="month:1" {{ ($pricing->interval == 'month' && $pricing->interval_count == 1) ? 'selected' : '' }}>Monthly</option>
                                            <option value="month:6" {{ ($pricing->interval == 'month' && $pricing->interval_count == 6) ? 'selected' : '' }}>6 Months</option>
                                            <option value="year:1" {{ ($pricing->interval == 'year') ? 'selected' : '' }}>Yearly</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger w-100" onclick="this.closest('.pricing-row').remove()">Remove</button>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{-- If no pricings exist (fallback), show one empty row --}}
                        @if($package->pricings->isEmpty())
                            <div class="pricing-row border p-3 mb-3 rounded bg-light">
                                <input type="hidden" name="pricing_id[]" value="">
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
                                            <option value="month:1">Monthly</option>
                                            <option value="month:6">6 Months</option>
                                            <option value="year:1">Yearly</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger w-100" onclick="this.closest('.pricing-row').remove()">Remove</button>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <button type="button" class="btn btn-primary btn-sm mb-3" id="add-pricing-btn">
                            + Add More Pricing Plan
                        </button>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea
                            class="form-control"
                            name="description"
                            rows="3"
                            required>{{ $package->description }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Package Details</label>

                        @php
                            $details = $package->details;
                        @endphp

                        @if(is_array($details))
                            @foreach($details as $index => $detail)
                                <div class="input-group mb-2">
                                    <span class="input-group-text">Detail {{ $index + 1 }}</span>
                                    <input
                                        type="text"
                                        class="form-control"
                                        name="details[]"
                                        value="{{ $detail }}"
                                        required>
                                    <button class="btn btn-outline-danger" type="button" onclick="this.closest('.input-group').remove()">Remove</button>
                                </div>
                            @endforeach
                        @else
                            <p class="text-danger">Error: Package details could not be loaded or are not in the correct format.</p>
                        @endif

                        <button type="button" class="btn btn-primary mt-2" id="add-detail-btn">
                            + Add Another Detail
                        </button>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2">
                        <i class="fas fa-save"></i> Update Package
                    </button>

                </form>

            </div>
        </div>
    </div>
@endsection

@push('custom-script')
    <script>
        // Handle Adding New Pricing Rows
        document.getElementById('add-pricing-btn').addEventListener('click', function() {
            const newRow = document.createElement('div');
            newRow.classList.add('pricing-row', 'border', 'p-3', 'mb-3', 'rounded', 'bg-light');

            newRow.innerHTML = `
            <input type="hidden" name="pricing_id[]" value=""> <div class="row">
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
                        <option value="month:1">Monthly</option>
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

        document.getElementById('add-detail-btn').addEventListener('click', function() {
            const parentDiv = this.closest('.mb-3');
            const detailCount = parentDiv.querySelectorAll('.input-group').length;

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
