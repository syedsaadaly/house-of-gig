@extends('admin.layouts.app')

@section('content')
    @include('admin.layouts.partials.topbar')

    <div class="card shadow-sm">
        <div class="card-body">

            <h5 class="mb-4">Add New Service</h5>

            <form action="{{ route('admin.services.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Service Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-control">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Location</label>
                        <select name="location" class="form-control">
                            <option value="">Select a location</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->city }}, {{ $location->state }}, {{ $location->country }}">
                                    {{ $location->city }}, {{ $location->state }}, {{ $location->country }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="4" class="form-control" required>{{ old('description') }}</textarea>
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Service
                    </button>

                    <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>
@endsection
