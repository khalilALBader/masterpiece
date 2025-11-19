@extends('layouts.app')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<style>
    :root {
        --primary-gold: #D4AF37;
        --rich-gold: #FFD700;
        --deep-gold: #C9A227;
        --pure-white: #FFFFFF;
        --soft-white: #FAFAFA;
        --warm-gray: #F5F5F5;
        --light-gray: #E6E6E6;
        --medium-gray: #CCCCCC;
        --dark-gray: #656565;
        --deep-gray: #434343;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, var(--warm-gray) 0%, var(--pure-white) 50%, var(--soft-white) 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow-x: hidden;
        color: var(--deep-gray);
    }

    /* Floating Geometric Shapes */
    .floating-shapes {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
    }

    .shape {
        position: absolute;
        opacity: 0.08;
        animation: float-shapes 15s infinite linear;
    }

    .shape-circle {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(45deg, var(--primary-gold), var(--rich-gold));
    }

    .shape-square {
        width: 60px;
        height: 60px;
        background: linear-gradient(45deg, var(--deep-gray), var(--dark-gray));
        transform: rotate(45deg);
    }

    .shape-triangle {
        width: 0;
        height: 0;
        border-left: 30px solid transparent;
        border-right: 30px solid transparent;
        border-bottom: 50px solid var(--primary-gold);
    }

    @keyframes float-shapes {
        0% {
            transform: translateY(100vh) rotate(0deg);
        }

        100% {
            transform: translateY(-100px) rotate(360deg);
        }
    }

    .content-wrapper {
        position: relative;
        z-index: 1;
        max-width: 1300px;
        margin: 0 auto;
        padding: 30px 20px;
    }

    /* Hero Section with Split Layout */
    .hero-section {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 60px;
        align-items: center;
        min-height: 70vh;
        margin-bottom: 80px;
    }

    .hero-logo-side {
        text-align: center;
        position: relative;
    }

    .mega-logo {
        width: 250px;
        height: 250px;
        margin: 0 auto 30px;
        border-radius: 30px;
        background: linear-gradient(135deg, var(--pure-white) 0%, var(--soft-white) 100%);
        border: 3px solid var(--primary-gold);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
        animation: gold-glow 3s ease-in-out infinite alternate;
        box-shadow:
            0 30px 60px rgba(212, 175, 55, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.8);
    }

    @keyframes gold-glow {
        0% {
            box-shadow: 0 30px 60px rgba(212, 175, 55, 0.1),
                0 0 30px var(--primary-gold);
        }

        100% {
            box-shadow: 0 35px 70px rgba(212, 175, 55, 0.15),
                0 0 50px var(--rich-gold);
        }
    }

    .mega-logo::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: conic-gradient(transparent, var(--primary-gold), transparent, var(--rich-gold), transparent);
        animation: rotate-border 6s linear infinite;
        opacity: 0.3;
    }

    @keyframes rotate-border {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .mega-logo img {
        width: 90%;
        height: 90%;
        object-fit: cover;
        border-radius: 25px;
        position: relative;
        z-index: 2;
    }

    .mega-logo-text {
        font-size: 80px;
        font-weight: 800;
        background: linear-gradient(45deg, var(--primary-gold), var(--rich-gold));
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 0 30px rgba(212, 175, 55, 0.3);
        position: relative;
        z-index: 2;
    }

    .hero-content-side {
        padding: 50px;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(25px);
        border: 2px solid var(--primary-gold);
        border-radius: 35px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    }

    .hero-content-side::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, transparent, var(--rich-gold), transparent);
        animation: slide-line 4s ease-in-out infinite;
    }

    @keyframes slide-line {

        0%,
        100% {
            transform: translateX(-100%);
        }

        50% {
            transform: translateX(100%);
        }
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 300;
        background: linear-gradient(45deg, var(--deep-gray), var(--primary-gold));
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 30px;
        letter-spacing: 3px;
        text-transform: lowercase;
        position: relative;
    }

    .hero-title::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 0;
        width: 120px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-gold), var(--rich-gold));
        border-radius: 2px;
    }

    .hero-subtitle {
        font-size: 1.3rem;
        color: var(--dark-gray);
        line-height: 1.8;
        font-weight: 300;
        margin-bottom: 30px;
    }

    /* Compact Banner */
    .compact-banner {
        width: 100%;
        height: 500px;
        border-radius: 25px;
        overflow: hidden;
        margin: 60px 0;
        position: relative;
        border: 2px solid var(--primary-gold);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        background-image: url('your-image.jpg');

        background-size: 100% 100%;

        background-repeat: no-repeat;
        background-position: center;
    }

    .compact-banner img {
        width: 100%;
        height: 100%;
        object-fit: fill;
        transition: transform 0.8s ease;
        filter: brightness(0.9) contrast(1.1);
    }

    .compact-banner:hover img {
        transform: scale(1.03);
        /* خفّفت السكيل شوي */
    }

    .banner-gradient {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg,
                rgba(255, 255, 255, 0.4),
                rgba(212, 175, 55, 0.2));
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .banner-title {
        color: var(--deep-gray);
        font-size: 2.4rem;
        font-weight: 300;
        text-shadow: 0 2px 10px rgba(255, 255, 255, 0.8);
        letter-spacing: 3px;
        text-transform: uppercase;
        text-align: center;
    }

    /* Cards Layout */
    .cards-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 40px;
        margin: 80px 0;
    }

    .modern-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(30px);
        border: 2px solid var(--primary-gold);
        border-radius: 25px;
        padding: 50px 40px;
        position: relative;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.23, 1, 0.320, 1);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.05);
    }

    .modern-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-gold), var(--rich-gold), var(--deep-gold));
        transform: scaleX(0);
        transition: transform 0.6s ease;
    }

    .modern-card:hover::before {
        transform: scaleX(1);
    }

    .modern-card:hover {
        transform: translateY(-20px);
        box-shadow:
            0 40px 80px rgba(0, 0, 0, 0.1),
            0 0 40px rgba(212, 175, 55, 0.15);
        border-color: var(--rich-gold);
        background: rgba(255, 255, 255, 1);
    }

    .card-header {
        display: flex;
        align-items: center;
        margin-bottom: 30px;
    }

    .card-emoji {
        font-size: 2.8rem;
        margin-right: 25px;
        filter: drop-shadow(0 4px 8px rgba(212, 175, 55, 0.3));
    }

    .card-title-modern {
        font-size: 1.9rem;
        font-weight: 400;
        background: linear-gradient(45deg, var(--deep-gray), var(--primary-gold));
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: 1px;
    }

    .card-text {
        color: var(--dark-gray);
        font-size: 1.1rem;
        line-height: 1.8;
        font-weight: 300;
    }

    /* Contact Section */
    .contact-hub {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(25px);
        border: 2px solid var(--primary-gold);
        border-radius: 35px;
        padding: 70px 50px;
        margin: 80px 0;
        text-align: center;
        position: relative;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
    }

    .contact-hub::after {
        content: '';
        position: absolute;
        top: 15px;
        left: 15px;
        right: 15px;
        bottom: 15px;
        border: 1px solid var(--rich-gold);
        border-radius: 25px;
        pointer-events: none;
        opacity: 0.3;
    }

    .contact-hub-title {
        font-size: 3.2rem;
        font-weight: 200;
        background: linear-gradient(45deg, var(--deep-gray), var(--rich-gold));
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 60px;
        letter-spacing: 3px;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 50px;
        margin: 60px 0;
    }

    .contact-item {
        text-align: center;
        transition: all 0.5s ease;
    }

    .contact-item:hover {
        transform: scale(1.08);
    }

    .contact-circle {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--pure-white) 0%, var(--soft-white) 100%);
        border: 3px solid var(--primary-gold);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        font-size: 2.2rem;
        color: var(--primary-gold);
        transition: all 0.5s ease;
        position: relative;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.05);
    }

    .contact-circle::before {
        content: '';
        position: absolute;
        top: -8px;
        left: -8px;
        right: -8px;
        bottom: -8px;
        border: 2px solid var(--rich-gold);
        border-radius: 50%;
        opacity: 0;
        transition: opacity 0.5s ease;
    }

    .contact-item:hover .contact-circle::before {
        opacity: 0.5;
    }

    .contact-item:hover .contact-circle {
        background: linear-gradient(135deg, var(--primary-gold) 0%, var(--rich-gold) 100%);
        color: var(--pure-white);
        box-shadow: 0 25px 50px rgba(212, 175, 55, 0.2);
        transform: scale(1.1);
    }

    .contact-label {
        color: var(--dark-gray);
        font-size: 1.2rem;
        font-weight: 300;
    }

    .contact-label strong {
        color: var(--primary-gold);
        font-weight: 500;
    }

    .contact-label a {
        color: var(--deep-gray);
        text-decoration: none;
        font-weight: 400;
        transition: all 0.3s ease;
    }

    .contact-label a:hover {
        color: var(--rich-gold);
        text-shadow: 0 0 10px rgba(212, 175, 55, 0.2);
    }

    /* Social Media */
    .social-section {
        text-align: center;
        margin: 100px 0;
    }

    .social-title {
        font-size: 2.8rem;
        font-weight: 200;
        background: linear-gradient(45deg, var(--deep-gray), var(--primary-gold));
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 60px;
        letter-spacing: 3px;
    }

    .social-links {
        display: flex;
        justify-content: center;
        gap: 35px;
        flex-wrap: wrap;
    }

    .social-link {
        width: 90px;
        height: 90px;
        border-radius: 25px;
        background: linear-gradient(135deg, var(--pure-white) 0%, var(--soft-white) 100%);
        border: 2px solid var(--primary-gold);
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: var(--primary-gold);
        font-size: 2rem;
        transition: all 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    }

    .social-link:hover {
        transform: translateY(-15px) rotate(15deg) scale(1.25);
        background: linear-gradient(135deg, var(--primary-gold) 0%, var(--rich-gold) 100%);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
        color: var(--pure-white);
        border-color: var(--rich-gold);
    }

    /* Back Button */
    .back-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--primary-gold) 0%, var(--rich-gold) 100%);
        border: 2px solid var(--pure-white);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: var(--pure-white);
        font-size: 1.4rem;
        transition: all 0.4s ease;
        z-index: 1000;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .back-btn:hover {
        background: linear-gradient(135deg, var(--pure-white) 0%, var(--soft-white) 100%);
        color: var(--primary-gold);
        transform: scale(1.15);
        box-shadow: 0 20px 40px rgba(212, 175, 55, 0.2);
    }

    /* Navigation */
    .navbar {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(15px);
        border-bottom: 2px solid var(--primary-gold);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
        padding: 15px 0;
    }

    .container {
        max-width: 1300px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .navbar-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .navbar-brand {
            background: linear-gradient(45deg, var(--primary-gold), var(--rich-gold));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
            font-size: 1.5rem;
            text-decoration: none;
            letter-spacing: 2px;
        }

    .navbar-links {
        display: flex;
        gap: 30px;
        align-items: center;
    }

    .nav-link {
        color: #555;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
        padding: 8px 16px;
        border-radius: 20px;
    }

    .nav-link:hover {
        color: var(--deep-gold);
        background: var(--glass-gold);
        transform: translateY(-2px);
    }

    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 2px;
        background: var(--primary-gold);
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }

    .nav-link:hover::after {
        width: 80%;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .hero-section {
            grid-template-columns: 1fr;
            gap: 50px;
            text-align: center;
        }

        .mega-logo {
            width: 220px;
            height: 220px;
        }

        .mega-logo-text {
            font-size: 65px;
        }

        .hero-title {
            font-size: 3.2rem;
        }
    }

    @media (max-width: 768px) {
        .content-wrapper {
            padding: 20px 15px;
        }

        .cards-container {
            grid-template-columns: 1fr;
            gap: 35px;
        }

        .modern-card {
            padding: 35px 30px;
        }

        .mega-logo {
            width: 190px;
            height: 190px;
        }

        .mega-logo-text {
            font-size: 55px;
        }

        .hero-title {
            font-size: 2.8rem;
        }

        .contact-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .social-links {
            gap: 25px;
        }

        .social-link {
            width: 75px;
            height: 75px;
        }

        .compact-banner {
            height: 160px;
        }

        .banner-title {
            font-size: 2rem;
        }

        .contact-hub {
            padding: 50px 30px;
        }

        .hero-content-side {
            padding: 35px;
        }
    }

    @media (max-width: 480px) {
        .hero-title {
            font-size: 2.2rem;
        }

        .contact-hub-title {
            font-size: 2.5rem;
        }

        .social-title {
            font-size: 2.2rem;
        }

        .card-title-modern {
            font-size: 1.6rem;
        }
    }

    @media (max-width: 480px) {
        .container {
            padding: 0 15px;
        }

        .navbar-brand {
            font-size: 1.2rem;
        }

        .navbar-links {
            gap: 15px;
        }

    }


    .social-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        border-radius: 15px;
        background-color: #fff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        font-size: 24px;
        transition: 0.3s ease-in-out;
        border: 2px solid transparent;
    }

    .social-icon i {
        transition: transform 0.3s ease;
    }

    .social-icon:hover i {
        transform: scale(1.2);
    }

    /* Individual platform colors */
    .social-icon.facebook {
        color: #3b5998;
        border-color: #3b5998;
    }

    .social-icon.facebook:hover {
        background-color: #3b5998;
        color: #fff;
    }

    .social-icon.instagram {
        color: #E1306C;
        border-color: #E1306C;
    }

    .social-icon.instagram:hover {
        background-color: #E1306C;
        color: #fff;
    }

    .social-icon.whatsapp {
        color: #25D366;
        border-color: #25D366;
    }

    .social-icon.whatsapp:hover {
        background-color: #25D366;
        color: #fff;
    }
