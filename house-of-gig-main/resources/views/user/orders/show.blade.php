@extends('user.layouts.app')

@section('content')
    @include('user.layouts.partials.topbar')

    <div class="container-fluid">

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h3 class="mb-1">Order #{{ $order->id }} Details</h3>
                <small class="text-muted">Here are the details of your order.</small>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <h5 class="mb-3">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <p><strong>Package:</strong> {{ $order->package->name }}</p>
                        </div>
                        @if($order->pricing)
                            <p><strong>Subscription Plan:</strong> {{ $order->pricing->name }}</p>
                            <p><strong>Billing Cycle:</strong>
                                Every {{ $order->pricing->interval_count }} {{ Str::plural($order->pricing->interval, $order->pricing->interval_count) }}
                            </p>
                        @endif

                        @if($order->status == 'paid')
                            <div class="alert alert-info mt-4">
                                <p>Your subscription is currently active.</p>

                                <form action="{{ route('user.subscription.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel your subscription? You will still have access until the end of the current cycle.');">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        Cancel Subscription
                                    </button>
                                </form>
                            </div>
                        @elseif($order->status == 'cancelled')
                            <div class="alert alert-warning mt-4">
                                Your subscription is set to cancel at the end of the current billing cycle.
                            </div>
                        @endif
                        <div class="subscription-status p-3 border rounded">
                            <h5>Subscription Status</h5>

                            @if($daysLeft > 0)
                                <p class="text-success">
                                    <strong>{{ $daysLeft }} days</strong> remaining in your current cycle.
                                </p>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-success" role="progressbar"
                                         style="width: {{ ($daysLeft / 30) * 100 }}%"></div>
                                </div>
                            @else
                                <p class="text-danger">Your subscription has expired or is pending payment.</p>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <p><strong>Status:</strong>
                                <span class="badge
                                    @if($order->status == 'paid') bg-success
                                    @elseif($order->status == 'pending') bg-warning
                                    @else bg-secondary @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <p><strong>Total Price:</strong> ${{ number_format($order->amount ?? 0, 2) }}</p>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

        <div class="card shadow-sm mb-3">
            <div class="card-body text-center">
                <a href="{{ route('user.orders.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Orders
                </a>
            </div>
        </div>

    </div>

@endsection
