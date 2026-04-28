@extends('vendor.layouts.app')

@section('content')
    <div class="content">
        @include('vendor.layouts.partials.topbar')

        <div class="row g-3 mb-4">

            <div class="col-md-3">
                <div class="card shadow-sm border-start border-primary border-4">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Total Orders</h6>
                        <h3 class="fw-bold">{{ $totalOrders }}</h3>
                        <small class="text-muted">
                            <i class="fas fa-shopping-cart"></i> All Orders
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-start border-success border-4">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Completed Orders</h6>
                        <h3 class="fw-bold">{{ $completedOrders }}</h3>
                        <small class="text-success">
                            <i class="fas fa-check-circle"></i> Successful
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-start border-info border-4">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Total Earnings</h6>
                        <h3 class="fw-bold">${{ number_format($totalEarnings, 2) }}</h3>
                        <small class="text-muted">
                            <i class="fas fa-wallet"></i> Completed Orders
                        </small>
                    </div>
                </div>
            </div>

        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Recent Orders</h5>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Package</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th width="120">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Order::whereHas('package', function ($q) {
                                $q->where('vendor_id', auth()->user()->vendorProfile->id);
                            })->latest()->take(5)->get()
                        as $order)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $order->user->name ?? 'Guest' }}</td>
                                    <td>{{ $order->package->name ?? '-' }}</td>
                                    <td>${{ number_format($order->amount, 2) }}</td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $order->status === 'completed' || $order->status === 'paid' ? 'success' : 'primary' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                    <td>
                                        <a href="{{ route('vendor.orders.show', $order->id) }}"
                                            class="btn btn-sm btn-primary">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        No orders found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <a href="{{ route('vendor.orders.index') }}" class="btn btn-secondary mt-3">
                    View All Orders
                </a>
            </div>
        </div>

    </div>
@endsection