</style>

<!-- Floating Shapes Background -->
<div class="floating-shapes">
    <div class="shape shape-circle" style="left: 10%; animation-delay: 0s;"></div>
    <div class="shape shape-square" style="left: 20%; animation-delay: 2s;"></div>
    <div class="shape shape-triangle" style="left: 30%; animation-delay: 4s;"></div>
    <div class="shape shape-circle" style="left: 40%; animation-delay: 6s;"></div>
    <div class="shape shape-square" style="left: 50%; animation-delay: 8s;"></div>
    <div class="shape shape-triangle" style="left: 60%; animation-delay: 10s;"></div>
    <div class="shape shape-circle" style="left: 70%; animation-delay: 1s;"></div>
    <div class="shape shape-square" style="left: 80%; animation-delay: 3s;"></div>
    <div class="shape shape-triangle" style="left: 90%; animation-delay: 5s;"></div>
</div>

<!-- Navigation -->
<nav class="navbar py-3 fixed-top">
    <div class="container">
        <div class="navbar-content">
            <a href="/" class="navbar-brand">MARKETPLACE</a>
            <div class="navbar-links">
                <a href="{{ route('store.show', ['id' => $store]) }}" class="nav-link">Products</a>
                <a href="{{ route('store.about', ['id' => $store]) }}" class="nav-link">About Us</a>
                <a href="{{ route('orders.index') }}" class="nav-link">My Orders</a>
            </div>
        </div>
    </div>
