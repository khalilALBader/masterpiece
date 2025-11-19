@extends('layouts.app')

@section('content')
<style>
    .verification-container {
        background: linear-gradient(135deg, #fff9e6 0%, #ffffff 50%, #fff4d6 100%);
        min-height: 100vh;
        padding: 40px 0;
    }
    
    .verification-card {
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid #d4af37;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(212, 175, 55, 0.2);
        backdrop-filter: blur(10px);
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .verification-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(212, 175, 55, 0.3);
    }
    
    .card-header {
        background: linear-gradient(135deg, #d4af37 0%, #f7e98e 50%, #d4af37 100%);
        color: white;
        font-weight: 700;
        font-size: 1.5rem;
        text-align: center;
        padding: 25px;
        margin: 0;
        border: none;
        position: relative;
        overflow: hidden;
    }
    
    .card-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }
    
    .card-header:hover::before {
        left: 100%;
    }
    
    .card-body {
        padding: 40px;
        background: rgba(255, 255, 255, 0.9);
    }
    
    .form-label {
        color: #b8860b;
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
    }
    
    .form-control {
        border: 2px solid #f4e4a6;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
    }
    
    .form-control:focus {
        border-color: #d4af37;
        box-shadow: 0 0 20px rgba(212, 175, 55, 0.3);
        background: white;
        outline: none;
        transform: scale(1.02);
    }
    
    .form-control.is-invalid {
        border-color: #dc3545;
        background: rgba(220, 53, 69, 0.05);
    }
    
    .btn-verify {
        background: linear-gradient(135deg, #d4af37 0%, #f7e98e 50%, #d4af37 100%);
        border: none;
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
        padding: 12px 30px;
        border-radius: 25px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
    }
    
    .btn-verify::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }
    
    .btn-verify:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.6);
        color: white;
    }
    
    .btn-verify:hover::before {
        left: 100%;
    }
    
    .btn-resend {
        background: transparent;
        border: 2px solid #d4af37;
        color: #d4af37;
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 20px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-resend:hover {
        background: #d4af37;
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);
    }
    
    .alert-custom {
        border-radius: 12px;
        border: none;
        padding: 15px 20px;
        margin-bottom: 20px;
        font-weight: 500;
    }
    
    .alert-success {
        background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(34, 197, 94, 0.05));
        color: #166534;
        border-left: 4px solid #22c55e;
    }
    
    .alert-info {
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.1), rgba(212, 175, 55, 0.05));
        color: #b8860b;
        border-left: 4px solid #d4af37;
    }
    
    .invalid-feedback {
        color: #dc3545;
        font-weight: 500;
        margin-top: 5px;
    }
    
    .form-group {
        margin-bottom: 25px;
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
        transform: translateY(20px);
    }
    
    .form-group:nth-child(1) { animation-delay: 0.1s; }
    .form-group:nth-child(2) { animation-delay: 0.2s; }
    .form-group:nth-child(3) { animation-delay: 0.3s; }
    .form-group:nth-child(4) { animation-delay: 0.4s; }
    
    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .verification-info {
        background: rgba(212, 175, 55, 0.05);
        border-left: 4px solid #d4af37;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        color: #b8860b;
        font-weight: 500;
    }
    
    .divider {
        margin: 30px 0;
        text-align: center;
        position: relative;
    }
    
    .divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, #d4af37, transparent);
    }
    
    .divider span {
        background: rgba(255, 255, 255, 0.9);
        padding: 0 20px;
        color: #b8860b;
        font-weight: 600;
    }
    
    .resend-section {
        text-align: center;
        color: #b8860b;
        font-weight: 500;
    }
    
    .decorative-element {
        position: absolute;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(212, 175, 55, 0.1), transparent);
        pointer-events: none;
    }
    
    .decorative-element:nth-child(1) {
        top: 15%;
        left: 10%;
        animation: float 6s ease-in-out infinite;
    }
    
    .decorative-element:nth-child(2) {
        top: 70%;
        right: 15%;
        animation: float 8s ease-in-out infinite reverse;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
    }
    
    .code-input {
        font-family: 'Courier New', monospace;
        font-size: 1.2rem;
        letter-spacing: 2px;
        text-align: center;
    }
</style>

<div class="verification-container">
    <div class="decorative-element"></div>
    <div class="decorative-element"></div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card verification-card">
                    <div class="card-header">{{ __('Verify Your Email Address') }}</div>

                    <div class="card-body">
                        @if (session('resent'))
                            <div class="alert alert-success alert-custom" role="alert">
                                <strong>✓</strong> {{ __('A verification code has been sent to your email address.') }}
                            </div>
                        @endif

                        @if (session('status'))
                            <div class="alert alert-success alert-custom" role="alert">
                                <strong>✓</strong> {{ session('status') }}
                            </div>
                        @endif
                        
                        @if (session('message'))
                            <div class="alert alert-info alert-custom" role="alert">
                                <strong>ℹ</strong> {{ session('message') }}
                            </div>
                        @endif
                        
                        <div class="verification-info">
                            <strong>📧 Email Verification Required</strong><br>
                            {{ __('Please enter the 6-digit verification code that was sent to your email address. You must verify your email before continuing.') }}
                        </div>

                        <form method="POST" action="{{ route('verification.code') }}">
                            @csrf
                            
                            <div class="form-group">
                                <label for="email" class="form-label">{{ __('Email Address') }}</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ session('email') ?: old('email') ?: $request->email }}" required autocomplete="email" placeholder="Enter your email address">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="code" class="form-label">{{ __('Verification Code') }}</label>
                                <input id="code" type="text" class="form-control code-input @error('code') is-invalid @enderror" name="code" required autofocus placeholder="000000" maxlength="6">

                                @error('code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-verify">
                                    {{ __('Verify Email') }} ✓
                                </button>
                            </div>
                        </form>
                        
                        <div class="divider">
                            <span>{{ __('Need Help?') }}</span>
                        </div>
                        
                        <div class="resend-section">
                            <p>{{ __('Didn\'t receive the verification code?') }}</p>
                            <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                                @csrf
                                <input type="hidden" name="email" value="{{ session('email') ?: old('email') }}">
                                <button type="submit" class="btn btn-resend">
                                    {{ __('Resend Code') }} 📨
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection