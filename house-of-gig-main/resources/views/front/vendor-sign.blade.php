@extends('front.include.app')

@section('content')

<style>
    .loginform .form-control, 
    .loginform .form-control:focus, 
    .loginform .form-control:not(:focus) {
        color: #ffffff !important; 
        background-color: #1a1a1a !important; 
        border: 1px solid #444 !important;
    }

    .loginform input:-webkit-autofill,
    .loginform input:-webkit-autofill:hover, 
    .loginform input:-webkit-autofill:focus,
    .loginform textarea:-webkit-autofill,
    .loginform textarea:-webkit-autofill:hover,
    .loginform textarea:-webkit-autofill:focus {
        -webkit-text-fill-color: #ffffff !important; 
        -webkit-box-shadow: 0 0 0px 1000px #1a1a1a inset !important; 
        transition: background-color 5000s ease-in-out 0s;
    }

   
    .loginform textarea.form-control {
        color: #ffffff !important;
    }
</style>
    <div class="innerBan">
        <img src="{{ asset('front/images/innerbnr1.png') }}" class="w-100" alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>Vendor Sign Up</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="contact-inner vendor-contact">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="toplogin">
                        <h3 class="mainHead">Become a Vendor</h3>
                        <p>Create your vendor profile and start offering services on House of Gigs.</p>
                    </div>
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('vendor.register') }}" method="POST" enctype="multipart/form-data"
                        class="contactform loginform">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="John Doe"
                                        required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Business Name</label>
                                    <input type="text" name="profession" class="form-control"
                                        placeholder="Your Business Name" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" name="email" class="form-control" placeholder="demo@gmail.com"
                                        required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="text" name="phone" class="form-control"
                                        placeholder="+ 1 (333) 000-0000">
                                </div>
                            </div>

                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label>Category Selection</label>
                                    <select name="category" class="form-control" required>
                                        <option>Select a category</option>
                                        <option>Category 1</option>
                                        <option>Category 2</option>
                                        <option>Category 3</option>
                                    </select>
                                </div>
                            </div> --}}

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>City / Location</label>
                                    <select name="location" class="form-control" required>
                                        <option value="">Select a location</option>
                                        @foreach($locations as $location)
                                            <option value="{{ $location->city }}, {{ $location->state }}, {{ $location->country }}">
                                                {{ $location->city }}, {{ $location->state }}, {{ $location->country }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>About Your Business (Bio)</label>
                                    <textarea name="about" class="form-control" placeholder="Tell clients about your business..." required></textarea>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Upload Profile Photo</label>
                                    <input type="file" name="photo" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Portfolio Upload (Optional)</label>
                                    <input type="file" name="portfolio" class="form-control file-option">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control"
                                        placeholder="Create a strong password" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="form-control"
                                        placeholder="Re-enter your password" required>
                                </div>
                            </div>


                            <div class="col-md-12">
                                <button class="themeBtn">Register as Vendor</button>
                            </div>

                            <div class="col-md-12">
                                <div class="note-box">
                                    <p><span>Note:</span> Your profile will be reviewed before approval.</p>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <p>Already have an account?<a href="{{ route('vendor.login') }}">Log In</a></p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
