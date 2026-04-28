@extends('admin.layouts.app')

@section('content')
@include('admin.layouts.partials.topbar')

<div class="row">
    <div class="col-md-12">

        <div class="card shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">
                        <i class="fas fa-envelope-open-text me-2"></i>
                        Newsletter Subscribers
                    </h5>
                    <small class="text-muted">
                        Manage all newsletter email subscriptions
                    </small>
                </div>
            </div>

            <div class="card-body">

                @if($newsletters->count())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Subscribed On</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($newsletters as $newsletter)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td class="fw-semibold">
                                            {{ $newsletter->email }}
                                        </td>

                                        <td>
                                            <span class="badge rounded-pill
                                                {{ $newsletter->status === 'subscribed'
                                                    ? 'bg-success'
                                                    : 'bg-secondary' }}">
                                                {{ ucfirst($newsletter->status) }}
                                            </span>
                                        </td>

                                        <td class="text-muted">
                                            {{ $newsletter->created_at->format('d M Y') }}
                                        </td>

                                        <td class="text-end">
                                            <div class="btn-group btn-group-sm">
                                                <form action="{{ route('admin.newsletters.destroy', $newsletter) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this subscriber?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button class="btn btn-outline-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $newsletters->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-envelope-open fa-3x text-muted mb-3"></i>
                        <p class="mb-0 text-muted">
                            No newsletter subscribers found.
                        </p>
                    </div>
                @endif

            </div>
        </div>

    </div>
</div>
@endsection
