@extends('front.include.app')
@section('content')

    <div class="innerBan">
        <img src="{{ $pageData['Banner - Pricing']['Image'] ?? asset('front/images/innerbnr1.png') }}" class="w-100"
            alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>{{ $pageData['Banner - Pricing']['Heading'] ?? 'Pricing' }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="membership-sec">
        <div class="container">
            <div class="inner-content">
                <h2 class="mainHead">{{ $pageData['Membership Plans']['Heading'] ?? 'Membership Plans' }}</h2>
            </div>
           <div class="row">
               @foreach($package->pricings as $pricing)
                   <div class="col-md-4">
                       <div class="bg_box">
                           <div class="rounded-box">
                               <h6>{{ $pricing->name }}</h6>
                           </div>
                           <div class="content">
                               <div class="pricing">
                                   <h2>${{ number_format($pricing->price, 2) }}</h2>
                                   <small>
                                       @if($pricing->interval_count > 1)
                                           per {{ $pricing->interval_count }} {{ Str::plural($pricing->interval) }}
                                       @else
                                           per {{ $pricing->interval }}
                                       @endif
                                   </small>

                                   <article>
                                       @if($package->details)
                                           @foreach($package->details as $detail)
                                               <p>{{ $detail }}</p>
                                           @endforeach
                                       @endif

                                       @if($pricing->interval_count == 6)
                                           <p><strong>Save big with our 6-month plan!</strong></p>
                                       @endif

                                       <p>Try all features free for 30 days!</p>
                                   </article>
                               </div>

                               <a href="{{ route('checkout.index', $pricing->id) }}" class="themeBtn">
                                   Sign Up & Subscribe
                               </a>
                           </div>
                       </div>
                   </div>
               @endforeach
           </div>
        </div>
    </section>


@endsection
