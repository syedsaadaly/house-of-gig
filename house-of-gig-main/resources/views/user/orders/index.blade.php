@extends('user.layouts.app')

@section('content')
    @include('user.layouts.partials.topbar')

    <div class="container-fluid">

        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h3 class="mb-1">My Orders</h3>
                <small class="text-muted">Here are all your orders.</small>
            </div>
        </div>

        @if($orders->count())
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="ordersTable">
                            <thead class="bg-light">
                                <tr>
                                    <th>SR-No</th>
                                    <th>Package</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <!-- Using $loop->iteration to display sequential order numbers -->
                                        <td>{{ $loop->iteration }}</td>  <!-- This will display 1, 2, 3, ... -->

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
                                            <a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i> View
                                            </a>

                                            <form action="{{ route('user.orders.destroy', $order->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash-alt"></i> Delete
                                                </button>
                                            </form>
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
            </div>
        @endif

    </div>

    <script>
        $(document).ready(function() {
            $('#ordersTable').DataTable({
                "order": [[3, 'desc']],  // Default ordering by the date column (you can modify this)
                "paging": true,          // Enable pagination
                "searching": true,       // Enable search bar
                "lengthChange": true,    // Allow changing number of records per page
                "info": true,            // Show information about the table
                "autoWidth": false,      // Disable auto-width for better control
                "columnDefs": [
                    { "targets": [0, 1, 2, 3, 4], "orderable": true }  // Define columns that are sortable
                ]
            });
        });
    </script>

@endsection
