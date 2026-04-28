@extends('vendor.layouts.app')

@section('content')
    @include('vendor.layouts.partials.topbar')

    <div class="content">

        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <div class="row flex-between-center">
                    <div class="col-md">
                        <h5 class="mb-0">Edit Profile</h5>
                        <small class="text-muted">Update your profile details below.</small>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('vendor.profile.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('vendor.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ $profile->user->name }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Business Name</label>
                            <input type="text" name="profession" class="form-control"
                                value="{{ $profile->profession }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ $profile->user->email }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control"
                                value="{{ $profile->phone }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">City / Location</label>
{{--                            <input type="text" name="location" class="form-control"--}}
{{--                                value="{{ $profile->location }}" required>--}}
                            <select name="location" class="form-control" required>

                                @foreach($locations as $location)
                                    @php
                                        $fullLocation = $location->city . ', ' . $location->state . ', ' . $location->country;
                                    @endphp
                                    <option value="{{ $fullLocation }}"
                                        {{ $profile->location == $fullLocation ? 'selected' : '' }}>
                                        {{ $fullLocation }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">About Your Business</label>
                            <textarea name="about" class="form-control" rows="3">{{ $profile->about }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Profile Image</label>
                            <input type="file" name="profile_image" class="form-control">
                            @if ($profile->getFirstMediaUrl('profile_image'))
                                <img src="{{ $profile->getFirstMediaUrl('profile_image') }}"
                                    class="img-fluid mt-2 rounded" style="max-width:120px;">
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Portfolio Image</label>
                            <input type="file" name="portfolio_image" class="form-control">
                            @if ($profile->getFirstMediaUrl('portfolio_image'))
                                <img src="{{ $profile->getFirstMediaUrl('portfolio_image') }}"
                                    class="img-fluid mt-2 rounded" style="max-width:120px;">
                            @endif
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


                        <div class="col-12">
                            <button type="submit" class="btn btn-success w-100 py-2">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </div>

                    </div>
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
