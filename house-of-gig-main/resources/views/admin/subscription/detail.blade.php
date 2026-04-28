@extends('admin.layouts.app')
@section('content')
@include('admin.layouts.partials.topbar')
<style>
    .modal-dialog{
        margin-top: 160px;
    }
    .user-avatar {
        width: 60px;
        height: 60px;
        font-size: 24px;
        background: linear-gradient(105deg, #ea005c 0%, #000000 100%);
    }
    .info-label {
        color: #6c757d;
        font-weight: 500;
        min-width: 120px;
    }
    .info-value {
        color: #495057;
    }
    .swal2-actions{
        gap: 30px;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Subscription Details</h5>
                    <div>
                        <span class="badge {{ $subscription->isActive() ? 'bg-success' : 'bg-danger' }}">
                            {{ strtoupper($subscription->status) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Subscription Information</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="140">Subscription ID:</th>
                                    <td>{{ $subscription->id }}</td>
                                </tr>
                                <tr>
                                    <th>Stripe ID:</th>
                                    <td>
                                        @if($subscription->stripe_subscription_id)
                                            <code class="small">{{ $subscription->stripe_subscription_id }}</code>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Membership Plan:</th>
                                    <td>
                                        <strong>{{ $subscription->membership->name ?? 'N/A' }}</strong>
                                        @if($subscription->membership && $subscription->membership->is_featured)
                                            <span class="badge bg-warning text-dark ms-1">Featured</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Amount:</th>
                                    <td>
                                        <strong>{{ strtoupper($subscription->currency) }} {{ number_format($subscription->amount, 2) }}</strong>
                                        @if($subscription->membership)
                                            <small class="text-muted d-block">
                                                {{ $subscription->membership->interval_count }}
                                                {{ $subscription->membership->interval }}(s)
                                            </small>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Start Date:</th>
                                    <td>
                                        {{ $subscription->start_at ? $subscription->start_at->format('d M Y, h:i A') : 'Not set' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>End Date:</th>
                                    <td>
                                        @if($subscription->end_at)
                                            {{ $subscription->end_at->format('d M Y, h:i A') }}
                                            @if($subscription->end_at->isPast())
                                                <span class="badge bg-danger ms-2">Expired</span>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Remaining:</th>
                                    <td>
                                        @if($subscription->end_at && $subscription->start_at && !$subscription->end_at->isPast())
                                            @php
                                                $remainingDays = now()->diffInDays($subscription->end_at);
                                                $remainingMonths = floor($remainingDays / 30);
                                                $remainingDays = $remainingDays % 30;
                                            @endphp
                                            @if($remainingMonths > 0)
                                                <span class="text-success fw-bold">{{ $remainingMonths }} month{{ $remainingMonths > 1 ? 's' : '' }}</span>
                                            @endif
                                            @if($remainingDays > 0)
                                                <span class="text-success">{{ $remainingDays }} day{{ $remainingDays > 1 ? 's' : '' }}</span>
                                            @endif
                                            @if($remainingMonths == 0 && $remainingDays == 0)
                                                <span class="text-warning">Expires today</span>
                                            @endif
                                        @elseif($subscription->end_at && $subscription->end_at->isPast())
                                            <span class="text-danger">Expired</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">User Information</h6>
                            <div class="d-flex align-items-center mb-3">
                                @if($subscription->user->name)
                                    <div class="rounded-circle user-avatar text-white d-flex align-items-center justify-content-center me-3">
                                        {{ substr($subscription->user->name, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <h6 class="mb-0">{{ $subscription->user->name }}</h6>
                                    <p class="text-muted mb-0">{{ $subscription->user->email }}</p>
                                    <p class="small mb-0">
                                        <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="modal" data-bs-target="#userModal">
                                            View Full Details <i class="fas fa-chevron-right ms-1"></i>
                                        </button>
                                    </p>
                                </div>
                            </div>

                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="120">User ID:</th>
                                    <td>{{ $subscription->user->id }}</td>
                                </tr>
                                <tr>
                                    <th>Phone:</th>
                                    <td>{{ $subscription->user->phone ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>User Type:</th>
                                    <td>
                                        <span class="badge bg-info">
                                            {{ ucfirst($subscription->user->user_type ?? 'user') }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <span class="badge {{ $subscription->user->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $subscription->user->status === 'active' ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($subscription->stripe_price_id)
                        <div class="mt-4 pt-3 border-top">
                            <h6 class="text-muted mb-3">Stripe Details</h6>
                            <div class="row">
                                <!-- Left Side: Basic Details -->
                                <div class="col-md-6 border-end">
                                    <div class="row">
                                        <div class="col-12 mb-2">
                                            <small class="text-muted d-block">Price ID:</small>
                                            <code class="small">{{ $subscription->stripe_price_id }}</code>
                                        </div>
                                        <div class="col-12 mb-2">
                                            <small class="text-muted d-block">Customer ID:</small>
                                            <code class="small text-primary">{{ $subscription->stripe_customer_id }}</code>
                                        </div>
                                        @if($subscription->stripe_payment_intent)
                                            <div class="col-12 mb-2">
                                                <small class="text-muted d-block">Payment Intent:</small>
                                                <code class="small">{{ $subscription->stripe_payment_intent }}</code>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Right Side: Card Details -->
                                <div class="col-md-6 ps-md-4">
                                    <small class="text-muted d-block mb-2">Payment Method Details:</small>
                                    @if($paymentMethod)
                                        <div class="p-3 border rounded bg-light">
                                            <!-- Cardholder Name -->
                                            <div class="mb-2">
                                                <small class="text-muted small uppercase">Cardholder Name:</small>
                                                <div class="fw-bold text-lg-right">{{ $paymentMethod->billing_details->name ?? 'N/A' }}</div>
                                            </div>

                                            <!-- Card Info -->
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-secondary text-uppercase">
                                                    {{ $paymentMethod->card->brand }}
                                                </span>&nbsp;
                                                <span class="text-monospace">**** {{ $paymentMethod->card->last4 }}</span>
                                            </div>

                                            <div class="small text-muted mt-2">
                                                Expires: {{ sprintf('%02d', $paymentMethod->card->exp_month) }}/{{ $paymentMethod->card->exp_year }}
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-warning py-2 small">
                                            No payment method found for this customer.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to List
                        </a>
                        <div>
                            @if($subscription->status === 'active')
                                <button type="button" class="btn btn-danger" id="cancelSubscriptionBtn">
                                    <i class="fas fa-times me-1"></i> Cancel Subscription
                                </button>

                                <form method="POST"
                                      action="{{ route('admin.subscriptions.cancel', $subscription->id) }}"
                                      id="cancelSubscriptionForm" style="display: none;">
                                    @csrf
                                    @method('POST')
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0">Subscription Status</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        @if($subscription->isActive())
                            <div class="text-success mb-2">
                                <i class="fas fa-check-circle fa-3x"></i>
                            </div>
                            <h5 class="text-success">Active</h5>
                        @elseif($subscription->status === 'canceled')
                            <div class="text-danger mb-2">
                                <i class="fas fa-times-circle fa-3x"></i>
                            </div>
                            <h5 class="text-danger">Canceled</h5>
                        @elseif($subscription->status === 'past_due')
                            <div class="text-warning mb-2">
                                <i class="fas fa-exclamation-circle fa-3x"></i>
                            </div>
                            <h5 class="text-warning">Past Due</h5>
                        @endif
                    </div>

                    <div class="progress mb-3" style="height: 8px;">
                        @php
                            $progress = 0;
                            if($subscription->end_at && $subscription->start_at) {
                                $total = $subscription->end_at->diffInDays($subscription->start_at);
                                $elapsed = now()->diffInDays($subscription->start_at);
                                $progress = $total > 0 ? min(100, ($elapsed / $total) * 100) : 0;
                            }
                        @endphp
                        <div class="progress-bar bg-success"
                             role="progressbar"
                             style="width: {{ $progress }}%"
                             aria-valuenow="{{ $progress }}"
                             aria-valuemin="0"
                             aria-valuemax="100"></div>
                    </div>

                    <div class="text-center small text-muted mb-3">
                        @if($subscription->end_at)
                            @if($subscription->end_at->isPast())
                                Expired {{ $subscription->end_at->diffForHumans() }}
                            @else
                                @php
                                    $remainingDays = now()->diffInDays($subscription->end_at);
                                    $remainingMonths = floor($remainingDays / 30);
                                    $remainingDays = $remainingDays % 30;
                                @endphp
                                @if($remainingMonths > 0)
                                    <div class="fw-bold text-success">{{ $remainingMonths }} month{{ $remainingMonths > 1 ? 's' : '' }}</div>
                                @endif
                                @if($remainingDays > 0)
                                    <div>{{ $remainingDays }} day{{ $remainingDays > 1 ? 's' : '' }} remaining</div>
                                @endif
                            @endif
                        @else
                            No end date set
                        @endif
                    </div>

                    <div class="text-center">
                        <small class="text-muted">
                            @if($subscription->start_at)
                                Started: {{ $subscription->start_at->format('d M Y') }}
                            @endif
                        </small>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#userModal">
                            <i class="fas fa-user me-2"></i> View User Profile
                        </button>
                        @if($subscription->membership)
                            <a href="{{ route('admin.memberships.edit', $subscription->membership_id) }}"
                               class="btn btn-outline-info">
                                <i class="fas fa-cog me-2"></i> Edit Membership Plan
                            </a>
                        @endif
                        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#logsModal">
                            <i class="fas fa-history me-2"></i> View Activity Logs
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">User Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="user-avatar mx-auto mb-3 d-flex align-items-center justify-content-center">
                            {{ substr($subscription->user->name, 0, 1) }}
                        </div>
                        <h5>{{ $subscription->user->name }}</h5>
                        <p class="text-muted">{{ $subscription->user->email }}</p>

                        <div class="mt-3">
                            <span class="badge {{ $subscription->user->status === 'active' ? 'bg-success' : 'bg-secondary' }} fs-6">
                                {{ $subscription->user->status === 'active' ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <h6 class="mb-3">Profile Information</h6>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <div class="info-label">User ID</div>
                                <div class="info-value">{{ $subscription->user->id }}</div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="info-label">Phone</div>
                                <div class="info-value">{{ $subscription->user->phone ?? 'Not provided' }}</div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="info-label">User Type</div>
                                <div class="info-value">
                                    <span class="badge bg-info">{{ ucfirst($subscription->user->user_type ?? 'user') }}</span>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="info-label">Member Since</div>
                                <div class="info-value">{{ $subscription->user->created_at->format('d M Y') }}</div>
                            </div>
                        </div>

                        @if($subscription->user->address || $subscription->user->city || $subscription->user->country)
                        <h6 class="mt-4 mb-3">Address Information</h6>
                        <div class="row">
                            @if($subscription->user->address)
                            <div class="col-12 mb-2">
                                <div class="info-label">Address</div>
                                <div class="info-value">{{ $subscription->user->address }}</div>
                            </div>
                            @endif
                            @if($subscription->user->city || $subscription->user->country)
                            <div class="col-6 mb-3">
                                <div class="info-label">City</div>
                                <div class="info-value">{{ $subscription->user->city ?? '-' }}</div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="info-label">Country</div>
                                <div class="info-value">{{ $subscription->user->country ?? '-' }}</div>
                            </div>
                            @endif
                        </div>
                        @endif

                        <h6 class="mt-4 mb-3">Subscription Information</h6>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <div class="info-label">Current Plan</div>
                                <div class="info-value">{{ $subscription->membership->name ?? 'N/A' }}</div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="info-label">Subscription Status</div>
                                <div class="info-value">
                                    <span class="badge {{ $subscription->isActive() ? 'bg-success' : 'bg-danger' }}">
                                        {{ strtoupper($subscription->status) }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="info-label">Start Date</div>
                                <div class="info-value">{{ $subscription->start_at ? $subscription->start_at->format('d M Y') : 'Not set' }}</div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="info-label">End Date</div>
                                <div class="info-value">{{ $subscription->end_at ? $subscription->end_at->format('d M Y') : 'Not set' }}</div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="info-label">Remaining Time</div>
                                <div class="info-value">
                                    @if($subscription->end_at && $subscription->start_at && !$subscription->end_at->isPast())
                                        @php
                                            $remainingDays = now()->diffInDays($subscription->end_at);
                                            $remainingMonths = floor($remainingDays / 30);
                                            $remainingDays = $remainingDays % 30;
                                        @endphp
                                        @if($remainingMonths > 0)
                                            <span class="text-success fw-bold">{{ $remainingMonths }} month{{ $remainingMonths > 1 ? 's' : '' }}</span>
                                        @endif
                                        @if($remainingDays > 0)
                                            <span class="text-success">{{ $remainingDays }} day{{ $remainingDays > 1 ? 's' : '' }}</span>
                                        @endif
                                        @if($remainingMonths == 0 && $remainingDays == 0)
                                            <span class="text-warning">Expires today</span>
                                        @endif
                                    @elseif($subscription->end_at && $subscription->end_at->isPast())
                                        <span class="text-danger">Expired</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="logsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Subscription Activity Logs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Subscription Created</span>
                        <small class="text-muted">{{ $subscription->created_at->format('d M Y, h:i A') }}</small>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Last Updated</span>
                        <small class="text-muted">{{ $subscription->updated_at->format('d M Y, h:i A') }}</small>
                    </li>
                    @if($subscription->start_at)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Subscription Started</span>
                            <small class="text-muted">{{ $subscription->start_at->format('d M Y, h:i A') }}</small>
                        </li>
                    @endif
                    @if($subscription->end_at)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Subscription Ends</span>
                            <small class="text-muted">{{ $subscription->end_at->format('d M Y, h:i A') }}</small>
                        </li>
                    @endif
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection
@push('custom-script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cancelBtn = document.getElementById('cancelSubscriptionBtn');
        const cancelForm = document.getElementById('cancelSubscriptionForm');

        if (cancelBtn) {
            cancelBtn.addEventListener('click', function(e) {
                e.preventDefault();

                const subscriptionId = {{ $subscription->id }};
                const userName = "{{ $subscription->user->name }}";
                const planName = "{{ $subscription->membership->name ?? 'N/A' }}";
                const amount = "{{ strtoupper($subscription->currency) }} {{ number_format($subscription->amount, 2) }}";
                const remainingTime = document.querySelector('td span.text-success')?.textContent || 'N/A';

                Swal.fire({
                    title: 'Cancel Subscription?',
                    html: `
                        <div class="text-start">
                            <p>Are you sure you want to cancel this subscription?</p>
                            <div class="alert alert-warning">
                                <strong>Subscription Details:</strong><br>
                                • User: <strong>${userName}</strong><br>
                                • Plan: <strong>${planName}</strong><br>
                                • Amount: <strong>${amount}</strong><br>
                                • Remaining: <strong>${remainingTime}</strong>
                            </div>
                            <p class="text-danger mt-2"><strong>Warning:</strong> This action cannot be undone!</p>
                        </div>
                    `,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Cancel',
                    cancelButtonText: 'No, Keep Active',
                    customClass: {
                        confirmButton: 'btn btn-danger',
                        cancelButton: 'btn btn-secondary'
                    },
                    buttonsStyling: false,
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        return new Promise((resolve) => {
                            cancelForm.submit();
                            resolve();
                        });
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Cancelling...',
                            text: 'Please wait while we cancel the subscription',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    }
                });
            });
        }

        @if(session('success'))
            Swal.fire({
                title: 'Success!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                title: 'Error!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        @endif
    });
</script>
@endpush
