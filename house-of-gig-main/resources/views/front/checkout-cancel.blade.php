@extends('front.include.app')
@section('content')

<div class="container py-5">
    <div class="text-center">
        <h2>Payment Cancelled</h2>
        <p>Your payment was not completed.</p>
        <a href="{{ url()->previous() }}" class="themeBtn mt-3">Go Back</a>
    </div>
</div>

@endsection
