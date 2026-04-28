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

        <h2 class="text-light pt-5 pb-5">Terms of Service for House of Gigs - Customers</h2>
        <p class="mb-2"><strong>Last Updated:</strong> 22 January 2026</p>

        <p>
            Welcome to House of Gigs. These Terms of Service (“Terms”) govern your use of our website
            and marketplace platform.
        </p>

        <h4>Role of House of Gigs</h4>
        <p>
            House of Gigs provides an online marketplace where customers can discover, communicate with,
            and book independent vendors. We do not provide the services listed on the platform.
            All services are performed by independent vendors who are solely responsible for their work,
            actions, and compliance with applicable laws.
        </p>

        <h4>Accounts</h4>
        <p>
            Users must provide accurate information when creating an account.
            You are responsible for maintaining the confidentiality of your login information
            and for all activity under your account.
        </p>

        <h4>Bookings and Payments</h4>
        <p>
            All payments are processed securely through Stripe. By booking a vendor, you agree
            to the vendor’s pricing, policies, and availability. House of Gigs is not responsible
            for cancellations, delays, or disputes between customers and vendors.
        </p>

        <h4>Vendor Responsibility</h4>
        <p>
            Vendors are independent contractors. House of Gigs does not guarantee the quality,
            safety, legality, or performance of vendor services. Any issues must be resolved
            directly between the customer and the vendor.
        </p>

        <h4>Refunds</h4>
        <p>
            Refunds, if applicable, are determined by the vendor’s policies.
            House of Gigs may assist in communication but is not responsible for issuing refunds.
        </p>

        <h4>User Conduct</h4>
        <p>Users may not:</p>
        <ul>
            <li>Misuse the platform or interfere with its operation.</li>
            <li>Harass vendors or other users.</li>
            <li>Upload harmful, illegal, or infringing content.</li>
            <li>Attempt to bypass or manipulate the payment system.</li>
        </ul>

        <h4>Content Ownership</h4>
        <p>
            Users and vendors retain ownership of the content they upload.
            By posting content, you grant House of Gigs a non-exclusive license
            to display and use that content for platform operation and promotion.
        </p>

        <h4>Limitation of Liability</h4>
        <p>House of Gigs is not liable for:</p>
        <ul>
            <li>Vendor actions or omissions.</li>
            <li>Booking errors, cancellations, or disputes.</li>
            <li>Website downtime, bugs, or technical issues.</li>
            <li>Losses resulting from user-generated content.</li>
        </ul>

        <h4>Indemnification</h4>
        <p>
            You agree to indemnify and hold House of Gigs harmless from claims arising out of
            your use of the platform or your violation of these Terms.
        </p>

        <h4>Changes to Terms</h4>
        <p>
            We may update these Terms at any time.
            Continued use of the platform means you accept the updated Terms.
        </p>

        <h4>Contact Us</h4>
        <p>
            For questions about these Terms, contact us at:
            <a href="#">houseofgig.com</a>
    </p>

</div>


@endsection
