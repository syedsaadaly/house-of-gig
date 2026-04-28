@extends('admin.layouts.app')

@section('content')
@include('admin.layouts.partials.topbar')

<div class="card shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">All Events</h5>
            <span class="text-muted small">
                Total: {{ $events->count() }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle" id="eventsTable">
                <thead class="bg-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Organizer</th>
                        <th width="140" class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $event->event_name }}</strong><br>
                                <small class="text-muted">
                                    <i class="fas fa-ticket-alt me-1"></i>
                                    {{ $event->ticket_info ?? 'No ticket info' }}
                                </small>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                            </td>

                            <td>
                                {{ $event->location }}
                            </td>

                            <td>
                                <strong>{{ $event->organizer_name }}</strong><br>
                                <small class="text-muted">{{ $event->organizer_email }}</small>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.events.show', $event->id) }}"
                                   class="btn btn-sm btn-primary me-1"
                                   title="View Event">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <form action="{{ route('admin.events.delete', $event->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger"
                                            title="Delete Event"
                                            onclick="return confirm('Delete this event?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No events found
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

@if($events->count() > 0)
<script>
    $(document).ready(function () {
        $('#eventsTable').DataTable({
            ordering: true,
            pageLength: 10
        });
    });
</script>
@endif
@endpush

