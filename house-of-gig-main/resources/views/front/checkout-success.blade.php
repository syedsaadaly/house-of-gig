@extends('front.include.app')
@section('content')
    <div class="container py-5">
        <div class="text-center"
            style="
            background: white;
            border-radius: 12px;
            padding: 40px 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            max-width: 600px;
            margin: 0 auto;
        ">
            <div
                style="
                width: 80px;
                height: 80px;
                background: #10b981;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 25px;
                color: white;
                font-size: 40px;
            ">
                ✓
            </div>

            <h2
                style="
                color: #1f2937;
                font-size: 28px;
                font-weight: 600;
                margin-bottom: 15px;
            ">
                Payment Successful!
            </h2>

            <p
                style="
                color: #6b7280;
                font-size: 16px;
                line-height: 1.6;
                margin-bottom: 30px;
                max-width: 400px;
                margin-left: auto;
                margin-right: auto;
            ">
                Thank you for your purchase! Your roder has been confirmed and is being processed.
            </p>

            <a href="{{ url('/') }}"
                style="
                display: inline-block;
                background: #3b82f6;
                color: white;
                text-decoration: none;
                padding: 12px 32px;
                border-radius: 8px;
                font-weight: 500;
                font-size: 16px;
                transition: all 0.3s ease;
                border: none;
                cursor: pointer;
            "
                onmouseover="this.style.backgroundColor='#2563eb'; this.style.transform='translateY(-2px)';"
                onmouseout="this.style.backgroundColor='#3b82f6'; this.style.transform='translateY(0)';">
                Continue Shopping
            </a>

            <p
                style="
                color: #9ca3af;
                font-size: 14px;
                margin-top: 30px;
            ">
            </p>
        </div>
    </div>
@endsection
