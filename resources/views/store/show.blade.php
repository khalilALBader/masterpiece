<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Store - MARKETPLACE</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gold: #D4AF37;
            --rich-gold: #FFD700;
            --deep-gold: #B8860B;
            --pure-white: #FFFFFF;
            --soft-white: #FAFAFA;
            --off-white: #F5F5F5;
            --light-gold: #FFF9E6;
            --glass-white: rgba(255, 255, 255, 0.3);
            --glass-gold: rgba(212, 175, 55, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, var(--off-white) 0%, var(--pure-white) 50%, var(--light-gold) 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            color: #333;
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
            opacity: 0.15;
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
            background: linear-gradient(45deg, var(--pure-white), var(--soft-white));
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
            0% { transform: translateY(100vh) rotate(0deg); }
            100% { transform: translateY(-100px) rotate(360deg); }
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

        /* Store Hero Section */
        .store-hero {
            margin-top: 80px;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }

        .bg-element {
            position: absolute;
            background: linear-gradient(45deg, var(--primary-gold), var(--rich-gold));
            opacity: 0.1;
            border-radius: 50%;
            animation: pulse-glow 4s ease-in-out infinite alternate;
        }

        .element-1 {
            width: 300px;
            height: 300px;
            top: 10%;
            left: -150px;
            animation-delay: 0s;
        }

        .element-2 {
            width: 400px;
            height: 400px;
            bottom: 10%;
            right: -200px;
            animation-delay: 2s;
        }

        @keyframes pulse-glow {
            0% { 
                transform: scale(1);
                opacity: 0.1;
            }
            100% { 
                transform: scale(1.2);
                opacity: 0.2;
            }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .store-info {
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(25px);
            border: 2px solid var(--primary-gold);
            border-radius: 35px;
            padding: 80px 60px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(212, 175, 55, 0.1);
        }

        .store-info::before {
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
            0%, 100% { transform: translateX(-100%); }
            50% { transform: translateX(100%); }
        }

        .animate-in {
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .store-title {
            font-size: 4.5rem;
            font-weight: 300;
            background: linear-gradient(45deg, #555, var(--primary-gold));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 30px;
            letter-spacing: 3px;
            text-transform: lowercase;
            position: relative;
        }

        .store-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-gold), var(--rich-gold));
            border-radius: 2px;
        }

        .store-description {
            font-size: 1.3rem;
            color: #555;
            line-height: 1.8;
            font-weight: 300;
            margin-bottom: 50px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .store-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-gold) 0%, var(--rich-gold) 100%);
            color: var(--pure-white);
            padding: 18px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            font-size: 1.1rem;
            border: 2px solid transparent;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(212, 175, 55, 0.2);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--rich-gold) 0%, var(--deep-gold) 100%);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(212, 175, 55, 0.4);
            border-color: var(--rich-gold);
        }

        /* Cart Container */
        .cart-container {
            position: relative;
        }

        .cart-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--glass-gold);
            backdrop-filter: blur(15px);
            border: 2px solid var(--primary-gold);
            padding: 18px 30px;
            border-radius: 30px;
            text-decoration: none;
            color: #555;
            font-weight: 500;
            transition: all 0.4s ease;
            position: relative;
        }

        .cart-btn:hover {
            background: linear-gradient(135deg, var(--primary-gold) 0%, var(--rich-gold) 100%);
            color: var(--pure-white);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(212, 175, 55, 0.2);
        }

        .cart-icon {
            position: relative;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--rich-gold);
            color: var(--pure-white);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Cart Dropdown */
        .cart-dropdown {
            position: absolute;
            top: 120%;
            right: 0;
            width: 350px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(25px);
            border: 2px solid var(--primary-gold);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-20px);
            transition: all 0.4s ease;
            z-index: 1000;
        }

        .cart-container:hover .cart-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .cart-dropdown-header {
            padding: 20px;
            border-bottom: 1px solid var(--primary-gold);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-dropdown-title {
            font-weight: 600;
            color: #333;
        }

        .cart-dropdown-count {
            color: var(--primary-gold);
            font-size: 0.9rem;
        }

        .cart-items {
            max-height: 300px;
            overflow-y: auto;
            padding: 15px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-radius: 15px;
            background: var(--glass-gold);
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            background: rgba(212, 175, 55, 0.15);
            transform: translateX(5px);
        }

        .cart-item-image {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid var(--primary-gold);
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-details {
            flex: 1;
        }

        .cart-item-name {
            font-size: 0.9rem;
            font-weight: 500;
            color: #333;
            margin-bottom: 5px;
        }

        .cart-item-price {
            font-size: 0.8rem;
            color: var(--primary-gold);
        }

        .cart-item-remove {
            cursor: pointer;
            color: #888;
            padding: 8px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .cart-item-remove:hover {
            background: rgba(255, 0, 0, 0.1);
            color: #ff6b6b;
        }

        .cart-empty-message {
            text-align: center;
            color: #888;
            padding: 40px 20px;
            font-style: italic;
        }

        .cart-dropdown-footer {
            padding: 20px;
            border-top: 1px solid var(--primary-gold);
        }

        .cart-dropdown-total {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-weight: 600;
            color: #333;
        }

        .checkout-btn {
            width: 100%;
            background: linear-gradient(135deg, var(--primary-gold) 0%, var(--rich-gold) 100%);
            color: var(--pure-white);
            padding: 15px;
            border-radius: 15px;
            text-decoration: none;
            text-align: center;
            font-weight: 500;
            transition: all 0.3s ease;
            display: block;
        }

        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(212, 175, 55, 0.3);
        }

        /* Products Section */
        .products-section {
            padding: 100px 0;
            position: relative;
            z-index: 1;
        }

        .alert-success {
            background: linear-gradient(135deg, var(--primary-gold) 0%, var(--rich-gold) 100%);
            color: var(--pure-white);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 40px;
            text-align: center;
            font-weight: 500;
            animation: slideInDown 0.5s ease-out;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .products-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-title {
            font-size: 3.5rem;
            font-weight: 300;
            background: linear-gradient(45deg, #555, var(--primary-gold));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 2px;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-gold), var(--rich-gold));
            border-radius: 2px;
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(25px);
            border: 2px solid var(--primary-gold);
            border-radius: 25px;
            overflow: hidden;
            transition: all 0.6s cubic-bezier(0.23, 1, 0.320, 1);
            position: relative;
            animation: fadeInUp 0.8s ease-out;
            animation-delay: calc(var(--index) * 0.1s);
            animation-fill-mode: both;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .product-card::before {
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

        .product-card:hover::before {
            transform: scaleX(1);
        }

        .product-card:hover {
            transform: translateY(-20px);
            box-shadow: 
                0 40px 80px rgba(212, 175, 55, 0.2),
                0 0 40px rgba(212, 175, 55, 0.1);
            border-color: var(--rich-gold);
            background: rgba(255, 255, 255, 1);
        }

        .product-image {
            height: 250px;
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
            filter: brightness(0.95) contrast(1.05);
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
            filter: brightness(1) contrast(1.1);
        }

        .product-details {
            padding: 30px;
        }

        .product-name {
            font-size: 1.5rem;
            font-weight: 500;
            color: #333;
            margin-bottom: 15px;
            background: linear-gradient(45deg, #555, var(--primary-gold));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .product-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 25px;
            font-size: 0.95rem;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-price {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--rich-gold);
            text-shadow: 0 0 10px rgba(212, 175, 55, 0.1);
        }

        .add-to-cart {
            background: linear-gradient(135deg, var(--primary-gold) 0%, var(--rich-gold) 100%);
            color: var(--pure-white);
            border: none;
            padding: 12px 25px;
            border-radius: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.2);
        }

        .add-to-cart::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s ease;
        }

        .add-to-cart:hover::before {
            left: 100%;
        }

        .add-to-cart:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(212, 175, 55, 0.3);
            background: linear-gradient(135deg, var(--rich-gold) 0%, var(--deep-gold) 100%);
        }

        .checkmark {
            display: none;
        }

        .add-to-cart.added .cart-icon,
        .add-to-cart.added .add-text {
            display: none;
        }

        .add-to-cart.added .checkmark {
            display: block;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 100px 20px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(25px);
            border: 2px solid var(--primary-gold);
            border-radius: 25px;
            margin: 60px 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .empty-icon {
            margin-bottom: 30px;
            color: var(--primary-gold);
            opacity: 0.8;
        }

        .empty-text {
            font-size: 1.2rem;
            color: #666;
            font-weight: 300;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .store-title {
                font-size: 3.5rem;
            }
            
            .store-info {
                padding: 60px 40px;
            }
            
            .products-grid {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 30px;
            }
        }

        @media (max-width: 768px) {
            .navbar-links {
                gap: 20px;
            }
            
            .nav-link {
                font-size: 0.9rem;
                padding: 6px 12px;
            }
            
            .store-title {
                font-size: 2.8rem;
            }
            
            .store-info {
                padding: 40px 30px;
                margin: 0 20px;
            }
            
            .store-actions {
                flex-direction: column;
                gap: 20px;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            
            .cart-dropdown {
                width: 300px;
                right: -50px;
            }
            
            .section-title {
                font-size: 2.8rem;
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
            
            .store-title {
                font-size: 2.2rem;
            }
            
            .store-description {
                font-size: 1.1rem;
            }
            
            .store-info {
                padding: 30px 20px;
            }
            
            .section-title {
                font-size: 2.2rem;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .cart-dropdown {
                width: 280px;
                right: -80px;
            }
        }
    </style>
</head>
<body>
    <!-- Floating Geometric Shapes -->
    <div class="floating-shapes">
        <div class="shape shape-circle" style="top: 20%; left: 10%; animation-delay: 0s;"></div>
        <div class="shape shape-square" style="top: 60%; left: 80%; animation-delay: 5s;"></div>
        <div class="shape shape-triangle" style="top: 40%; left: 15%; animation-delay: 10s;"></div>
        <div class="shape shape-circle" style="top: 80%; left: 70%; animation-delay: 3s;"></div>
        <div class="shape shape-square" style="top: 10%; left: 60%; animation-delay: 8s;"></div>
    </div>

    <!-- White & Gold Animated Navbar -->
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

    <!-- Store Showcase with Animated Elements -->
    <section class="store-hero">
        <div class="bg-element element-1"></div>
        <div class="bg-element element-2"></div>
        <div class="container hero-content">
            <div class="store-info animate-in">
                <h1 class="store-title">{{ $store->name }}</h1>
                <p class="store-description">{{ $store->description }}</p>
                <div class="store-actions">
                    <a href="{{ route('home') }}" class="btn-primary">Continue Shopping</a>
                    <div class="cart-container">
                        <a href="{{ route('cart.view') }}" class="cart-btn">
                            <span class="cart-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                                <span class="cart-count" id="cart-count">{{ session()->has('cart') ? count(session()->get('cart')) : 0 }}</span>
                            </span>
                            <span>View Cart</span>
                        </a>

                        <!-- Cart Dropdown Preview -->
                        <div class="cart-dropdown">
                            <div class="cart-dropdown-header">
                                <span class="cart-dropdown-title">Your Cart</span>
                                <span class="cart-dropdown-count" id="cart-dropdown-count">{{ session()->has('cart') ? count(session()->get('cart')) : 0 }} items</span>
                            </div>
                            <div class="cart-items" id="cart-dropdown-items">
                                @if(session()->has('cart') && count(session()->get('cart')) > 0)
                                @foreach(session()->get('cart') as $id => $details)
                                <div class="cart-item" data-id="{{ $id }}">
                                    <div class="cart-item-image">
                                        @php
                                        // Determine the image path
                                        $imagePath = isset($details['image']) && !empty($details['image'])
                                        ? asset($details['image'])
                                        : asset('images/product-placeholder.jpg');
                                        @endphp

                                        <img src="{{ $imagePath }}" alt="{{ $details['name'] ?? 'Product Image' }}" class="img-fluid">
                                    </div>

                                    <div class="cart-item-details">
                                        <div class="cart-item-name">{{ $details['name'] }}</div>
                                        <div class="cart-item-price">${{ number_format($details['price'], 2) }} x {{ $details['quantity'] }}</div>
                                    </div>
                                    <div class="cart-item-remove" data-id="{{ $id }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                </div>
                                @endforeach
                                @else
                                <div class="cart-empty-message">Your cart is empty</div>
                                @endif
                            </div>
                            <div class="cart-dropdown-footer">
                                <div class="cart-dropdown-total">
                                    <span>Total:</span>
                                    <span id="cart-dropdown-total">
                                        ${{ session()->has('cart') ? number_format(array_sum(array_map(function($item) {
                                            return $item['price'] * $item['quantity'];
                                        }, session()->get('cart'))), 2) : '0.00' }}
                                    </span>
                                </div>
                                <a href="{{ route('cart.view') }}" class="checkout-btn">Checkout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section">
        <div class="container">
            @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
            @endif

            <div class="products-header">
                <h2 class="section-title">Available Products</h2>
            </div>

            @if($store->products->count() > 0)
            <div class="products-grid">
                @foreach($store->products as $index => $product)
                <div class="product-card" style="--index: {{ $index }}">
                    <div class="product-image">
                        @if (!empty($product->image_url) && file_exists(public_path($product->image_url)))
                        <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                        <img src="{{ asset('images/product-placeholder.jpg') }}" alt="Placeholder" loading="lazy">
                        @endif
                    </div>

                    <div class="product-details">
                        <h3 class="product-name">{{ $product->name }}</h3>
                        <p class="product-description">{{ \Illuminate\Support\Str::limit($product->description, 100) }}</p>
                        <div class="product-footer">
                            <span class="product-price">${{ number_format($product->price, 2) }}</span>
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="add-to-cart-form">
                                @csrf
                                <button type="submit" class="add-to-cart" data-product-id="{{ $product->id }}">
                                    <svg class="cart-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                        <line x1="3" y1="6" x2="21" y2="6"></line>
                                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                                    </svg>
                                    <span class="add-text">Add to Cart</span>
                                    <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 6L9 17l-5-5"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-state">
                <div class="empty-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                </div>
                <p class="empty-text">This store has no products yet.</p>
            </div>
            @endif
        </div>
    </section>