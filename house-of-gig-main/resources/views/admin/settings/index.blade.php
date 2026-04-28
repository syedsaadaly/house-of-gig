@extends('admin.layouts.app')
@section('content')
    @include('admin.layouts.partials.topbar')

    <div class="card mb-3">
        <div class="card-body">
            <div class="row flex-between-center">
                <div class="col-md">
                    <h5 class="mb-2 mb-md-0">Website Settings</h5>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data" id="settingsForm">
        @csrf

        <div class="card">
            <div class="card-header bg-light">
                <ul class="nav nav-tabs card-header-tabs" id="settingsTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="dashboard-tab" data-bs-toggle="tab" data-bs-target="#dashboard"
                            type="button" role="tab" aria-controls="dashboard" aria-selected="true">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="footer-tab" data-bs-toggle="tab" data-bs-target="#footer"
                            type="button" role="tab" aria-controls="footer" aria-selected="false">
                            <i class="fas fa-sitemap me-1"></i> Footer
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="payment-tab" data-bs-toggle="tab" data-bs-target="#payment"
                            type="button" role="tab" aria-controls="payment" aria-selected="false">
                            <i class="fas fa-credit-card me-1"></i> Payment
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="logo-tab" data-bs-toggle="tab" data-bs-target="#logo" type="button"
                            role="tab" aria-controls="logo" aria-selected="false">
                            <i class="fas fa-images me-1"></i> Logo Settings
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="settingsTabsContent">
                    <div class="tab-pane fade show active" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab"
                        tabindex="0">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Dashboard Title</label>
                            <input type="text" class="form-control" name="dashboard_title"
                                value="{{ \App\Models\Setting::getValue('dashboard_title', 'Dashboard') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Dashboard Logo</label>
                            <input type="file" class="form-control" name="dashboard_logo" accept="image/*">
                            @php $dashboardLogo = \App\Models\Setting::where('key','dashboard_logo')->first(); @endphp
                            @if ($dashboardLogo && $dashboardLogo->getFirstMediaUrl('logos'))
                                <img src="{{ $dashboardLogo->getFirstMediaUrl('logos') }}" class="img-thumbnail mt-2"
                                    style="max-height:80px;">
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Sidebar Background Color</label>
                            <input type="color" class="form-control form-control-color" name="sidebar_bg_color"
                                value="{{ \App\Models\Setting::getValue('sidebar_bg_color', '#2c7be5') }}">
                        </div>

                    </div>

                    <div class="tab-pane fade" id="footer" role="tabpanel" aria-labelledby="footer-tab" tabindex="0">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Footer Title</label>
                            <input type="text" class="form-control" name="signup_title"
                                value="{{ \App\Models\Setting::getValue('signup_title', 'sign up for daily updates') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Footer Description</label>
                            <textarea class="form-control" name="footer_description" rows="3">{{ \App\Models\Setting::getValue('footer_description', 'Default footer content here...') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Contact Heading</label>
                            <input type="text" class="form-control" name="contact_heading"
                                value="{{ \App\Models\Setting::getValue('contact_heading', 'contact info') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Address</label>
                            <input type="text" class="form-control" name="footer_address"
                                value="{{ \App\Models\Setting::getValue('footer_address', 'Atlanta, Georgia') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" name="footer_email"
                                value="{{ \App\Models\Setting::getValue('footer_email', 'HouseOfGigs24@gmail.com') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Facebook URL</label>
                            <input type="text" class="form-control" name="facebook_url"
                                value="{{ \App\Models\Setting::getValue('facebook_url', '#') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Instagram URL</label>
                            <input type="text" class="form-control" name="instagram_url"
                                value="{{ \App\Models\Setting::getValue('instagram_url', '#') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Website Copyright</label>
                            <input type="text" class="form-control" name="website_copyright"
                                value="{{ \App\Models\Setting::getValue('website_copyright', 'Copyright © 2025. <a href=\"\">House of Gig.</a> All rights reserved.') }}">
                        </div>

                    </div>

                    <div class="tab-pane fade" id="payment" role="tabpanel" aria-labelledby="payment-tab"
                        tabindex="0">

                        <!-- Stripe Settings Section -->
                        <div class="card border mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-cc-stripe me-2"></i>Stripe Settings</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="stripe_enabled" value="on"
                                        id="stripeEnabled"
                                        {{ \App\Models\Setting::getValue('stripe_enabled') == 'on' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold">Enable Stripe Payment Method</label>
                                </div>

                                <div class="form-check form-switch mb-4">
                                    <input class="form-check-input" type="checkbox" name="stripe_sandbox_mode"
                                        value="on" id="stripeSandboxMode"
                                        {{ \App\Models\Setting::getValue('stripe_sandbox_mode') == 'on' ? 'checked' : '' }}
                                        {{ \App\Models\Setting::getValue('stripe_enabled') != 'on' ? 'disabled' : '' }}>
                                    <label class="form-check-label fw-semibold">Enable Stripe Sandbox Mode</label>
                                    <small class="form-text text-muted d-block">When enabled, test keys will be used for
                                        payments</small>
                                </div>

                                <div id="stripeSandboxFields">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Stripe Test Key <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control stripe-field" name="stripe_test_key"
                                            value="{{ \App\Models\Setting::getValue('stripe_test_key') }}"
                                            {{ \App\Models\Setting::getValue('stripe_enabled') == 'on' && \App\Models\Setting::getValue('stripe_sandbox_mode') == 'on' ? 'required' : '' }}>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Stripe Private Test Key <span
                                                class="text-danger">*</span></label>
                                        <input type="password" class="form-control stripe-field"
                                            name="stripe_private_test_key"
                                            value="{{ \App\Models\Setting::getValue('stripe_private_test_key') }}"
                                            {{ \App\Models\Setting::getValue('stripe_enabled') == 'on' && \App\Models\Setting::getValue('stripe_sandbox_mode') == 'on' ? 'required' : '' }}>
                                    </div>
                                </div>

                                <div id="stripeLiveFields">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Stripe Live Secret Key <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control stripe-field"
                                            name="stripe_live_secret_key"
                                            value="{{ \App\Models\Setting::getValue('stripe_live_secret_key') }}"
                                            {{ \App\Models\Setting::getValue('stripe_enabled') == 'on' && \App\Models\Setting::getValue('stripe_sandbox_mode') != 'on' ? 'required' : '' }}>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Stripe Private Live Key <span
                                                class="text-danger">*</span></label>
                                        <input type="password" class="form-control stripe-field"
                                            name="stripe_private_live_key"
                                            value="{{ \App\Models\Setting::getValue('stripe_private_live_key') }}"
                                            {{ \App\Models\Setting::getValue('stripe_enabled') == 'on' && \App\Models\Setting::getValue('stripe_sandbox_mode') != 'on' ? 'required' : '' }}>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fab fa-paypal me-2"></i>PayPal Settings</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="paypal_enabled" value="on"
                                        id="paypalEnabled"
                                        {{ \App\Models\Setting::getValue('paypal_enabled') == 'on' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold">Enable PayPal Payment Method</label>
                                </div>

                                <div class="form-check form-switch mb-4">
                                    <input class="form-check-input" type="checkbox" name="paypal_sandbox_mode"
                                        value="on" id="paypalSandboxMode"
                                        {{ \App\Models\Setting::getValue('paypal_sandbox_mode') == 'on' ? 'checked' : '' }}
                                        {{ \App\Models\Setting::getValue('paypal_enabled') != 'on' ? 'disabled' : '' }}>
                                    <label class="form-check-label fw-semibold">Enable PayPal Sandbox Mode</label>
                                    <small class="form-text text-muted d-block">When enabled, sandbox credentials will be
                                        used for payments</small>
                                </div>

                                <div id="paypalSandboxFields">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">PayPal Sandbox Client ID <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control paypal-field"
                                            name="paypal_sandbox_client_id"
                                            value="{{ \App\Models\Setting::getValue('paypal_sandbox_client_id') }}"
                                            {{ \App\Models\Setting::getValue('paypal_enabled') == 'on' && \App\Models\Setting::getValue('paypal_sandbox_mode') == 'on' ? 'required' : '' }}>
                                        <small class="form-text text-muted">For testing purposes only</small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">PayPal Sandbox Client Secret <span
                                                class="text-danger">*</span></label>
                                        <input type="password" class="form-control paypal-field"
                                            name="paypal_sandbox_client_secret"
                                            value="{{ \App\Models\Setting::getValue('paypal_sandbox_client_secret') }}"
                                            {{ \App\Models\Setting::getValue('paypal_enabled') == 'on' && \App\Models\Setting::getValue('paypal_sandbox_mode') == 'on' ? 'required' : '' }}>
                                        <small class="form-text text-muted">For testing purposes only</small>
                                    </div>
                                </div>

                                <div id="paypalLiveFields">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">PayPal Live Client ID <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control paypal-field" name="paypal_client_id"
                                            value="{{ \App\Models\Setting::getValue('paypal_client_id') }}"
                                            {{ \App\Models\Setting::getValue('paypal_enabled') == 'on' && \App\Models\Setting::getValue('paypal_sandbox_mode') != 'on' ? 'required' : '' }}>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">PayPal Live Client Secret <span
                                                class="text-danger">*</span></label>
                                        <input type="password" class="form-control paypal-field"
                                            name="paypal_client_secret"
                                            value="{{ \App\Models\Setting::getValue('paypal_client_secret') }}"
                                            {{ \App\Models\Setting::getValue('paypal_enabled') == 'on' && \App\Models\Setting::getValue('paypal_sandbox_mode') != 'on' ? 'required' : '' }}>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="tab-pane fade" id="logo" role="tabpanel" aria-labelledby="logo-tab"
                        tabindex="0">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Website Logo</label>
                            <input type="file" class="form-control" name="website_logo" accept="image/*">
                            @php $websiteLogo = \App\Models\Setting::where('key','website_logo')->first(); @endphp
                            @if ($websiteLogo && $websiteLogo->getFirstMediaUrl('logos'))
                                <img src="{{ $websiteLogo->getFirstMediaUrl('logos') }}" class="img-thumbnail mt-2"
                                    style="max-height:80px;">
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Footer Logo</label>
                            <input type="file" class="form-control" name="footer_logo" accept="image/*">
                            @php $footerLogo = \App\Models\Setting::where('key','footer_logo')->first(); @endphp
                            @if ($footerLogo && $footerLogo->getFirstMediaUrl('logos'))
                                <img src="{{ $footerLogo->getFirstMediaUrl('logos') }}" class="img-thumbnail mt-2"
                                    style="max-height:80px;">
                            @endif
                        </div>

                    </div>
                </div>
            </div>

            <div class="card-footer bg-light">
                <div class="row justify-content-between align-items-center">
                    <div class="col-md">
                        <h5 class="mb-2 mb-md-0">Save Settings</h5>
                    </div>
                    <div class="col-auto">
                        <button type="reset" class="btn btn-secondary me-2">Reset</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Save Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <style>
        .card.border {
            border-color: #e3e6f0 !important;
        }

        .card-header.bg-light {
            background-color: #f8f9fc !important;
        }

        .text-danger {
            color: #e63757 !important;
        }

        .disabled-toggle {
            opacity: 0.6;
            cursor: not-allowed !important;
        }

        .disabled-toggle-label {
            color: #6c757d !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stripeEnabled = document.getElementById('stripeEnabled');
            const stripeSandboxMode = document.getElementById('stripeSandboxMode');
            const stripeSandboxFields = document.getElementById('stripeSandboxFields');
            const stripeLiveFields = document.getElementById('stripeLiveFields');
            const stripeFields = document.querySelectorAll('.stripe-field');
            const stripeSandboxLabel = stripeSandboxMode.closest('.form-check').querySelector('.form-check-label');
            const stripeSandboxHelpText = stripeSandboxMode.closest('.form-check').querySelector('.form-text');

            const paypalEnabled = document.getElementById('paypalEnabled');
            const paypalSandboxMode = document.getElementById('paypalSandboxMode');
            const paypalSandboxFields = document.getElementById('paypalSandboxFields');
            const paypalLiveFields = document.getElementById('paypalLiveFields');
            const paypalFields = document.querySelectorAll('.paypal-field');
            const paypalSandboxLabel = paypalSandboxMode.closest('.form-check').querySelector('.form-check-label');
            const paypalSandboxHelpText = paypalSandboxMode.closest('.form-check').querySelector('.form-text');

            function toggleFields() {
                const isStripeEnabled = stripeEnabled.checked;
                const isStripeSandbox = stripeSandboxMode.checked;

                if (isStripeEnabled) {
                    stripeSandboxMode.disabled = false;
                    stripeSandboxMode.closest('.form-check').classList.remove('disabled-toggle');
                    stripeSandboxLabel.classList.remove('disabled-toggle-label');
                    if (stripeSandboxHelpText) {
                        stripeSandboxHelpText.style.opacity = '1';
                    }
                } else {
                    stripeSandboxMode.disabled = true;
                    stripeSandboxMode.closest('.form-check').classList.add('disabled-toggle');
                    stripeSandboxLabel.classList.add('disabled-toggle-label');
                    if (stripeSandboxHelpText) {
                        stripeSandboxHelpText.style.opacity = '0.6';
                    }
                    
                    if (stripeSandboxMode.checked) {
                        stripeSandboxMode.checked = false;
                        isStripeSandbox = false;
                    }
                }

                if (isStripeEnabled) {
                    if (isStripeSandbox) {
                        stripeSandboxFields.style.display = 'block';
                        stripeLiveFields.style.display = 'none';
                    } else {
                        stripeSandboxFields.style.display = 'none';
                        stripeLiveFields.style.display = 'block';
                    }
                } else {
                    stripeSandboxFields.style.display = 'none';
                    stripeLiveFields.style.display = 'none';
                }

                stripeFields.forEach(field => {
                    if (isStripeEnabled) {
                        if ((isStripeSandbox && field.name.includes('test')) ||
                            (!isStripeSandbox && field.name.includes('live'))) {
                            field.required = true;
                            field.closest('.mb-3').style.opacity = '1';
                        } else {
                            field.required = false;
                            field.closest('.mb-3').style.opacity = '0.5';
                        }
                    } else {
                        field.required = false;
                        field.closest('.mb-3').style.opacity = '0.5';
                    }
                });

                const isPayPalEnabled = paypalEnabled.checked;
                const isPayPalSandbox = paypalSandboxMode.checked;

                if (isPayPalEnabled) {
                    paypalSandboxMode.disabled = false;
                    paypalSandboxMode.closest('.form-check').classList.remove('disabled-toggle');
                    paypalSandboxLabel.classList.remove('disabled-toggle-label');
                    if (paypalSandboxHelpText) {
                        paypalSandboxHelpText.style.opacity = '1';
                    }
                } else {
                    paypalSandboxMode.disabled = true;
                    paypalSandboxMode.closest('.form-check').classList.add('disabled-toggle');
                    paypalSandboxLabel.classList.add('disabled-toggle-label');
                    if (paypalSandboxHelpText) {
                        paypalSandboxHelpText.style.opacity = '0.6';
                    }
                    
                    if (paypalSandboxMode.checked) {
                        paypalSandboxMode.checked = false;
                        isPayPalSandbox = false;
                    }
                }

                if (isPayPalEnabled) {
                    if (isPayPalSandbox) {
                        paypalSandboxFields.style.display = 'block';
                        paypalLiveFields.style.display = 'none';
                    } else {
                        paypalSandboxFields.style.display = 'none';
                        paypalLiveFields.style.display = 'block';
                    }
                } else {
                    paypalSandboxFields.style.display = 'none';
                    paypalLiveFields.style.display = 'none';
                }

                paypalFields.forEach(field => {
                    if (isPayPalEnabled) {
                        if ((isPayPalSandbox && field.name.includes('sandbox')) ||
                            (!isPayPalSandbox && !field.name.includes('sandbox'))) {
                            field.required = true;
                            field.closest('.mb-3').style.opacity = '1';
                        } else {
                            field.required = false;
                            field.closest('.mb-3').style.opacity = '0.5';
                        }
                    } else {
                        field.required = false;
                        field.closest('.mb-3').style.opacity = '0.5';
                    }
                });
            }

            stripeEnabled.addEventListener('change', toggleFields);
            stripeSandboxMode.addEventListener('change', toggleFields);
            paypalEnabled.addEventListener('change', toggleFields);
            paypalSandboxMode.addEventListener('change', toggleFields);

            toggleFields();

            document.getElementById('settingsForm').addEventListener('submit', function(e) {
                let isValid = true;
                const errorMessages = [];

                if (stripeEnabled.checked) {
                    if (stripeSandboxMode.checked) {
                        const testKey = document.querySelector('input[name="stripe_test_key"]');
                        const privateTestKey = document.querySelector(
                            'input[name="stripe_private_test_key"]');

                        if (!testKey.value.trim()) {
                            isValid = false;
                            errorMessages.push(
                                'Stripe Test Key is required when Stripe Sandbox Mode is enabled');
                        }
                        if (!privateTestKey.value.trim()) {
                            isValid = false;
                            errorMessages.push(
                                'Stripe Private Test Key is required when Stripe Sandbox Mode is enabled'
                                );
                        }
                    } else {
                        const liveKey = document.querySelector('input[name="stripe_live_secret_key"]');
                        const privateLiveKey = document.querySelector(
                            'input[name="stripe_private_live_key"]');

                        if (!liveKey.value.trim()) {
                            isValid = false;
                            errorMessages.push(
                                'Stripe Live Secret Key is required when Stripe Live Mode is enabled');
                        }
                        if (!privateLiveKey.value.trim()) {
                            isValid = false;
                            errorMessages.push(
                                'Stripe Private Live Key is required when Stripe Live Mode is enabled');
                        }
                    }
                }

                if (paypalEnabled.checked) {
                    if (paypalSandboxMode.checked) {
                        const sandboxClientId = document.querySelector(
                            'input[name="paypal_sandbox_client_id"]');
                        const sandboxSecret = document.querySelector(
                            'input[name="paypal_sandbox_client_secret"]');

                        if (!sandboxClientId.value.trim()) {
                            isValid = false;
                            errorMessages.push(
                                'PayPal Sandbox Client ID is required when PayPal Sandbox Mode is enabled'
                                );
                        }
                        if (!sandboxSecret.value.trim()) {
                            isValid = false;
                            errorMessages.push(
                                'PayPal Sandbox Client Secret is required when PayPal Sandbox Mode is enabled'
                                );
                        }
                    } else {
                        const liveClientId = document.querySelector('input[name="paypal_client_id"]');
                        const liveSecret = document.querySelector('input[name="paypal_client_secret"]');

                        if (!liveClientId.value.trim()) {
                            isValid = false;
                            errorMessages.push(
                                'PayPal Live Client ID is required when PayPal Live Mode is enabled');
                        }
                        if (!liveSecret.value.trim()) {
                            isValid = false;
                            errorMessages.push(
                                'PayPal Live Client Secret is required when PayPal Live Mode is enabled'
                                );
                        }
                    }
                }

                if (!isValid) {
                    e.preventDefault();
                    alert('Please fix the following errors:\n\n' + errorMessages.join('\n'));
                }
            });
        });
    </script>
@endsection