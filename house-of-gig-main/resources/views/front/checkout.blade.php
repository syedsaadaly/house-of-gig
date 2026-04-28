@extends('front.include.app')

@section('content')
<div class="container py-5">
    <h2 class="text-center mb-4 text-white">Checkout Package</h2>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow">
{{--                <h4>{{ $package->name }}</h4>--}}
{{--                <p>Price: ${{ $package->price }}</p>--}}

{{--                @if (!empty($package->details))--}}
{{--                    <ul>--}}
{{--                        @foreach ($package->details as $detail)--}}
{{--                            <li class="fal fa-check"> {{ $detail ?? '-' }}</li>--}}
{{--                            <br>--}}
{{--                        @endforeach--}}
{{--                    </ul>--}}
{{--                @endif--}}

                @if (Auth::check())
                    <form action="{{ route('checkout.payment', $pricing->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="themeBtn w-100">
                            Continue to Payment
                        </button>
                    </form>
                @else
                    <form action="{{ route('checkout.payment', $pricing->id) }}" method="POST">
                        @csrf

                        <div class="summary-box mb-4">
                            <h5>Selected Plan: {{ $pricing->name }}</h5>
                            <p class="text-dark">Total: ${{ $pricing->price }} / {{ $pricing->interval }}</p>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label text-dark">Full Name *</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label text-dark">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label text-dark">Phone Number *</label>
                            <input type="tel" class="form-control" name="phone" required>
                        </div>

                        <button type="submit" class="themeBtn w-100">
                            Continue to Payment
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
