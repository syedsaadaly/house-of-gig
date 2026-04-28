@extends('admin.layouts.app')

@section('content')

@include('admin.layouts.partials.topbar')

<div class="card mb-3">
    <div class="card-body">
        <h5 class="mb-0">Orders Management</h5>
        <p class="text-muted mb-0">All guest & registered user orders</p>
    </div>
</div>

<div class="card">
    <div class="card-body">

        @if($orders->count())
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" id="ordersTable">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Order Type</th>
                        <th>Package</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th width="100">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if($order->user)
                                <strong>{{ $order->user->name }}</strong><br>
                                <small class="text-muted">{{ $order->user->email }}</small>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="fas fa-user-slash"></i> Guest
                                </span>
                            @endif
                        </td>

                        <td>
                            @if(optional($order->user)->is_guest)
                                <span class="badge bg-warning">Guest Order</span>
                            @else
                                <span class="badge bg-success">Registered</span>
                            @endif
                        </td>

                        <td>
                            {{ $order->package->name ?? '-' }}
                        </td>

                        <td>
                            ${{ number_format($order->amount, 2) }}
                        </td>

                        <td>
                            <span class="badge bg-success">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td>
                            {{ $order->created_at->format('M d, Y') }}<br>
                            <small class="text-muted">
                                {{ $order->created_at->format('h:i A') }}
                            </small>
                        </td>

                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @else
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
            <h5>No Orders Found</h5>
        </div>
        @endif

    </div>
</div>

<!-- DataTables JS initialization -->
<script>
    $(document).ready(function() {
        $('#ordersTable').DataTable({
            "order": [[6, 'desc']],  // Default ordering by the date column (you can modify this)
            "paging": true,          // Enable pagination
            "searching": true,       // Enable search bar
            "lengthChange": true,    // Allow changing number of records per page
            "info": true,            // Show information about the table
            "autoWidth": false,      // Disable auto-width for better control
            "columnDefs": [
                { "targets": [0, 1, 2, 3, 4, 5, 6], "orderable": true }  // Define columns that are sortable
            ]
        });
    });
</script>

@endsection
