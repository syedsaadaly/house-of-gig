@extends('admin.layouts.app')
@section('content')
@include('admin.layouts.partials.topbar')

<div class="card shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between mb-3">
            <h5>Vendor Categories</h5>
            <a href="{{ route('admin.vendorcategories.create') }}" class="btn btn-primary btn-sm">
                + Add Category
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered align-middle" id="categoriesTable">
                <thead class="bg-light">
                    <tr>
                        <th width="60">#</th>
                        <th width="100">Image</th>
                        <th>Name</th>
                        <th width="120">Status</th>
                        <th width="140" class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($category->getFirstMediaUrl('category_image'))
                                    <img src="{{ $category->getFirstMediaUrl('category_image') }}"
                                         width="50" class="rounded">
                                @else
                                    —
                                @endif
                            </td>

                            <td>{{ $category->name }}</td>

                            <td>
                                <span class="badge {{ $category->status ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $category->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.vendorcategories.edit',$category->id) }}"
                                   class="btn btn-sm btn-primary me-1">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.vendorcategories.destroy',$category->id) }}"
                                      class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete category?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="text-center text-muted">
                                No categories found
                            </td>
                            <td></td>
                            <td></td>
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
            $('#categoriesTable').DataTable({
                columnDefs: [
                    { targets: 4, orderable: false }, 
                ],
            });
        });
    </script>
@endpush
