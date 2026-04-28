@extends('admin.layouts.app')
@section('content')
@include('admin.layouts.partials.topbar')

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="mb-4">Edit Membership</h5>

        <form method="POST"
              action="{{ route('admin.memberships.update', $membership->id) }}"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.membership.form', ['membership' => $membership])

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('admin.memberships.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
