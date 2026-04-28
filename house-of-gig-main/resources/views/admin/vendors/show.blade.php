@extends('admin.layouts.app')
@section('content')

@include('admin.layouts.partials.topbar')

<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Vendor Details</h5>
            
            <div>
                <!-- Status Badge -->
                @if($vendor->status === 'pending')
                    <span class="badge bg-warning">Pending Approval</span>
                @elseif($vendor->status === 'active')
                    <span class="badge bg-success">Active</span>
                @elseif($vendor->status === 'rejected')
                    <span class="badge bg-danger">Rejected</span>
                @elseif($vendor->status === 'suspended')
                    <span class="badge bg-secondary">Suspended</span>
                @endif
            </div>
        </div>

        <!-- Approval Actions for Pending Vendors -->
        @if($vendor->status === 'pending')
        <div class="alert alert-warning mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    This vendor is pending approval. Please review and take action.
                </div>
                <div>
                    <button class="btn btn-sm btn-success me-2" 
                            onclick="approveVendor({{ $vendor->id }}, '{{ $vendor->name }}')">
                        <i class="fas fa-check me-1"></i> Approve
                    </button>
                    <button class="btn btn-sm btn-danger" 
                            data-bs-toggle="modal" 
                            data-bs-target="#rejectModal"
                            data-vendor-id="{{ $vendor->id }}"
                            data-vendor-name="{{ $vendor->name }}">
                        <i class="fas fa-times me-1"></i> Reject
                    </button>
                </div>
            </div>
        </div>
        @endif

        <!-- Status Actions for Active/Suspended Vendors -->
        @if($vendor->status === 'active')
        <div class="alert alert-success mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-check-circle me-2"></i>
                    This vendor is active and can login to their dashboard.
                </div>
                <div>
                    <button class="btn btn-sm btn-warning" 
                            onclick="suspendVendor({{ $vendor->id }}, '{{ $vendor->name }}')">
                        <i class="fas fa-pause me-1"></i> Suspend
                    </button>
                </div>
            </div>
        </div>
        @endif

        @if($vendor->status === 'suspended')
        <div class="alert alert-danger mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-ban me-2"></i>
                    This vendor is suspended and cannot login.
                </div>
                <div>
                    <button class="btn btn-sm btn-success" 
                            onclick="activateVendor({{ $vendor->id }}, '{{ $vendor->name }}')">
                        <i class="fas fa-play me-1"></i> Activate
                    </button>
                </div>
            </div>
        </div>
        @endif

        <!-- Basic Information Table -->
        <table class="table table-bordered mb-4">
            <tr>
                <th width="200">Status</th>
                <td>
                    @if($vendor->status === 'pending')
                        <span class="badge bg-warning">Pending Approval</span>
                        <small class="text-muted ms-2">Awaiting admin approval</small>
                    @elseif($vendor->status === 'active')
                        <span class="badge bg-success">Active</span>
                        <small class="text-muted ms-2">Approved and active</small>
                    @elseif($vendor->status === 'rejected')
                        <span class="badge bg-danger">Rejected</span>
                        @if($vendor->rejection_reason)
                            <div class="mt-2">
                                <strong>Reason:</strong> {{ $vendor->rejection_reason }}
                            </div>
                        @endif
                    @elseif($vendor->status === 'suspended')
                        <span class="badge bg-secondary">Suspended</span>
                        <small class="text-muted ms-2">Account temporarily disabled</small>
                    @endif
                </td>
            </tr>
            
            <tr>
                <th>Name</th>
                <td>{{ $vendor->name }}</td>
            </tr>

            <tr>
                <th>Email</th>
                <td>{{ $vendor->email }}</td>
            </tr>

            <tr>
                <th>Phone</th>
                <td>{{ $vendor->phone }}</td>
            </tr>

            <tr>
                <th>Profession/Business</th>
                <td>{{ $vendor->vendorProfile->profession ?? '-' }}</td>
            </tr>

            <tr>
                <th>Location</th>
                <td>{{ $vendor->vendorProfile->location ?? '-' }}</td>
            </tr>

            <tr>
                <th>Experience</th>
                <td>{{ $vendor->vendorProfile->experience ?? '-' }}</td>
            </tr>

            <tr>
                <th>About</th>
                <td>{{ $vendor->vendorProfile->about ?? '-' }}</td>
            </tr>

            <tr>
                <th>Profile Photo</th>
                <td>
                    @if($vendor->vendorProfile && $vendor->vendorProfile->photo)
                        <img src="{{ asset('storage/' . $vendor->vendorProfile->photo) }}" 
                             alt="Profile Photo" 
                             class="img-thumbnail" 
                             style="max-width: 150px;">
                    @else
                        <span class="text-muted">No photo</span>
                    @endif
                </td>
            </tr>

            <tr>
                <th>Registered On</th>
                <td>{{ $vendor->created_at->format('M d, Y h:i A') }}</td>
            </tr>

            <tr>
                <th>Last Updated</th>
                <td>{{ $vendor->updated_at->format('M d, Y h:i A') }}</td>
            </tr>
        </table>

        <!-- Services Section -->
        <h5 class="mb-3 mt-5">Services Offered</h5>

        @if($vendor->vendorProfile && $vendor->vendorProfile->services->count() > 0)
            <table class="table table-bordered mb-4">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Service Name</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vendor->vendorProfile->services as $service)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $service->name }}</td>
                            <td>{{ Str::limit($service->description, 100) ?? '-' }}</td>
                            <td>
                                @if($service->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $service->created_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-info">
                No services added by this vendor yet.
            </div>
        @endif

        <!-- Packages Section -->
        <h5 class="mb-3 mt-5">Packages</h5>

        @if($vendor->vendorProfile && $vendor->vendorProfile->packages->count() > 0)
            <table class="table table-bordered mb-4">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Package Name</th>
                        <th>Details</th>
                        <th width="120">Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vendor->vendorProfile->packages as $package)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $package->name }}</td>
                            <td>
                                @if ($package->details && count($package->details) > 0)
                                    <ul class="mb-0 ps-3">
                                        @foreach ($package->details as $detail)
                                            <li>{{ $detail }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    -
                                @endif
                            </td>
                            <td>${{ number_format($package->price, 2) }}</td>
                            <td>
                                @if($package->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-info">
                No packages added by this vendor yet.
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="mt-4">
            <a href="{{ route('admin.vendors.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Vendors
            </a>
            
            @if($vendor->status === 'pending')
                <button class="btn btn-success ms-2" 
                        onclick="approveVendor({{ $vendor->id }}, '{{ $vendor->name }}')">
                    <i class="fas fa-check me-1"></i> Approve Vendor
                </button>
                
                <button class="btn btn-danger ms-2" 
                        data-bs-toggle="modal" 
                        data-bs-target="#rejectModal"
                        data-vendor-id="{{ $vendor->id }}"
                        data-vendor-name="{{ $vendor->name }}">
                    <i class="fas fa-times me-1"></i> Reject Vendor
                </button>
            @endif
            
            @if($vendor->status === 'active')
                <button class="btn btn-warning ms-2" 
                        onclick="suspendVendor({{ $vendor->id }}, '{{ $vendor->name }}')">
                    <i class="fas fa-pause me-1"></i> Suspend Vendor
                </button>
            @endif
            
            @if($vendor->status === 'suspended')
                <button class="btn btn-success ms-2" 
                        onclick="activateVendor({{ $vendor->id }}, '{{ $vendor->name }}')">
                    <i class="fas fa-play me-1"></i> Activate Vendor
                </button>
            @endif
            
            <form action="{{ route('admin.vendors.destroy', $vendor->id) }}" 
                  method="POST" 
                  class="d-inline ms-2">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" 
                        onclick="return confirm('Are you sure you want to permanently delete this vendor? This action cannot be undone.')">
                    <i class="fas fa-trash me-1"></i> Delete Vendor
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Vendor Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p id="rejectMessage"></p>
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Reason for Rejection:</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" 
                                  rows="4" placeholder="Provide reason for rejection (will be sent to vendor via email)" 
                                  required></textarea>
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

@endsection

@push('scripts')
<script>
// Approve Vendor
function approveVendor(vendorId, vendorName) {
    if (confirm(`Are you sure you want to approve "${vendorName}"? This will send an approval email to the vendor.`)) {
        window.location.href = `/admin/vendors/${vendorId}/approve`;
    }
}

// Activate/Suspend Vendor
// function activateVendor(vendorId, vendorName) {
//     if (confirm(`Activate "${vendorName}"? This will allow the vendor to login again.`)) {
//         window.location.href = `/admin/vendors/${vendorId}/activate`;
//     }
// }

function suspendVendor(vendorId, vendorName) {
    if (confirm(`Suspend "${vendorName}"? This will prevent the vendor from logging in.`)) {
        window.location.href = `/admin/vendors/${vendorId}/suspend`;
    }
}

// Reject Modal
document.getElementById('rejectModal').addEventListener('show.bs.modal', function(event) {
    const button = event.relatedTarget;
    const vendorId = button.getAttribute('data-vendor-id');
    const vendorName = button.getAttribute('data-vendor-name');
    
    const modal = this;
    modal.querySelector('#rejectMessage').textContent = `Reject vendor "${vendorName}"?`;
    modal.querySelector('#rejectForm').action = `/admin/vendors/${vendorId}/reject`;
});
</script>
@endpush