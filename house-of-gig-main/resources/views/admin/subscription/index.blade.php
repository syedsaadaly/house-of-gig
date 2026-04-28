@extends('admin.layouts.app')
@section('content')
@include('admin.layouts.partials.topbar')

<div class="card shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between mb-3">
            <h5>Subscriptions</h5>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle" id="subscriptionsTable">
                <thead class="bg-light">
                    <tr>
                        <th width="60">#</th>
                        <th>User</th>
                        <th>Membership Plan</th>
                        <th width="120">Amount</th>
                        <th width="120">Status</th>
                        <th width="150">Start Date</th>
                        <th width="150">End Date</th>
                        <th width="120" class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($subscriptions as $subscription)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="d-flex align-items-center">
                                    @if($subscription->user->avatar)
                                        <img src="{{ asset($subscription->user->avatar) }}"
                                             alt="{{ $subscription->user->name }}"
                                             class="rounded-circle me-2"
                                             width="30" height="30">
                                    @else
                                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2"
                                             style="width: 30px; height: 30px;">
                                            {{ substr($subscription->user->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $subscription->user->name }}</strong>
                                        <div class="text-muted small">{{ $subscription->user->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <strong>{{ $subscription->membership->name ?? 'N/A' }}</strong>
                                @if($subscription->membership && $subscription->membership->is_featured)
                                    <span class="badge bg-warning text-dark ms-1">Featured</span>
                                @endif
                            </td>

                            <td>
                                <strong>{{ strtoupper($subscription->currency) }} {{ number_format($subscription->amount, 2) }}</strong>
                            </td>

                            <td>
                                @php
                                    $statusColors = [
                                        'active' => 'bg-success',
                                        'canceled' => 'bg-danger',
                                        'past_due' => 'bg-warning text-dark',
                                        'trialing' => 'bg-info',
                                        'incomplete' => 'bg-secondary'
                                    ];
                                    $color = $statusColors[$subscription->status] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $color }}">
                                    {{ ucfirst($subscription->status) }}
                                </span>
                            </td>

                            <td>
                                {{ optional($subscription->start_at)->format('d M Y') ?? 'N/A' }}
                            </td>

                            <td>
                                @if($subscription->end_at)
                                    @if($subscription->end_at->isPast())
                                        <span class="text-danger">{{ $subscription->end_at->format('d M Y') }}</span>
                                    @else
                                        {{ $subscription->end_at->format('d M Y') }}
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.subscriptions.show', $subscription->id) }}"
                                   class="btn btn-sm btn-info me-1" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if($subscription->status === 'active')
                                    <form method="POST"
                                          action="{{ route('admin.subscriptions.cancel', $subscription->id) }}"
                                          class="d-inline">
                                        @csrf
                                        @method('POST')
                                        <button class="btn btn-sm btn-warning"
                                                onclick="return confirm('Cancel this subscription?')"
                                                title="Cancel Subscription">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                No subscriptions found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('custom-script')
<script src="https://cdn.datatables.net/2.3.6/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.3.6/js/dataTables.bootstrap4.min.js"></script>

<script>
    $(document).ready(function() {
        if ($('#subscriptionsTable tbody tr').length > 1 ||
            ($('#subscriptionsTable tbody tr').length === 1 && $('#subscriptionsTable tbody tr td').length > 1)) {

            $('#subscriptionsTable').DataTable({
                order: [[5, 'desc']],
                columnDefs: [
                    { targets: 7, orderable: false },
                ],
                language: {
                    emptyTable: "No subscriptions found"
                }
            });
        }
    });
</script>
@endpush
