@extends('front.include.app')
@section('content')
<div class="innerBan">
        <img src="{{ asset('front/images/innerbnr1.png') }}" class="w-100"
            alt="">
        <div class="overlay">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <h2>{{ 'Privacy Policy' }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
<div class="container text-white">

    <h2 class="text-light pt-5 pb-5">Privacy Policy for House of Gigs - Vendors</h2>
    <p class="mb-2"><strong>Last Updated:</strong> 22 January 2026</p>

    <p>
        House of Gigs (“we,” “our,” or “us”) provides an online marketplace where customers can discover,
        communicate with, and book independent vendors. This Privacy Policy explains how we collect, use,
        and protect information from users and vendors who use our website and services.
    </p>

    <h4>Information We Collect</h4>
    <ul>
        <li>Account information such as name, email address, phone number, and profile details.</li>
        <li>Vendor information including service descriptions, photos, pricing, and availability.</li>
        <li>Booking information including dates, messages, and transaction details.</li>
        <li>Technical information such as IP address, browser type, device information, and usage data.</li>
    </ul>

    <h4>Payment Information</h4>
    <p>
        House of Gigs does not store or process credit card information. All payments are handled securely
        through Stripe. Stripe’s privacy practices apply to all payment transactions.
    </p>

    <h4>How We Use Information</h4>
    <ul>
        <li>To create and manage user and vendor accounts.</li>
        <li>To process bookings and facilitate communication between customers and vendors.</li>
        <li>To improve website performance, security, and user experience.</li>
        <li>To send notifications, updates, and service-related messages.</li>
        <li>To enforce our Terms of Service and maintain platform integrity.</li>
    </ul>

    <h4>Sharing of Information</h4>
    <p>We do not sell personal information. We may share information with:</p>
    <ul>
        <li>Vendors you book or communicate with.</li>
        <li>Service providers who support our platform (hosting, analytics, payment processing).</li>
        <li>Law enforcement or regulatory authorities if required by law.</li>
    </ul>

    <h4>Data Security</h4>
    <p>
        We use reasonable administrative, technical, and physical safeguards to protect your information.
        However, no online service is completely secure, and we cannot guarantee absolute protection.
    </p>

    <h4>Your Choices</h4>
    <p>
        You may update or delete your account information at any time by contacting us.
        You may also request access to the personal information we hold about you.
    </p>

    <h4>Children’s Privacy</h4>
    <p>House of Gigs is not intended for individuals under the age of 18.</p>

    <h4>Changes to This Policy</h4>
    <p>
        We may update this Privacy Policy from time to time.
        Continued use of the site means you accept the updated policy.
    </p>

    <h4>Contact Us</h4>
    <p>
        If you have questions about this Privacy Policy, please contact us at:
        <a href="#">houseofgig.com</a>
    </p>

</div>

@endsection
