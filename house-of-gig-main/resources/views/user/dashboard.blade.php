@extends('user.layouts.app')

@section('content')
    @include('user.layouts.partials.topbar')

    <div class="container-fluid mt-4">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center">
                        <h5 class="mb-2">{{ Auth::user()->name }}</h5>
                        <p class="text-muted">{{ Auth::user()->email }}</p>
                        <a href="{{ route('user.profile.edit') }}" class="btn btn-primary btn-sm">Edit Profile</a>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="row">

                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-body text-center">
                                <h4 class="mb-2">{{ $totalOrders }}</h4>
                                <p class="text-muted">Total Orders</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-body text-center">
                                <h4 class="mb-2">${{ number_format($totalSpending, 2) }}</h4>
                                <p class="text-muted">Total Spending</p>
                            </div>
                        </div>
                    </div>

                </div>

        </div>
    </div>
@endsection
