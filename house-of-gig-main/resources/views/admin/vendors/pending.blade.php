@extends('admin.layouts.app')

@section('content')
@include('admin.layouts.partials.topbar')

<div class="card shadow-sm">
    <div class="card-body">

        <h5 class="mb-3">Pending Vendors</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Vendor</th>
                        <th>Email</th>
                        <th>Profession</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($vendors->where('status', 'pending') as $vendor)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $vendor->name }}</strong><br>
                                <small class="text-muted">
                                    {{ $vendor->vendorProfile->location ?? 'N/A' }}
                                </small>
                            </td>
                            <td>{{ $vendor->email }}</td>
                            <td>{{ $vendor->vendorProfile->profession ?? '—' }}</td>
                            <td>
                                <span class="badge bg-warning">Pending</span>
                            </td>
                            <td>{{ $vendor->created_at->format('d M Y') }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="btn btn-sm btn-primary me-1">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <!-- Approve -->
                                <form action="{{ route('admin.vendors.approve', $vendor->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this vendor?')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>

                                <!-- Reject -->
                                <form action="{{ route('admin.vendors.reject', $vendor->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Reject this vendor?')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No pending vendors found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
