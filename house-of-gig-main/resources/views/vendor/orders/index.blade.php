@extends('vendor.layouts.app')

@section('content')
@include('vendor.layouts.partials.topbar')

<div class="container-fluid">

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h3 class="mb-1">Orders Received</h3>
            <small class="text-muted">All orders received on your packages</small>
        </div>
    </div>

    @if($orders->count())
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="ordersTable">
                        <thead>
                            <tr>
                                <th>SR-No</th>
                                <th>User</th>
                                <th>Package</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $order->user->name ?? '-' }} <br>
                                        <small class="text-muted">{{ $order->user->email ?? '' }}</small>
                                    </td>

                                    <td>{{ $order->package->name ?? '-' }}</td>

                                    <td>
                                        <span class="badge
                                            @if($order->status == 'paid') bg-success
                                            @elseif($order->status == 'pending') bg-warning
                                            @else bg-secondary @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>

                                    <td>{{ $order->created_at->format('M d, Y') }}</td>

                                    <td>
                                        <a href="{{ route('vendor.orders.show', $order->id) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
            <h5>No Orders Found</h5>
            <p class="text-muted">You haven't received any orders yet.</p>
        </div>
    @endif

</div>

<script>
$(document).ready(function () {
    $('#ordersTable').DataTable({
        order: [[4, 'desc']]
    });
});
</script>

@endsection