</nav>


<!-- Main Content -->
<div class="content-wrapper">

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-logo-side">
            <div class="mega-logo">
                @if($store->logo_url)
                <img src="{{ $store->logo_url }}" alt="{{ $store->name }}">
                @else
                <div class="mega-logo-text">{{ substr($store->name, 0, 1) }}</div>
                @endif
            </div>
        </div>

        <div class="hero-content-side">
            <h1 class="hero-title">{{ $store->name }}</h1>
            <p class="hero-subtitle">
                @if($store->tagline)
                {{ $store->tagline }}
                @else
                {{ $store->description }}
                @endif
            </p>
        </div>
    </div>


    <!-- Compact Banner -->
    @if($store->about_banner_img)
    <div class="compact-banner">
        <img src="{{ $store->about_banner_img }}" alt="{{ $store->name }} Banner">
        <div class="banner-gradient">

        </div>
    </div>
    @endif

    <!-- Cards Container -->
    <div class="cards-container">

        @if($store->mission_statement)
        <div class="modern-card">
            <div class="card-header">
                <div class="card-emoji"><i class="fas fa-bullseye"></i></div>
                <h3 class="card-title-modern">Our Mission</h3>
            </div>
            <p class="card-text">{{ $store->mission_statement }}</p>
        </div>
        @endif

        <div class="modern-card">
            <div class="card-header">
                <div class="card-emoji"><i class="fas fa-book-open"></i></div>
                <h3 class="card-title-modern">Our Story</h3>
            </div>
            <div class="card-text">
                @if($store->about_content)
                {!! nl2br(e($store->about_content)) !!}
                @else
                {{ $store->description }}
                @endif
            </div>
        </div>

    </div>


    <!-- Contact Hub -->
    <div class="contact-hub">
        <h2 class="contact-hub-title">Let's Connect</h2>

        <div class="contact-grid">
            @if($store->phone)
            <div class="contact-item">
                <div class="contact-circle">
                    <i class="fas fa-phone"></i>
                </div>
                <div class="contact-label">
                    <div><strong>Call Us</strong></div>
                    <a href="tel:{{ $store->phone }}">{{ $store->phone }}</a>
                </div>
            </div>
            @endif

            @if($store->email)
            <div class="contact-item">
                <div class="contact-circle">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="contact-label">
                    <div><strong>Email Us</strong></div>
                    <a href="mailto:{{ $store->email }}">{{ $store->email }}</a>
                </div>
            </div>
            @endif

            @if($store->address)
            <div class="contact-item">
                <div class="contact-circle">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="contact-label">
                    <div><strong>Visit Us</strong></div>
                    <span>{{ $store->address }}</span>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Social Media -->
    <div class="social-links flex items-center justify-center gap-4 mt-4">
        @if($store->facebook)
        <a href="{{ $store->facebook }}" class="social-icon facebook" target="_blank" title="Facebook">
            <i class="fab fa-facebook-f"></i>
        </a>
        @endif

        @if($store->instagram)
        <a href="{{ $store->instagram }}" class="social-icon instagram" target="_blank" title="Instagram">
            <i class="fab fa-instagram"></i>
        </a>
        @endif

        @if($store->whatsapp)
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $store->whatsapp) }}" class="social-icon whatsapp" target="_blank" title="WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
        @endif
    </div>


</div>

<!-- Back Button -->
<a href="{{ route('store.show', $store->id) }}" class="back-btn" title="Back to Store">
    <i class="fas fa-arrow-left"></i>
</a>

@endsection