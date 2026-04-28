@extends('vendor.layouts.app')

@section('content')
    @include('vendor.layouts.partials.topbar')

    <div class="container-fluid py-4">

        <div class="card shadow-sm mb-4 border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0 fw-bold">Order #{{ $order->id }}</h3>
                    <small class="text-muted">Placed on {{ $order->created_at->format('M d, Y at h:i A') }}</small>
                </div>
                <a href="{{ route('vendor.orders.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to Orders
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0 fw-bold">Package Inclusions</h6>
                    </div>
                    <div class="card-body">
                        <h5>{{ $order->package->name }}</h5>
                        <ul class="list-group list-group-flush mt-3">
                            @if(is_array($order->package->details))
                                @foreach($order->package->details as $detail)
                                    <li class="list-group-item px-0">
                                        <i class="fas fa-check text-success me-2"></i> {{ $detail }}
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0 fw-bold">Subscription & Billing Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 border-end">
                                <p class="text-muted small mb-1">Purchased Plan</p>
                                <h5 class="fw-bold text-primary">{{ $order->pricing->name ?? 'Standard Plan' }}</h5>
                                <span class="badge bg-primary">
                                {{ ucfirst($order->pricing->interval ?? 'Month') }}ly Billing
                            </span>
                            </div>
                            <div class="col-md-6 ps-md-4">
                                <p class="text-muted small mb-1">Remaining Time</p>
                                @php
                                    $startDate = $order->created_at;
                                    $interval = $order->pricing->interval ?? 'month';
                                    $count = $order->pricing->interval_count ?? 1;

                                    // Dynamic End Date Calculation
                                    if($interval == 'month') {
                                        $endDate = $startDate->copy()->addMonths($count);
                                    } else {
                                        $endDate = $startDate->copy()->addYears($count);
                                    }

                                    $daysLeft = (int) ceil(now()->diffInDays($endDate, false));
                                @endphp

                                @if($daysLeft > 0)
                                    <h5 class="fw-bold mb-0 text-success">{{ $daysLeft }} Days Left</h5>
                                    <small class="text-muted">Cycle ends: {{ $endDate->format('M d, Y') }}</small>
                                @else
                                    <h5 class="fw-bold mb-0 text-danger">Expired</h5>
                                    <small class="text-muted">Ended on: {{ $endDate->format('M d, Y') }}</small>
                                @endif
                            </div>
                        </div>

                        <hr>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Total Revenue</p>
                                <h4 class="text-success fw-bold">${{ number_format($order->amount, 2) }}</h4>
                            </div>
                            <div class="col-md-6">
                                <p class="text-muted small mb-1">Stripe Subscription ID</p>
                                <code class="text-muted">{{ $order->stripe_subscription_id ?? 'N/A' }}</code>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-md-4">

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0 fw-bold">Customer Details</h6>
                    </div>
                    <div class="card-body text-center py-4">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px; font-size: 24px;">
                            {{ strtoupper(substr($order->user->name, 0, 1)) }}
                        </div>
                        <h5 class="mb-1">{{ $order->user->name ?? 'N/A' }}</h5>
                        <p class="text-muted mb-0 small">{{ $order->user->email ?? 'N/A' }}</p>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="mailto:{{ $order->user->email }}" class="btn btn-outline-primary btn-sm w-100">
                            <i class="fas fa-envelope me-1"></i> Contact Customer
                        </a>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <p class="text-muted small mb-1 text-uppercase fw-bold">Order Status</p>
                        <span class="badge w-100 py-2
                        @if($order->status == 'paid' || $order->status == 'active') bg-success
                        @elseif($order->status == 'pending') bg-warning
                        @else bg-secondary @endif" style="font-size: 14px;">
                        {{ strtoupper($order->status) }}
                    </span>

                        <div class="mt-4">
                            <p class="text-muted small mb-1">Payment Method</p>
                            <p class="mb-0 fw-bold"><i class="fab fa-stripe text-primary me-1"></i> Stripe Subscription</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
