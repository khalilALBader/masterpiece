@extends('layouts.app')

@section('content')
<style>
    .register-container {
        background: linear-gradient(135deg, #fff9e6 0%, #ffffff 50%, #fff4d6 100%);
        min-height: 100vh;
        padding: 40px 0;
    }
    
    .register-card {
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid #d4af37;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(212, 175, 55, 0.2);
        backdrop-filter: blur(10px);
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .register-card:hover {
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
    
    .btn-register {
        background: linear-gradient(135deg, #d4af37 0%, #f7e98e 50%, #d4af37 100%);
        border: none;
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
        padding: 12px 40px;
        border-radius: 25px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
    }
    
    .btn-register::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }
    
    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.6);
        color: white;
    }
    
    .btn-register:hover::before {
        left: 100%;
    }
    
    .btn-register:active {
        transform: translateY(0);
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
    .form-group:nth-child(5) { animation-delay: 0.5s; }
    
    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .decorative-element {
        position: absolute;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(212, 175, 55, 0.1), transparent);
        pointer-events: none;
    }
    
    .decorative-element:nth-child(1) {
        top: 10%;
        left: 10%;
        animation: float 6s ease-in-out infinite;
    }
    
    .decorative-element:nth-child(2) {
        top: 70%;
        right: 10%;
        animation: float 8s ease-in-out infinite reverse;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    .login-link {
        color: #b8860b;
        font-size: 1rem;
        margin: 0;
    }
    
    .gold-link {
        color: #d4af37;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .gold-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -2px;
        left: 50%;
        background: linear-gradient(90deg, #d4af37, #f7e98e);
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }
    
    .gold-link:hover {
        color: #b8860b;
        text-decoration: none;
        transform: translateY(-1px);
    }
    
    .gold-link:hover::after {
        width: 100%;
    }
</style>

<div class="register-container">
    <div class="decorative-element"></div>
    <div class="decorative-element"></div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card register-card">
                    <div class="card-header">{{ __('Create Your Account') }}</div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="form-group">
                                <label for="name" class="form-label">{{ __('Full Name') }}</label>
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Enter your full name">

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">{{ __('Email Address') }}</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Enter your email address">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password" class="form-label">{{ __('Password') }}</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Create a strong password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm your password">
                            </div>

                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-register">
                                    {{ __('Create Account') }}
                                </button>
                            </div>

                            <div class="text-center mt-4">
                                <p class="login-link">
                                    Already have an account? 
                                    <a href="{{ route('login') }}" class="gold-link">Sign in here</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection