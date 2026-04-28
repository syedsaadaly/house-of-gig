@extends('front.include.app')
@section('content')

<style>
    .fas{
        color: #c20000 !important;
    }
</style>
     <div class="innerBan">
        <img src="{{ $pageData['Banner - Pricing']['Image'] ?? asset('front/images/innerbnr1.png') }}" class="w-100"
            alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12 text-center">
                        <h2>{{ $pageData['Banner - Pricing']['Heading'] ?? 'Pricing' }}</h1>
                        <p>Choose your membership plan and unlock exclusive benefits</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="membership-sec py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-6">
                    <div class="card border-0 shadow-lg overflow-hidden">
                        <div class="card-header banner-style text-white py-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h2 class="h3 mb-1">{{ $membership->name }}</h2>
                                    {{-- <p class="mb-0 opacity-75">{{ $membership->description }}</p> --}}
                                </div>
                                <div class="badge bg-white text-danger px-3 py-2 rounded-pill fs-5">
                                    {{ $membership->interval_count > 1 ? 'Popular' : 'Basic' }}
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="pricing-section bg-light p-4 text-center border-bottom">
                                <div class="display-4 fw-bold text-dark mb-1">
                                    ${{ number_format($membership->price,2) }}
                                </div>
                                <div class="text-muted mb-4">
                                    @if($membership->interval_count > 1)
                                        per {{ $membership->interval_count }} {{ Str::plural($membership->interval) }}
                                    @else
                                        per {{ $membership->interval }}
                                    @endif
                                </div>

                                @if(isset($membership->features) && count($membership->features))
                                <div class="text-start mb-4">
                                    <h5 class="mb-3">Plan includes:</h5>
                                    <ul class="list-unstyled">
                                        @foreach($membership->features as $feature)
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            {{ $feature }}
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
                            </div>

                            <div class="p-4">
                                <h4 class="mb-4">Complete Your Subscription</h4>

                                <form action="{{ route('front.addUserDetails') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="membership_id" value="{{ $membership->id }}">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Full Name</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light">
                                                    <i class="fas fa-user text-primary"></i>
                                                </span>
                                                <input type="text" name="name"
                                                       class="form-control border-start-0"
                                                       value="{{ auth()->user()->name ?? '' }}"
                                                       placeholder="Enter your full name"
                                                       required>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="form-label fw-semibold">Email Address</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light">
                                                    <i class="fas fa-envelope text-primary"></i>
                                                </span>
                                                <input type="email" name="email"
                                                       class="form-control border-start-0"
                                                       value="{{ auth()->user()->email ?? '' }}"
                                                       placeholder="your@email.com"
                                                       required>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="custom-btn-style">Submit</button>

                                </form>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </section>
@endsection
