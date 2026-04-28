@extends('vendor.layouts.app')
@section('content')
    @include('vendor.layouts.partials.topbar')

    <style>
        #servicesTable_wrapper {
    margin: 20px 0;  /* Add spacing around the table */
}

#servicesTable {
    font-size: 0.9rem; /* Adjust the font size if necessary */
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    border-radius: 5px;
    padding: 5px 10px;
}

.dataTables_length select {
    border-radius: 5px;
}

.dataTables_filter input {
    border-radius: 5px;
}

    </style>
    <div class="card mb-3 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Manage Services</h5>
                <small class="text-muted">Add, edit or delete your services.</small>
            </div>
            <a href="{{ route('vendor.services.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add New Service
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-2">
            <table class="table table-hover mb-0" id="servicesTable">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Details</th>
                        <th>Logo</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $service->name }}</td>
                            <td>{{ $service->description }}</td>
                            <td>
                                @if (!empty($service->details))
                                    <ul class="mb-0">
                                        @foreach ($service->details as $detail)
                                            <li>{{ $detail }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">No details</span>
                                @endif
                            </td>
                            <td>
                                @if ($service->hasMedia('logo'))
                                    <img src="{{ $service->getFirstMediaUrl('logo') }}" width="50" height="50"
                                        class="rounded">
                                @else
                                    <span class="text-muted">No Logo</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <a href="{{ route('vendor.services.edit', $service) }}" class="btn btn-warning btn-sm me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('vendor.services.destroy', $service) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this service?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">No services added yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('custom-script')
<script src="https://cdn.datatables.net/2.3.6/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.3.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#servicesTable').DataTable({
                pageLength: 10, 
                searching: true, 
                responsive: true,
                columnDefs: [
                    { targets: 4, orderable: false },
                ],
                language: {
                    search: "Search:"
                }
            });
        });
    </script>
@endpush
