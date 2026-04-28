@extends('front.include.app')
@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-lg text-center p-5">
                <div class="success-icon mb-4">
                    <div class="rounded-circle bg-success d-inline-flex align-items-center justify-content-center"
                         style="width: 100px; height: 100px;">
                        <i class="fas fa-check fa-3x text-white"></i>
                    </div>
                </div>

                <h2 class="text-success mb-3">Payment Successful!</h2>
                <p class="lead mb-4 " style="color: black">
                    Thank you for subscribing to our service. Your membership is now active.
                </p>


                <div class="d-grid gap-2">
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-home me-2"></i>
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
