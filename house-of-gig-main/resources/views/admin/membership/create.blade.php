@extends('admin.layouts.app')
@section('content')
@include('admin.layouts.partials.topbar')

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="mb-4">Add Membership</h5>

        <form method="POST"
              action="{{ route('admin.memberships.store') }}"
              enctype="multipart/form-data">
            @csrf

            @include('admin.membership.form', ['membership' => null])

            <button class="btn btn-primary">Save</button>
            <a href="{{ route('admin.memberships.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
