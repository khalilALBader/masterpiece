@extends('layouts.app')

@section('content')
<style>
    .login-container {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 50%, #fff8e1 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }
    
    .login-card {
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid #ffd700;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(255, 215, 0, 0.3);
        backdrop-filter: blur(10px);
        overflow: hidden;
    }
    
    .card-header-gold {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 50%, #ffd700 100%);
        color: #ffffff;
        font-weight: bold;
        font-size: 1.5rem;
        text-align: center;
        padding: 1.5rem;
        border: none;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        position: relative;
    }
    
    .card-header-gold::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.3) 50%, transparent 70%);
        animation: shimmer 3s infinite;
    }
    
    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }
    
    .card-body-gold {
        padding: 2.5rem;
        background: rgba(255, 255, 255, 0.9);
    }
    
    .form-label-gold {
        color: #b8860b;
        font-weight: 600;
        font-size: 1rem;
    }
    
    .form-control-gold {
        border: 2px solid #ffd700;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
    }
    
    .form-control-gold:focus {
        border-color: #b8860b;
        box-shadow: 0 0 15px rgba(255, 215, 0, 0.4);
        transform: translateY(-2px);
        background: #ffffff;
    }
    
    .form-control-gold.is-invalid {
        border-color: #dc3545;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.3);
    }
    
    .btn-gold-primary {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 50%, #ffd700 100%);
        border: 2px solid #b8860b;
        color: #ffffff;
        font-weight: bold;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        transition: all 0.3s ease;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        position: relative;
        overflow: hidden;
    }
    
    .btn-gold-primary:hover {
        background: linear-gradient(135deg, #b8860b 0%, #daa520 50%, #b8860b 100%);
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255, 215, 0, 0.4);
        color: #ffffff;
    }
    
    .btn-gold-success {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border: 2px solid #ffd700;
        color: #b8860b;
        font-weight: bold;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        transition: all 0.3s ease;
    }
    
    .btn-gold-success:hover {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255, 215, 0, 0.3);
        text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
    }
    
    .btn-gold-link {
        color: #b8860b;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
        padding: 0.5rem 1rem;
        border-radius: 10px;
    }
    
    .btn-gold-link:hover {
        color: #ffd700;
        background: rgba(255, 215, 0, 0.1);
        text-decoration: none;
        transform: translateY(-1px);
    }
    
    .form-check-input-gold {
        background-color: #ffffff;
        border: 2px solid #ffd700;
        border-radius: 4px;
    }
    
    .form-check-input-gold:checked {
        background-color: #ffd700;
        border-color: #b8860b;
    }
    
    .form-check-label-gold {
        color: #b8860b;
        font-weight: 500;
    }
    
    .invalid-feedback {
        color: #dc3545;
        font-weight: 500;
    }
    
    .decorative-icon {
        position: absolute;
        top: -20px;
        right: -20px;
        font-size: 3rem;
        color: rgba(255, 215, 0, 0.2);
        transform: rotate(15deg);
    }
    
    .form-floating-gold {
        position: relative;
    }
    
    .input-group-gold {
        position: relative;
    }
    
    .input-group-gold::before {
        content: '✦';
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #ffd700;
        z-index: 10;
        font-size: 1.2rem;
    }
    
    .input-group-gold input {
        padding-left: 2.5rem;
    }
</style>

<div class="login-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card login-card">
                    <div class="card-header-gold">
                        <div class="decorative-icon">♔</div>
                        {{ __('Welcome Back') }}
                    </div>

                    <div class="card-body card-body-gold">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="row mb-4">
                                <label for="email" class="col-md-4 col-form-label text-md-end form-label-gold">{{ __('Email Address') }}</label>

                                <div class="col-md-6">
                                    <div class="input-group-gold">
                                        <input id="email" type="email" class="form-control form-control-gold @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                    </div>
                                    
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="password" class="col-md-4 col-form-label text-md-end form-label-gold">{{ __('Password') }}</label>

                                <div class="col-md-6">
                                    <div class="input-group-gold">
                                        <input id="password" type="password" class="form-control form-control-gold @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                                    </div>

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6 offset-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input form-check-input-gold" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                        <label class="form-check-label form-check-label-gold" for="remember">
                                            {{ __('Remember Me') }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-0">
                                <div class="col-md-8 offset-md-4">
                                    <button type="submit" class="btn btn-gold-primary me-3">
                                        {{ __('Sign In') }}
                                    </button>

                                    @if (Route::has('register'))
                                        <a class="btn btn-gold-success me-2" href="{{ route('register') }}">
                                            {{ __('Create Account') }}
                                        </a>
                                    @endif

                                    @if (Route::has('password.request'))
                                        <div class="mt-3">
                                            <a class="btn-gold-link" href="{{ route('password.request') }}">
                                                {{ __('Forgot Your Password?') }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection