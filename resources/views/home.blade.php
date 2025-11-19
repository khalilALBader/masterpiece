<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجري الإلكتروني</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');

        :root {
            --gold-primary: #FFD700;
            --gold-secondary: #FFA500;
            --gold-dark: #B8860B;
            --gold-gradient: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            --shadow-gold: 0 10px 30px rgba(255, 215, 0, 0.2);
        }

        body {
            font-family: 'Tajawal', Arial, sans-serif;
            background: linear-gradient(135deg, #FFFEF7 0%, #FFF8E1 100%);
            color: #2C2C2C;
            scroll-behavior: smooth;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 215, 0, 0.2);
            box-shadow: var(--shadow-gold);
        }

        .gold-gradient {
            background: var(--gold-gradient);
        }

        .product-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--gold-gradient);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }

        .product-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: var(--gold-primary);
            box-shadow: var(--shadow-gold);
        }

        .store-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
            border: 2px solid rgba(255, 215, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .store-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent, rgba(255, 215, 0, 0.1), transparent);
            animation: rotate 4s linear infinite;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .store-card:hover::after {
            opacity: 1;
        }

        .store-card:hover {
            transform: translateY(-8px);
            border-color: var(--gold-primary);
            box-shadow: var(--shadow-gold);
        }

        @keyframes rotate {
            100% {
                transform: rotate(1turn);
            }
        }

        .btn-gold {
            background: var(--gold-gradient);
            color: white;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-gold::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn-gold:hover::before {
            left: 100%;
        }

        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
        }

        .btn-outline-gold {
            border: 2px solid var(--gold-primary);
            color: var(--gold-dark);
            background: white;
            transition: all 0.3s ease;
        }

        .btn-outline-gold:hover {
            background: var(--gold-gradient);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-gold);
        }

        .section-title {
            position: relative;
            display: inline-block;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-title::after {
            content: '';
            position: absolute;
            width: 60%;
            height: 4px;
            bottom: -12px;
            right: 0;
            background: var(--gold-gradient);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.5s ease;
            border-radius: 2px;
        }

        .section-title:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: -4px;
            right: 0;
            background: var(--gold-gradient);
            transition: width 0.4s ease;
            border-radius: 2px;
        }

        .nav-link:hover {
            color: var(--gold-dark) !important;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .loading-dot {
            animation: loading-dot 1.4s infinite ease-in-out both;
        }

        .loading-dot:nth-child(1) {
            animation-delay: -0.32s;
        }

        .loading-dot:nth-child(2) {
            animation-delay: -0.16s;
        }

        @keyframes loading-dot {

            0%,
            80%,
            100% {
                transform: scale(0);
            }

            40% {
                transform: scale(1);
            }
        }

        .parallax-bg {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .feature-card {
            transition: all 0.4s ease;
            border: 2px solid rgba(255, 215, 0, 0.2);
            background: white;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .feature-card:hover::before {
            left: 100%;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: var(--gold-primary);
            box-shadow: var(--shadow-gold);
        }

        .hero-overlay {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.6) 0%, rgba(184, 134, 11, 0.3) 100%);
        }

        .cart-badge {
            background: var(--gold-gradient);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .scroll-top-btn {
            background: var(--gold-gradient);
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
        }

        .scroll-top-btn.active {
            opacity: 1;
            visibility: visible;
        }

        .scroll-top-btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-gold);
        }

        .price-tag {
            background: var(--gold-gradient);
            color: white;
            font-weight: bold;
        }

        .newsletter-bg {
            background: linear-gradient(135deg, #2C2C2C 0%, #1A1A1A 100%);
        }
    </style>
</head>

<body>
    <!-- Loading Screen -->
    <div id="loading-screen" class="fixed inset-0 z-50 flex items-center justify-center bg-gradient-to-br from-yellow-400 to-yellow-600">
        <div class="text-center">
            <div class="flex justify-center mb-6">
                <div class="loading-dot w-5 h-5 bg-white rounded-full mx-2"></div>
                <div class="loading-dot w-5 h-5 bg-white rounded-full mx-2"></div>
                <div class="loading-dot w-5 h-5 bg-white rounded-full mx-2"></div>
            </div>
            <p class="text-white text-2xl font-bold animate__animated animate__fadeIn">جاري تحميل المتجر الذهبي...</p>
        </div>
    </div>

    <!-- Header -->
    <header id="main-header" class="glass-card w-full z-40 py-5 shadow-lg fixed top-0 transition-transform duration-300">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <a href="#" class="text-3xl font-bold text-yellow-600 flex items-center floating-animation">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mr-3" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L15.09 8.26L22 9L17 14L18.18 21L12 17.77L5.82 21L7 14L2 9L8.91 8.26L12 2Z" />
                </svg>
                متجري
            </a>

            <nav class="hidden md:flex items-center space-x-10 space-x-reverse">
                <a href="#" class="nav-link text-gray-700 hover:text-yellow-600 font-medium text-lg">الرئيسية</a>
                <a href="#stores" class="nav-link text-gray-700 hover:text-yellow-600 font-medium text-lg">المتاجر</a>
                <a href="#products" class="nav-link text-gray-700 hover:text-yellow-600 font-medium text-lg">المنتجات</a>
                
            </nav>

            <div class="flex items-center space-x-6 space-x-reverse">
                <a href="{{ route('cart.view') }}" class="relative p-3 text-gray-700 hover:text-yellow-600 transition-all duration-300 hover:scale-110">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span id="cart-counter" class="cart-badge absolute -top-2 -right-2 text-white text-xs rounded-full h-6 w-6 flex items-center justify-center animate__animated animate__bounceIn font-bold bg-yellow-600">0</span>
                </a>

                @auth
                <a href="{{ route('orders.index') }}" class="p-3 text-gray-700 hover:text-yellow-600 transition-all duration-300 hover:scale-110">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </a>
                @else
                <a href="{{ route('login') }}" class="btn-gold px-8 py-3 rounded-full text-sm font-bold shadow-lg">
                    تسجيل الدخول
                </a>
                @endauth

                <button id="mobile-menu-button" class="md:hidden text-gray-700 focus:outline-none hover:text-yellow-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="logout-section">
                    <ul class="nav">
                        <li class="nav-item logout-item">
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i>
                                <p>Logout</p>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden glass-card py-6 px-6 shadow-2xl absolute w-full left-0 z-30 mt-2">
            <div class="flex flex-col space-y-5">
                <a href="#" class="text-gray-700 hover:text-yellow-600 font-medium text-lg">الرئيسية</a>
                <a href="#stores" class="text-gray-700 hover:text-yellow-600 font-medium text-lg">المتاجر</a>
                <a href="#products" class="text-gray-700 hover:text-yellow-600 font-medium text-lg">المنتجات</a>
                <a href="#contact" class="text-gray-700 hover:text-yellow-600 font-medium text-lg">تواصل معنا</a>
                <div class="pt-5 border-t border-yellow-200">
                    @auth
                    <a href="{{ route('orders.index') }}" class="block text-gray-700 hover:text-yellow-600 mb-4 font-medium text-lg">طلباتي</a>
                    @else
                    <a href="{{ route('login') }}" class="btn-gold px-8 py-3 rounded-full text-sm font-bold inline-block text-center shadow-lg">
                        تسجيل الدخول
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <div class="hero-overlay absolute inset-0 z-10"></div>
        <div class="parallax-bg absolute inset-0" style="background-image: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')"></div>

        <div class="container mx-auto px-6 relative z-20 text-center">
            <h1 class="text-6xl md:text-7xl font-bold text-white mb-8 animate__animated animate__fadeInDown">
                اكتشف التميز
            </h1>
            <p class="text-2xl md:text-3xl text-yellow-200 mb-10 max-w-3xl mx-auto animate__animated animate__fadeIn animate__delay-1s font-medium">
                منتجات فاخرة بجودة استثنائية وأسعار لا تُقاوم
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-6 animate__animated animate__fadeInUp animate__delay-1s">
                <a href="#products" class="btn-gold px-10 py-4 rounded-full text-xl font-bold shadow-2xl">
                    تصفح المنتجات
                </a>
                <a href="#stores" class="btn-outline-gold px-10 py-4 rounded-full text-xl font-bold shadow-2xl">
                    استكشف المتاجر
                </a>
            </div>
        </div>

        <div class="absolute bottom-12 left-0 right-0 text-center z-20 animate-bounce">
            <a href="#stores" class="inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-yellow-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
            </a>
        </div>
    </section>

    <!-- Stores Section -->
    <section id="stores" class="py-24 bg-gradient-to-b from-white to-yellow-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="section-title text-4xl md:text-5xl font-bold inline-block mb-4">متاجرنا المميزة</h2>
                <p class="text-gray-600 text-xl mt-6 max-w-3xl mx-auto font-medium">اكتشف أفضل المتاجر التي تقدم منتجات عالية الجودة مع ضمان التميز والأناقة</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($stores as $store)
                @if($store->seller)
                <div class="store-card rounded-2xl overflow-hidden shadow-lg animate__animated animate__fadeIn relative z-10" style="animation-delay: {{ $loop->index * 0.15 }}s">
                    <div class="relative h-72 overflow-hidden">
                        @if($store->logo_url)
                        <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="w-full h-full object-cover transition-transform duration-700 hover:scale-110">
                        @else
                        <div class="w-full h-full bg-gradient-to-br from-yellow-100 to-yellow-200 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-yellow-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L15.09 8.26L22 9L17 14L18.18 21L12 17.77L5.82 21L7 14L2 9L8.91 8.26L12 2Z" />
                            </svg>
                        </div>
                        @endif
                        <div class="absolute top-5 left-5">
                            <span class="gold-gradient text-white text-sm py-2 px-4 rounded-full shadow-lg font-bold">⭐ مميز</span>
                        </div>
                    </div>
                    <div class="p-8 relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $store->name }}</h3>
                                <p class="text-gray-600 text-base">{{ Str::limit($store->description, 80) }}</p>
                            </div>
                            <span class="bg-yellow-100 text-yellow-800 text-sm py-2 px-3 rounded-full font-bold">{{ $store->products->count() }} منتج</span>
                        </div>
                        <a href="{{ route('store.show', $store->id) }}" class="mt-6 btn-gold w-full text-center py-3 rounded-xl font-bold text-lg shadow-lg block">
                            زيارة المتجر
                        </a>
                    </div>
                </div>
                @endif
                @endforeach
            </div>


        </div>
    </section>

    <!-- Featured Products -->
    <section id="products" class="py-24 bg-gradient-to-b from-yellow-50 to-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-20">
                <h2 class="section-title text-4xl md:text-5xl font-bold inline-block mb-4">أحدث المنتجات</h2>
                <p class="text-gray-600 text-xl mt-6 max-w-3xl mx-auto font-medium">اكتشف أحدث المنتجات المضافة إلى متجري مع ضمان الجودة والأناقة</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($featuredProducts as $product)
                <div class="product-card rounded-2xl overflow-hidden shadow-lg relative animate__animated animate__fadeIn" style="animation-delay: {{ $loop->index * 0.1 }}s">
                    <div class="relative overflow-hidden h-56">
                        @if($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-700">
                        @else
                        <div class="w-full h-full bg-gradient-to-br from-yellow-100 to-yellow-200 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        @endif
                        <div class="absolute top-4 left-4">
                            <span class="gold-gradient text-white text-xs py-1 px-3 rounded-full font-bold">🔥 جديد</span>
                        </div>
                        <div class="absolute top-4 right-4">
                            <span class="price-tag py-2 px-3 rounded-full text-sm">{{ number_format($product->price, 2) }} ر.س</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-600 text-sm mb-5">{{ Str::limit($product->description, 60) }}</p>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="product-form">
                            @csrf
                            <button type="submit" class="w-full btn-gold py-3 rounded-xl font-bold text-lg shadow-lg flex items-center justify-center add-to-cart-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                أضف إلى السلة
                            </button>
                        </form>
                    </div>


                </div>
                @endforeach
            </div>




        </div>
    </section>




    <!-- Scroll to Top Button -->
    <button id="scroll-top-btn" class="scroll-top-btn fixed bottom-8 left-8 bg-black text-white p-3 rounded-full shadow-lg z-40">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
        </svg>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize cart count from the element's value or start from 0
            let cartCount = parseInt(document.getElementById('cart-counter')?.textContent) || 0;
            const cartCounterElement = document.getElementById('cart-counter');

            // Update cart counter display with animation
            function updateCartCounter() {
                if (cartCounterElement) {
                    cartCounterElement.textContent = cartCount;
                    // Add animation
                    cartCounterElement.classList.add('animate__animated', 'animate__bounceIn');
                    setTimeout(() => {
                        cartCounterElement.classList.remove('animate__animated', 'animate__bounceIn');
                    }, 1000);
                }
            }

            // Initialize counter on load
            updateCartCounter();

            // Simulate loading screen
            setTimeout(function() {
                const loadingScreen = document.getElementById('loading-screen');
                if (loadingScreen) {
                    loadingScreen.classList.add('animate__animated', 'animate__fadeOut');
                    setTimeout(function() {
                        loadingScreen.style.display = 'none';
                        initAnimations();
                    }, 500);
                }
            }, 1500);

            // Mobile menu toggle
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                    mobileMenu.classList.toggle('animate__animated', 'animate__fadeInDown');
                });

                // Close mobile menu when clicking on a link
                const mobileMenuLinks = mobileMenu.querySelectorAll('a');
                mobileMenuLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        mobileMenu.classList.add('hidden');
                    });
                });
            }

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();

                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;

                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Scroll-to-top button
            const scrollTopBtn = document.getElementById('scroll-top-btn');
            if (scrollTopBtn) {
                window.addEventListener('scroll', function() {
                    if (window.pageYOffset > 300) {
                        scrollTopBtn.classList.add('active');
                    } else {
                        scrollTopBtn.classList.remove('active');
                    }
                });

                scrollTopBtn.addEventListener('click', function() {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            // Header scroll effect
            const header = document.getElementById('main-header');
            if (header) {
                let lastScroll = 0;
                window.addEventListener('scroll', function() {
                    const currentScroll = window.pageYOffset;

                    if (currentScroll <= 0) {
                        header.classList.remove('shadow-sm');
                        return;
                    }

                    if (currentScroll > lastScroll) {
                        // Scrolling down
                        header.classList.add('-translate-y-full', 'shadow-sm');
                    } else {
                        // Scrolling up
                        header.classList.remove('-translate-y-full');
                    }

                    lastScroll = currentScroll;
                });
            }

            // Initialize animations on scroll
            function initAnimations() {
                const animateElements = document.querySelectorAll('.animate__animated');

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const animation = entry.target.getAttribute('data-animation') || 'animate__fadeInUp';
                            entry.target.classList.add(animation);
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.1
                });

                animateElements.forEach(element => {
                    observer.observe(element);
                });
            }

            // Product card hover effect enhancement
            const productCards = document.querySelectorAll('.product-card');
            productCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    const img = this.querySelector('img');
                    if (img) {
                        img.style.transform = 'scale(1.1)';
                    }
                });

                card.addEventListener('mouseleave', function() {
                    const img = this.querySelector('img');
                    if (img) {
                        img.style.transform = 'scale(1)';
                    }
                });
            });

            // Enhanced Add to cart functionality
            const addToCartForms = document.querySelectorAll('form[action*="cart.add"]');
            addToCartForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const button = this.querySelector('button');
                    if (!button) return;

                    // Show loading state
                    button.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 animate-spin mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    جاري الإضافة...
                `;
                    button.disabled = true;

                    // Submit form data via AJAX
                    fetch(this.action, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                                'X-CSRF-TOKEN': this.querySelector('input[name="_token"]').value,
                                'Accept': 'application/json'
                            },
                            body: new URLSearchParams(new FormData(this))
                        })
                        .then(response => {
                            if (!response.ok) throw new Error('Network response was not ok');
                            return response.json();
                        })
                        .then(data => {
                            // Update cart count from server response if available
                            if (data && data.cart_count !== undefined) {
                                cartCount = data.cart_count;
                            } else {
                                cartCount++;
                            }
                            updateCartCounter();

                            // Show success state
                            button.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        تمت الإضافة
                    `;

                            // Reset button after delay
                            setTimeout(() => {
                                button.innerHTML = `
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            أضف إلى السلة
                        `;
                                button.disabled = false;
                            }, 1500);
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            button.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        فشلت العملية
                    `;
                            setTimeout(() => {
                                button.innerHTML = `
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            أضف إلى السلة
                        `;
                                button.disabled = false;
                            }, 1500);
                        });
                });
            });
        });
    </script>
</body>

</html>