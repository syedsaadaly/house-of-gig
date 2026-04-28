@extends('front.include.app')
@section('content')

    <div class="innerBan">
        <img src="{{ $pageData['Banner How It Works']['Image'] ?? asset('front/images/innerbnr1.png') }}" class="w-100"
            alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>{{ $pageData['Banner How It Works']['Heading'] ?? 'How It Works' }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

            <section class="how-it-section">
                <div class="container">

                    <h2 class="mainHead">
                        {!! $pageData['Solutions For Your Party Planning Needs']['Heading'] ?? '' !!}
                    </h2>
                    @if (isset($pageData['Solutions For Your Party Planning Needs - Data']['_items']))
                        @foreach ($pageData['Solutions For Your Party Planning Needs - Data']['_items'] as $index => $vendorCat)
                            @php
                                $reverseClass = $index % 2 === 1 ? 'flex-row-reverse' : '';
                            @endphp

                            <div class="row align-items-center {{ $reverseClass }} mb-5">

                                <div class="col-md-6">
                                    <figure>
                                        <img src="{{ $vendorCat['Image'] ?? asset('front/images/default-category.png') }}"
                                            class="img-fluid " alt="{{ $vendorCat['Heading'] ?? 'Category Image' }}">
                                    </figure>
                                </div>

                                <div class="col-md-6">
                                    <div class="how-wrap {{ $reverseClass ? 'howrap2' : '' }}">
                                        <h3>{{ $vendorCat['Heading'] ?? '' }}</h3>
                                        <p>{!! $vendorCat['Paragraph'] ?? '' !!}</p>
                                        <a href="{{ route('front.category.services', ['id' => 0]) }}"
                                            class="themeBtn">
                                            {{ $vendorCat['Button'] ?? '' }}
                                        </a>
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    @else
                        <p class="text-center text-muted">No categories available.</p>
                    @endif
                </div>
            </section>

        </div>
    </section>

    @include('front.event-form')

@endsection
