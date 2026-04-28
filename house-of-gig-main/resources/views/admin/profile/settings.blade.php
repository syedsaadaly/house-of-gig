@extends('admin.layouts.app')

@section('content')
@include('admin.layouts.partials.topbar')

<div class="row">
    <div class="col-md-12">

        <div class="card shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">
                        <i class="fas fa-user-cog me-2"></i>
                        Profile Settings
                    </h5>
                    <small class="text-muted">
                        Manage your account email & password
                    </small>
                </div>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.settings.update') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $admin->email) }}"
                                   placeholder="Enter email address">

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">
                                New Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Enter new password">

                            <small class="text-muted">
                                Leave empty if you don’t want to change password
                            </small>

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">
                                Confirm Password
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Re-enter new password">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i>
                            Update Profile
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>
@endsection
