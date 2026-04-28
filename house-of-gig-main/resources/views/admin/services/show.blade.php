@extends('admin.layouts.app')

@section('content')
    @include('admin.layouts.partials.topbar')

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Service Details</h4>
                <p class="text-muted mb-0">Complete information about this service</p>
            </div>

            <a href="{{ route('admin.services.index') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back to Services
            </a>

        </div>

        <div class="row g-4">

            {{-- Left Info Card --}}
            <div class="col-lg-8">
                <div class="card shadow-sm h-100">
                    <div class="card-body">

                        <div class="row g-4">

                            {{-- Service Name --}}
                            <div class="col-md-6">
                                <div class="p-3 border rounded h-100">
                                    <div class="text-muted small mb-1">
                                        <i class="fas fa-briefcase me-1"></i> Service Name
                                    </div>
                                    <div class="fw-semibold fs-6">
                                        {{ $service->name }}
                                    </div>
                                </div>
                            </div>

                            {{-- Category --}}
                            <div class="col-md-6">
                                <div class="p-3 border rounded h-100">
                                    <div class="text-muted small mb-1">
                                        <i class="fas fa-list me-1"></i> Category
                                    </div>
                                    <span class="badge bg-primary">
                                        {{ $service->category->name ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Vendor --}}
                            <div class="col-md-6">
                                <div class="p-3 border rounded h-100">
                                    <div class="text-muted small mb-1">
                                        <i class="fas fa-user me-1"></i> Vendor
                                    </div>
                                    <div class="fw-semibold">
                                        {{ $service->vendor->user->name ?? 'Admin' }}
                                    </div>
                                </div>
                            </div>

                            {{-- Location --}}
                            <div class="col-md-6">
                                <div class="p-3 border rounded h-100">
                                    <div class="text-muted small mb-1">
                                        <i class="fas fa-map-marker-alt me-1"></i> Location
                                    </div>
                                    <div class="fw-semibold">
                                        {{ $service->location ?? '—' }}
                                    </div>
                                </div>
                            </div>

                            {{-- Description --}}
                            <div class="col-12">
                                <div class="p-3 border rounded">
                                    <div class="text-muted small mb-2">
                                        <i class="fas fa-align-left me-1"></i> Description
                                    </div>
                                    <div class="bg-light rounded p-3">
                                        {!! nl2br(e($service->description)) !!}
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

            {{-- Right Meta Card --}}
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-info-circle me-1"></i> Service Info
                        </h6>

                        <ul class="list-group list-group-flush">

                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Created At</span>
                                <span class="fw-semibold">
                                    {{ $service->created_at->format('d M Y') }}
                                </span>
                            </li>

                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Last Updated</span>
                                <span class="fw-semibold">
                                    {{ $service->updated_at->format('d M Y') }}
                                </span>
                            </li>

                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Status</span>
                                <span class="badge bg-success">
                                    Active
                                </span>
                            </li>

                        </ul>

                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
