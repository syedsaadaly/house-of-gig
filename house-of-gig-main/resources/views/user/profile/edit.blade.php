@extends('user.layouts.app')

@section('content')
@include('user.layouts.partials.topbar')

<div class="container-fluid">

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h3 class="mb-1">Edit Profile</h3>
            <small class="text-muted">Update your profile details below.</small>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('user.profile.update') }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="{{ old('phone', $user->phone) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Password</label>

                        <div class="input-group">
                            <input type="password" name="password"
                                   class="form-control password">

                            <span class="input-group-text" style="cursor:pointer"
                                  onclick="togglePassword(this)">
            <i class="bi bi-eye"></i>
        </span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Confirm Password</label>

                        <div class="input-group">
                            <input type="password" name="password_confirmation"
                                   class="form-control password">

                            <span class="input-group-text" style="cursor:pointer"
                                  onclick="togglePassword(this)">
            <i class="bi bi-eye"></i>
        </span>
                        </div>
                    </div>

                </div>

                <button class="btn btn-success w-100 mt-4">
                    <i class="fas fa-save"></i> Update Profile
                </button>

            </form>

        </div>
    </div>

</div>
@endsection
@push('custom-script')
    <script>
        function togglePassword(element) {
            const input = element.previousElementSibling;
            const icon = element.querySelector("i");

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            }
        }
    </script>
@endpush
