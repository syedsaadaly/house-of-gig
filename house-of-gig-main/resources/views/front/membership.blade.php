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
               @foreach($memberships as $pricing)
                   <div class="col-lg-4 col-md-6 mb-4">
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
                                       <p>{!! $pricing->description ?? ''!!}</p>
                                   </article>
                               </div>

                               <a href="{{ route('front.subscription', $pricing->id) }}" class="themeBtn">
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
