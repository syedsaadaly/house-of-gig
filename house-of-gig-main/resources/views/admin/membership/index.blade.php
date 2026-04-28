@extends('admin.layouts.app')
@section('content')
@include('admin.layouts.partials.topbar')

<div class="card shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between mb-3">
            <h5>Membership Plans</h5>
            <a href="{{ route('admin.memberships.create') }}" class="btn btn-primary btn-sm">
                + Add Membership
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle" id="membershipsTable">
                <thead class="bg-light">
                    <tr>
                        <th width="60">#</th>
                        <th>Name</th>
                        <th width="120">For</th>
                        <th width="120">Duration</th>
                        <th width="120">Price</th>
                        <th width="120">Status</th>
                        <th width="160" class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($memberships as $membership)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $membership->name }}</strong>
                                @if($membership->is_featured)
                                    <span class="badge bg-warning text-dark ms-1">
                                        Featured
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ ucfirst($membership->user_type) }}
                                </span>
                            </td>

                            <td>
                                {{ ucfirst($membership->interval_count) }}
                                {{ $membership->interval == 'month' ? 'Month(s)' : 'Year' }}
                            </td>

                            <td>
                                {{ strtoupper($membership->currency) }}
                                {{ number_format($membership->price, 2) }}
                            </td>

                            <td>
                                <span class="badge {{ $membership->status ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $membership->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.memberships.edit', $membership->id) }}"
                                   class="btn btn-sm btn-primary me-1">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.memberships.destroy', $membership->id) }}"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete membership?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                No memberships found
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
$(document).ready(function () {
    if (
        $('#membershipsTable tbody tr').length > 1 ||
        (
            $('#membershipsTable tbody tr').length === 1 &&
            $('#membershipsTable tbody tr td').length > 1
        )
    ) {
        $('#membershipsTable').DataTable({
            columnDefs: [
                { targets: 6, orderable: false },
            ],
            language: {
                emptyTable: "No memberships found"
            }
        });
    }
});
</script>
@endpush
