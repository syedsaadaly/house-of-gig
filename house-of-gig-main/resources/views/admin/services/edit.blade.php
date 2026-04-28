@extends('admin.layouts.app')

@section('content')
    @include('admin.layouts.partials.topbar')

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">Edit Service: {{ $service->name }}</h5>
                <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-secondary">Back</a>
            </div>

            <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Service Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $service->name) }}"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-control">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $service->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Location</label>
                        <select name="location" class="form-control">
                            <option value="">Select a location</option>

                            @php
                                $currentLocation = $service->location;
                                $locationExistsInList = false;

                                foreach ($locations as $loc) {
                                    if ("{$loc->city}, {$loc->state}, {$loc->country}" == $currentLocation) {
                                        $locationExistsInList = true;
                                        break;
                                    }
                                }
                            @endphp

                            @if (!$locationExistsInList && !empty($currentLocation))
                                <option value="{{ $currentLocation }}" selected>
                                    {{ $currentLocation }} (Current)
                                </option>
                            @endif

                            @foreach ($locations as $location)
                                @php
                                    $locString = "{$location->city}, {$location->state}, {$location->country}";
                                @endphp
                                <option value="{{ $locString }}" {{ $currentLocation == $locString ? 'selected' : '' }}>
                                    {{ $locString }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="4" class="form-control" required>{{ old('description', $service->description) }}</textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sync"></i> Update Service
                    </button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-light border">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
