@extends('front.include.app')
@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg">
                <div class="card-header banner-style text-white py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-credit-card me-2"></i>
                        Complete Your Payment
                    </h4>
                </div>

                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="card-title text-dark">Order Summary</h5>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Membership Plan:</span>
                                        <strong>{{ $membership->name }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Billing Cycle:</span>
                                        <span>
                                            @if($membership->interval_count > 1)
                                                Every {{ $membership->interval_count }} {{ Str::plural($membership->interval) }}
                                            @else
                                                Monthly
                                            @endif
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Amount:</span>
                                        <strong>${{ number_format($subscription->amount, 2) }}</strong>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="h5">Total:</span>
                                        <span class="h4 text-dark">${{ number_format($subscription->amount, 2) }}</span>
                                    </div>
                                </div>
                            </div>

                            @if(isset($membership->features) && count($membership->features))
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title text-dark">Plan Includes:</h5>
                                    <ul class="list-unstyled">
                                        @foreach($membership->features as $feature)
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            {{ $feature }}
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title text-dark mb-4">Payment Details</h5>

                                    <form id="payment-form" data-secret="{{ $clientSecret }}">
                                        @csrf
                                        <input type="hidden" name="setup_intent_id" id="setup_intent_id" value="{{ $setupIntentId }}">

                                        <div class="mb-4">
                                            <label class="form-label fw-semibold text-dark">Card Information</label>
                                            <div id="card-element" class="form-control p-3"></div>
                                            <div id="card-errors" class="text-danger mt-2" role="alert"></div>
                                        </div>

                                        <div class="d-grid">
                                            <button id="submit-button" class="custom-btn-style btn-lg">
                                                <span id="button-text">
                                                    <i class="fas fa-lock me-2"></i>
                                                    Pay ${{ number_format($subscription->amount, 2) }}
                                                </span>
                                                <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                                            </button>
                                        </div>

                                        <div class="text-center mt-3">
                                            <small class="text-muted">
                                                <i class="fas fa-shield-alt me-1"></i>
                                                Your payment is secure and encrypted
                                            </small>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
    const stripe = Stripe("{{ $stripeKey }}");
    const elements = stripe.elements();

    const style = {
        base: {
            color: '#32325d',
            fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
            fontSmoothing: 'antialiased',
            fontSize: '16px',
            '::placeholder': {
                color: '#aab7c4'
            }
        },
        invalid: {
            color: '#fa755a',
            iconColor: '#fa755a'
        }
    };

    const card = elements.create('card', {style: style});
    card.mount('#card-element');

    card.addEventListener('change', function(event) {
        const displayError = document.getElementById('card-errors');
        if (event.error) {
            displayError.textContent = event.error.message;
        } else {
            displayError.textContent = '';
        }
    });

    const form = document.getElementById('payment-form');
    const submitButton = document.getElementById('submit-button');
    const buttonText = document.getElementById('button-text');
    const spinner = document.getElementById('spinner');
    const clientSecret = form.dataset.secret;
    const setupIntentId = document.getElementById('setup_intent_id').value;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        submitButton.disabled = true;
        buttonText.classList.add('d-none');
        spinner.classList.remove('d-none');

        const {setupIntent, error} = await stripe.confirmCardSetup(
            clientSecret,
            {
                payment_method: {
                    card: card,
                    billing_details: {
                        name: "{{ $subscription->user->name }}",
                        email: "{{ $subscription->user->email }}"
                    }
                }
            }
        );

        if (error) {
            document.getElementById('card-errors').textContent = error.message;

            submitButton.disabled = false;
            buttonText.classList.remove('d-none');
            spinner.classList.add('d-none');
        } else {
            const paymentMethodId = setupIntent.payment_method;

            fetch("{{ route('front.subscription.payment.process', $subscription->id) }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    payment_method_id: paymentMethodId,
                    setup_intent_id: setupIntentId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect_url;
                } else {
                    document.getElementById('card-errors').textContent = data.error || 'Payment failed. Please try again.';

                    // Re-enable button
                    submitButton.disabled = false;
                    buttonText.classList.remove('d-none');
                    spinner.classList.add('d-none');
                }
            })
            .catch(error => {
                console.log('Error:', error);
                document.getElementById('card-errors').textContent = 'An error occurred. Please try again.';

                // Re-enable button
                submitButton.disabled = false;
                buttonText.classList.remove('d-none');
                spinner.classList.add('d-none');
            });
        }
    });
</script>
@endpush
