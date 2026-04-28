@extends('front.include.app')
@section('content')

    <div class="innerBan">
        <img src="{{ $pageData['Banner - Contact']['Image'] ?? asset('front/images/innerbnr1.png') }}" class="w-100"
            alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>{{ $pageData['Banner - Contact']['Heading'] ?? 'Contact' }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="contact-inner">
        <div class="container">
            <div class="inner-content">
                <h2 class="mainHead">{{ $pageData['GET IN TOUCH']['Main Heading'] ?? 'GET IN TOUCH' }}</h2>
            </div>
            <div class="row justify-content-between">
                <div class="col-md-5">
                    <div class="contact-innertext">
                        <h2>{{ $pageData['GET IN TOUCH']['Main Heading'] ?? 'GET IN TOUCH' }}</h2>

                        <p>{!! $pageData['GET IN TOUCH']['Paragraph'] ??
                            'House of Gigs is a marketplace that connects users in United States with trusted party planning professionals, offering services from catering to entertainment for seamless event experiences.' !!}</p>

                        <h2>{{ $pageData['GET IN TOUCH']['Heading 1'] ?? 'Contact Info' }}</h2>
                        <h3>{{ $pageData['GET IN TOUCH']['Heading 2'] ?? 'United States, Georgia' }}</h3>

                        <a href="mailto:{{ $pageData['GET IN TOUCH']['Email'] ?? 'HouseOfGigs24@Gmail.com' }}">
                            {{ $pageData['GET IN TOUCH']['Email'] ?? 'HouseOfGigs24@Gmail.com' }}
                        </a>

                        <ul class="innericon">
                            @if (!empty($pageData['GET IN TOUCH']['Facebook Link']))
                                <li>
                                    <a href="{{ $pageData['GET IN TOUCH']['Facebook Link'] }}">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                            @endif

                            @if (!empty($pageData['GET IN TOUCH']['Instagram Link']))
                                <li>
                                    <a href="{{ $pageData['GET IN TOUCH']['Instagram Link'] }}">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                </li>
                            @endif
                        </ul>

                    </div>

                    {{-- <div class="contact-innertext">
                        <p>{!!  $pageData ['GET IN TOUCH'] ['Paragraph'] ?? 'House of Gigs is a marketplace that connects users in United States with trusted party planning professionals, offering services from catering to entertainment for seamless event experiences.' !!}</p>
                        <h2>{{ $pageData ['GET IN TOUCH'] ['Heading 1'] ?? 'contact info'}}</h2>
                        <h3>{{ $pageData ['GET IN TOUCH'] ['Heading 2'] ?? 'United States, Georgia'}}</h3>
                        <a href="">{{ $pageData ['GET IN TOUCH'] ['Email'] ?? 'HouseOfGigs24@Gmail.com'}}</a>
                        <ul class="innericon">
                            <li><a href="{{ $pageData ['GET IN TOUCH'] ['Facebook Link'] ?? ''}}"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="{{ $pageData ['GET IN TOUCH'] ['Instagram Link'] ?? ''}}"><i class="fab fa-instagram"></i></a></li>
                        </ul>
                    </div> --}}
                </div>
                <div class="col-md-6">
                    <form class="contactform"
                        action="{{ route('front.pages.sections.items.store', [$page->id, $section->id]) }}" method="POST">
                        <h4>Send MESSAGE</h4>
                        @csrf
                        <div class="row">
                            @foreach ($section->fields as $field)
                                @php
                                    $label = $field->field_name;
                                @endphp
                                <div class="col-md-12">
                                    <div class="form-group">
                                        @if ($field->field_type === 'textarea')
                                            <textarea class="form-control" name="fields[{{ $field->id }}]" placeholder="{{ $label }}" required></textarea>
                                        @else
                                            <input type="text" class="form-control" name="fields[{{ $field->id }}]"
                                                placeholder="{{ $label }}" required>
                                        @endif

                                    </div>
                                </div>
                            @endforeach

                            <div class="col-md-12">
                                <div class="form-group">
                                    <button class="themeBtn">Send Message <i class="far fa-angle-right"></i></button>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="meet-sec">
        <div class="container">
            <h2 class="mainHead text-center" data-aos="fade-up" data-duration="3000">
                {{ $homePage['Meet Our Awesome']['Heading'] ?? 'Meet Our Awesome Team' }}
            </h2>

            <div class="row justify-content-center" data-aos="fade-up" data-duration="3000">

                @if (isset($homePage['Meet Our Awesome Team']['_items']))
                    @foreach ($homePage['Meet Our Awesome Team']['_items'] as $member)
                        <div class="col-md-4">
                            <div class="meet-wrapp text-center">
                                <figure class="meet-img">
                                    <img src="{{ $member['Image'] ?? '' }}" class="img-fluid"
                                        alt="{{ $member['Name'] ?? 'Team Member' }}">
                                </figure>

                                <div class="meet-content">
                                    <h4>{{ $member['Name'] ?? '' }}</h4>
                                    <ul class="meet-social d-flex justify-content-center">
                                        <li><a href="{{ $member['Facebook Link'] ?? '#' }}"><i
                                                    class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="{{ $member['Instagram Link'] ?? '#' }}"><i
                                                    class="fab fa-instagram"></i></a></li>
                                        <li><a href="{{ $member['Twitter Link'] ?? '#' }}"><i
                                                    class="fab fa-twitter"></i></a></li>
                                        <li><a href="{{ $member['Linkedin Link'] ?? '#' }}"><i
                                                    class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    @include('front.event-form')
@endsection
