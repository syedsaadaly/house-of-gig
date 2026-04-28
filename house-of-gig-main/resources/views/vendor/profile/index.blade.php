@extends('vendor.layouts.app')

@section('content')
    @include('vendor.layouts.partials.topbar')

    <div class="content">

        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <div class="row flex-between-center">
                    <div class="col-md">
                        <h5 class="mb-0">My Profile</h5>
                        <small class="text-muted">View your business profile details</small>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('vendor.profile.edit') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <div class="d-flex gap-4 align-items-center flex-wrap">

                    <div>
                        <img
                            src="{{ $profile && $profile->getFirstMediaUrl('profile_image')
                                ? $profile->getFirstMediaUrl('profile_image')
                                : asset('front/images/profile1.png') }}"
                            class="rounded"
                            style="width:150px;height:150px;object-fit:cover;">
                    </div>

                    <div class="flex-grow-1">

                        <h4 class="mb-1">{{ auth()->user()->name }}</h4>

                        <p class="text-muted mb-2">
                            {{ $profile->tagline ?? 'No tagline added yet.' }}
                        </p>

                        <div class="mb-2">
                            <span class="badge bg-primary">
                                {{ $profile->profession ?? 'No profession set' }}
                            </span>
                        </div>

                        <ul class="list-unstyled mb-0">
                            <li class="mb-1">
                                <i class="fas fa-map-marker-alt me-1 text-muted"></i>
                                {{ $profile->location ?? 'Location not added' }}
                            </li>
                            <li>
                                <i class="fas fa-phone me-1 text-muted"></i>
                                {{ $profile->phone ?? 'Phone not added' }}
                            </li>
                        </ul>

                    </div>
                </div>

            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <h5 class="mb-2">About {{ auth()->user()->name }}</h5>

                <p class="mb-3">
                    {{ $profile->about ?? 'No about information added yet.' }}
                </p>

                <h6 class="mb-0">
                    Experience:
                    <span class="fw-normal text-muted">
                        {{ $profile->experience ?? 'Not specified' }}
                    </span>
                </h6>

            </div>
        </div>

    </div>
@endsection
