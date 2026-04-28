@extends('user.layouts.app')

@section('content')
@include('user.layouts.partials.topbar')

<div class="container-fluid">

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h3 class="mb-1">Your Profile</h3>
            <small class="text-muted">View and manage your profile details below.</small>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <p>{{ $user->name }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <p>{{ $user->email }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone Number</label>
                    <p>{{ $user->phone ?? 'Not provided' }}</p>
                </div>

            </div>

            <a href="{{ route('user.profile.edit') }}" class="btn btn-primary mt-4">
                <i class="fas fa-edit"></i> Edit Profile
            </a>

        </div>
    </div>

</div>
@endsection
