@extends('vendor.layouts.app')

@section('content')
    @include('vendor.layouts.partials.topbar')

    <div class="content">
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <div class="row flex-between-center">
                    <div class="col-md">
                        <h5 class="mb-0">Manage Packages</h5>
                        <small class="text-muted">Add, edit, or delete your listed packages.</small>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('vendor.packages.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add New Package
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-2">
                <table class="table table-hover mb-0" id="packagesTable">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 22%">Name</th>
                            <th style="width: 12%">Price</th>
                            <th>Description</th>
                            <th style="width: 15%" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($packages as $package)
                            <tr>
                                <td class="fw-bold">{{ $package->name }}</td>
                                <td>
                                    <span class="badge bg-success px-3 py-2">
                                        ${{ $package->price }}
                                    </span>
                                </td>
                                <td>{{ Str::limit($package->description, 50) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('vendor.packages.edit', $package->id) }}" 
                                       class="btn btn-warning btn-sm me-1">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('vendor.packages.destroy', $package->id) }}" method="POST" 
                                          style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this package? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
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

        @if($packages->isEmpty())
            <div class="card shadow-sm mt-4">
                <div class="card-body text-center">
                    <p class="text-muted">You have no packages yet. Please add a new package.</p>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('custom-script')
<script src="https://cdn.datatables.net/2.3.6/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.3.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#packagesTable').DataTable({
                columnDefs: [
                    { targets: 3, orderable: false },
                ],
            });
        });
    </script>
@endpush
