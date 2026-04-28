@extends('vendor.layouts.app')
@section('content')
@include('vendor.layouts.partials.topbar')

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="mb-3">Service Reviews</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="reviewsTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Service</th>
                        <th>User</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Date</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviews as $review)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $review->service->name }}</td>
                            <td>{{ $review->user->name }}</td>
                            <td>
                                ⭐ {{ $review->rating }}/5 <br>
                                P: {{ $review->personel }},
                                A: {{ $review->atmosphere }},
                                $: {{ $review->price }}
                            </td>
                            <td>{{ Str::limit($review->comment, 50) }}</td>
                            <td>{{ $review->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                <form method="POST"
                                    action="{{ route('vendor.reviews.destroy', $review->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this review?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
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
            $('#reviewsTable').DataTable({
                columnDefs: [
                    { targets: 6, orderable: false }, // Disable sorting on the 'Action' column (6th column)
                ],
            });
        });
    </script>
@endpush
