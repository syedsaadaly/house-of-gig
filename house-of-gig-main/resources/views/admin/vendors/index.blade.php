@extends('admin.layouts.app')

@section('content')
    @include('admin.layouts.partials.topbar')

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">All Vendors</h5>
                <div>
                    {{-- <a href="{{ route('admin.vendors.pending') }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-user-clock"></i> Pending Approvals
                        @php
                            $pendingCount = \App\Models\User::role('vendor')->where('status', 'pending')->count();
                        @endphp
                        @if ($pendingCount > 0)
                            <span class="badge bg-danger">{{ $pendingCount }}</span>
                        @endif
                    </a> --}}
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="vendorsTable">
                    <thead class="bg-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Vendor</th>
                            <th>Email</th>
                            <th>Profession</th>
                            <th>Status</th>
                            <th width="120">Joined</th>
                            <th width="180" class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($vendors as $vendor)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $vendor->name }}</strong><br>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        {{ $vendor->vendorProfile->location ?? 'N/A' }}
                                    </small>
                                </td>

                                <td>{{ $vendor->email }}</td>

                                <td>
                                    {{ $vendor->vendorProfile->profession ?? '—' }}
                                </td>

                                <td>
                                    @if ($vendor->status === 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($vendor->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($vendor->status === 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    {{-- @elseif($vendor->status === 'suspended')
                                        <span class="badge bg-secondary">Suspended</span> --}}
                                    @endif
                                </td>

                                <td>
                                    {{ $vendor->created_at->format('d M Y') }}
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('admin.vendors.show', $vendor->id) }}"
                                        class="btn btn-sm btn-primary me-1">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if ($vendor->status === 'pending')
                                        <!-- APPROVE -->
                                        <form action="{{ route('admin.vendors.approve', $vendor->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success"
                                                onclick="return confirm('Approve this vendor?')">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>

                                        <!-- REJECT -->
                                        <form action="{{ route('admin.vendors.reject', $vendor->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Reject this vendor?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @elseif($vendor->status === 'active')
                                        <!-- SUSPEND -->
                                        {{-- <form action="{{ route('admin.vendors.suspend', $vendor->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-warning"
                                                onclick="return confirm('Suspend this vendor?')">
                                                <i class="fas fa-pause"></i>
                                            </button>
                                        </form>
                                    @elseif($vendor->status === 'suspended') --}}
                                        <!-- ACTIVATE -->
                                        <form action="{{ route('admin.vendors.activate', $vendor->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success"
                                                onclick="return confirm('Activate this vendor?')">
                                                <i class="fas fa-play"></i>
                                            </button>
                                        </form>
                                    @endif

                                </td>


                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No vendors found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Approve Confirmation Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Approve Vendor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="approveMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="approveForm" method="POST" action="">
                        @csrf
                        <button type="submit" class="btn btn-success">Approve Vendor</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Vendor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="rejectForm" method="POST" action="">
                    @csrf
                    <div class="modal-body">
                        <p id="rejectMessage"></p>
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">Reason for Rejection:</label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4"
                                placeholder="Provide reason for rejection (will be sent to vendor via email)" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject Vendor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Suspend Modal -->
    <div class="modal fade" id="suspendModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Suspend Vendor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="suspendMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="suspendForm" method="POST" action="">
                        @csrf
                        <button type="submit" class="btn btn-warning">Suspend Vendor</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
  <script src="https://cdn.datatables.net/2.3.6/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
        // Approve Vendor
        document.querySelectorAll('.approve-btn').forEach(button => {
            button.addEventListener('click', function() {
                const vendorId = this.dataset.vendorId;
                const vendorName = this.dataset.vendorName;

                const modal = new bootstrap.Modal(document.getElementById('approveModal'));
                document.getElementById('approveMessage').textContent =
                    `Are you sure you want to approve "${vendorName}"? This will send an approval email to the vendor.`;
                document.getElementById('approveForm').action = `/admin/vendors/${vendorId}/approve`;

                modal.show();
            });
        });

        // Reject Vendor
        document.querySelectorAll('.reject-btn').forEach(button => {
            button.addEventListener('click', function() {
                const vendorId = this.dataset.vendorId;
                const vendorName = this.dataset.vendorName;

                const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
                document.getElementById('rejectMessage').textContent =
                    `Reject vendor "${vendorName}"?`;
                document.getElementById('rejectForm').action = `/admin/vendors/${vendorId}/reject`;
                document.getElementById('rejection_reason').value = '';

                modal.show();
            });
        });

        // Suspend Vendor
        document.querySelectorAll('.suspend-btn').forEach(button => {
            button.addEventListener('click', function() {
                const vendorId = this.dataset.vendorId;
                const vendorName = this.dataset.vendorName;

                const modal = new bootstrap.Modal(document.getElementById('suspendModal'));
                document.getElementById('suspendMessage').textContent =
                    `Are you sure you want to suspend "${vendorName}"? The vendor will not be able to login.`;
                document.getElementById('suspendForm').action = `/admin/vendors/${vendorId}/suspend`;

                modal.show();
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#vendorsTable').DataTable({
                columnDefs: [
                    { targets: 6, orderable: false },
                ],
            });
        });
    </script>
@endpush
