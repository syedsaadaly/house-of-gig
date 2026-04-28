@extends('admin.layouts.app')

@section('content')
@include('admin.layouts.partials.topbar')

<div class="card shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="mb-0">Event Details</h5>
                <small class="text-muted">Complete information about the event</small>
            </div>
            <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card h-100">
                    @if($event && $event->getFirstMediaUrl('event_images'))
                        <img src="{{ $event->getFirstMediaUrl('event_images') }}"
                             class="card-img-top rounded"
                             style="object-fit: cover; height: 260px;"
                             alt="Event Image">
                    @else
                        <div class="d-flex align-items-center justify-content-center text-muted"
                             style="height:260px;">
                            No Image Available
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-md-8">
                <div class="card h-100 border">
                    <div class="card-body">

                        <h5 class="mb-3">
                            {{ $event->event_name }}
                        </h5>

                        <div class="mb-3">
                            <label class="fw-semibold text-muted mb-1">Description</label>
                            <p class="mb-0 text-dark">
                                {{ $event->description ?? '—' }}
                            </p>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <i class="fas fa-calendar-alt text-primary me-2"></i>
                                <strong>Date:</strong>
                                {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                            </div>

                            <div class="col-md-6 mb-2">
                                <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                <strong>Location:</strong>
                                {{ $event->location }}
                            </div>

                            <div class="col-md-6 mb-2">
                                <i class="fas fa-ticket-alt text-success me-2"></i>
                                <strong>Ticket Info:</strong>
                                {{ $event->ticket_info ?? '—' }}
                            </div>

                            <div class="col-md-6 mb-2">
                                <i class="fas fa-clock text-secondary me-2"></i>
                                <strong>Created:</strong>
                                {{ $event->created_at->format('d M Y, h:i A') }}
                            </div>
                        </div>

                        <hr>

                        <h6 class="mb-2">Organizer Information</h6>

                        <div class="mb-1">
                            <i class="fas fa-user me-2 text-dark"></i>
                            {{ $event->organizer_name }}
                        </div>

                        <div class="mb-1">
                            <i class="fas fa-envelope me-2 text-primary"></i>
                            {{ $event->organizer_email }}
                        </div>

                        <div>
                            <i class="fas fa-phone me-2 text-success"></i>
                            {{ $event->organizer_phone }}
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
