@extends('front.include.app')
@section('content')
    <script src="https://js.stripe.com/v3/"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4 shadow border-0">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">Complete Your Subscription</h3>
                        <p class="text-muted">{{ $pricing->name }} - ${{ $pricing->price }} / {{ $pricing->interval }}</p>
                    </div>

                    <form id="payment-form">
                        <div class="mb-3">
                            <label class="form-label text-dark">Credit or Debit Card</label>
                            <div id="card-element" class="form-control p-3">
                            </div>
                        </div>

                        <button id="submit" class="themeBtn w-100 py-3 mt-2">
                            Start 30-Day Free Trial
                        </button>

                        <div id="payment-message" class="mt-3 text-center text-danger" style="display:none;"></div>

                        <div id="loading" class="mt-3 text-center" style="display:none;">
                            <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                            <span class="ms-2">Setting up your subscription...</span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        // 1. Define variables at the top so they are available to all functions
        const pricingId = "{{ $pricing->id ?? '' }}";
        const submitButton = document.getElementById('submit'); // Fixes "submitButton is not defined"
        const loadingDiv = document.getElementById('loading');   // Fixes "loadingDiv is not defined"

        console.log("Page loaded with Pricing ID:", pricingId);

        const stripeKey = "{{ config('services.stripe.key') }}";
        const stripe = Stripe(stripeKey);
        const elements = stripe.elements();

        // ... card creation and mount code ...
        const card = elements.create('card', { hidePostalCode: true });
        card.mount('#card-element');

        // Form Submission
        document.getElementById('payment-form').addEventListener('submit', async (event) => {
            event.preventDefault();

            submitButton.disabled = true;
            loadingDiv.style.display = 'block';

            const {token, error} = await stripe.createToken(card);

            if (error) {
                loadingDiv.style.display = 'none';
                submitButton.disabled = false;
                alert(error.message);
            } else {
                stripeTokenHandler(token);
            }
        });

        async function stripeTokenHandler(token) {
            try {
                const response = await fetch("{{ route('checkout.pay') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        stripeToken: token.id,
                        pricing_id: pricingId // Use the constant defined at the top
                    })
                });

                const data = await response.json();

                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    alert("Error: " + data.message);
                    submitButton.disabled = false;
                    loadingDiv.style.display = 'none';
                }
            } catch (e) {
                console.error("Fetch error:", e);
                submitButton.disabled = false;
                loadingDiv.style.display = 'none';
            }
        }
    </script>
@endpush
