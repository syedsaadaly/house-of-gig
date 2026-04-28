@extends('admin.layouts.app')
@section('content')

@include('admin.layouts.partials.topbar')

<div class="card">
    <div class="card-body">
        <h5 class="mb-3">Order Details</h5>

        <table class="table table-bordered">
            <tr>
                <th>User</th>
                <td>
                    @if($order->user)
                        {{ $order->user->name }} ({{ $order->user->email }})
                        <br>
                        <span class="badge bg-{{ $order->user->is_guest ? 'warning' : 'success' }}">
                            {{ $order->user->is_guest ? 'Guest User' : 'Registered User' }}
                        </span>
                    @else
                        Guest
                    @endif
                </td>
            </tr>

            <tr>
                <th>Package</th>
                <td>{{ $order->package->name ?? '-' }}</td>
            </tr>

            <tr>
                <th>Vendor</th>
                <td>{{ $order->vendor->user->name ?? '-' }}</td>
            </tr>

            <tr>
                <th>Amount</th>
                <td>${{ number_format($order->amount, 2) }}</td>
            </tr>

            <tr>
                <th>Status</th>
                <td>
                    <span class="badge bg-success">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
            </tr>

            <tr>
                <th>Payment ID</th>
                <td>{{ $order->payment_intent_id }}</td>
            </tr>

            <tr>
                <th>Date</th>
                <td>{{ $order->created_at->format('M d, Y h:i A') }}</td>
            </tr>
        </table>

        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mt-3">
            ← Back to Orders
        </a>
    </div>
</div>

@endsection
