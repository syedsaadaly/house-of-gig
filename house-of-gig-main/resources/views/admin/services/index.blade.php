@extends('admin.layouts.app')

@section('content')
    @include('admin.layouts.partials.topbar')

    <div class="card shadow-sm">
        <div class="card-body">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">All Services</h5>

                <div>
                    <span class="text-muted me-3">
                        Total Services: <strong>{{ $totalServices }}</strong>
                    </span>

                    <a href="{{ route('admin.services.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Add Service
                    </a>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="servicesTable">
                    <thead class="bg-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Service</th>
                            <th>Category</th>
                            <th>Vendor</th>
                            <th>Location</th>
                            <th width="150" class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($services as $service)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $service->name }}</strong><br>
                                    <small class="text-muted">
                                        {{ Str::limit(strip_tags($service->description), 60) }}
                                    </small>
                                </td>

                                <td>{{ $service->category->name ?? '—' }}</td>

                                <td>
                                    {{ $service->vendor->user->name ?? 'Admin' }}
                                </td>

                                <td>{{ $service->location ?? '—' }}</td>

                                <td class="text-center">
                                    <a href="{{ route('admin.services.show', $service->id) }}"
                                        class="btn btn-sm btn-info me-1" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.services.edit', $service->id) }}"
                                        class="btn btn-sm btn-warning me-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Delete this service?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No services found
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

    <script>
        $(document).ready(function() {
            @if ($services->count() > 0)
                $('#servicesTable').DataTable({
                    pageLength: 10,
                    order: [
                        [0, 'desc']
                    ]
                });
            @endif
        });
    </script>
@endpush
