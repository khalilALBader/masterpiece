@extends('layouts.app')

@section('content')
<style>
    /* Import font */
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap');

    /* Color Variables - Matching About Page */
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
        --glass-white: rgba(255, 255, 255, 0.3);
            --glass-gold: rgba(212, 175, 55, 0.2);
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
    /* Page Header */
    .page-header {
        padding: 120px 0 60px;
        text-align: center;
        position: relative;
    }

    .page-title {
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

    .page-title::after {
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

    /* Cart Card */
    .cart-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(25px);
        border: 2px solid var(--primary-gold);
        border-radius: 25px;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        opacity: 0;
        transform: translateY(20px);
        animation: fadeInUp 0.8s ease forwards;
    }

    .cart-card::before {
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

    /* Table Styles */
    .cart-table {
        margin-bottom: 0;
    }

    .cart-table th {
        border-top: none;
        border-bottom: 2px solid var(--primary-gold);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
        padding: 20px;
        color: var(--deep-gray);
        background: rgba(212, 175, 55, 0.05);
    }

    .cart-table td {
        vertical-align: middle;
        padding: 20px;
        border-bottom: 1px solid var(--light-gray);
        color: var(--dark-gray);
    }

    .cart-table tbody tr {
        transition: all 0.3s ease;
        opacity: 0;
        animation: fadeInUp 0.5s ease forwards;
    }

    .cart-table tbody tr:hover {
        background: rgba(212, 175, 55, 0.02);
        transform: translateX(5px);
    }

    .cart-table tfoot tr td {
        border-top: 2px solid var(--primary-gold);
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--deep-gray);
        background: rgba(212, 175, 55, 0.05);
    }

    /* Form Controls */
    .qty-input {
        width: 60px;
        border: 2px solid var(--primary-gold);
        border-radius: 10px;
        padding: 8px 10px;
        text-align: center;
        transition: all 0.3s ease;
        background: var(--pure-white);
        color: var(--deep-gray);
    }

    .qty-input:focus {
        border-color: var(--rich-gold);
        outline: none;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
        background: var(--soft-white);
    }

    /* Buttons */
    .btn {
        padding: 12px 24px;
        border-radius: 25px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
        position: relative;
        overflow: hidden;
        border: none;
        text-decoration: none;
        display: inline-block;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.2);
        transition: all 0.4s ease;
    }

    .btn:hover::before {
        left: 100%;
    }

    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .btn-update {
        background: linear-gradient(135deg, var(--primary-gold), var(--rich-gold));
        color: var(--pure-white);
        padding: 8px 16px;
        font-size: 0.85rem;
        border: 2px solid transparent;
    }

    .btn-update:hover {
        background: linear-gradient(135deg, var(--rich-gold), var(--deep-gold));
        color: var(--pure-white);
        border-color: var(--deep-gold);
    }

    .btn-remove {
        background: rgba(255, 255, 255, 0.9);
        color: #d9534f;
        padding: 8px 16px;
        font-size: 0.85rem;
        border: 2px solid #d9534f;
    }

    .btn-remove:hover {
        background: #d9534f;
        color: var(--pure-white);
        border-color: #d9534f;
        transform: translateY(-2px) scale(1.05);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.9);
        color: var(--deep-gray);
        border: 2px solid var(--primary-gold);
        backdrop-filter: blur(10px);
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, var(--primary-gold), var(--rich-gold));
        color: var(--pure-white);
        border-color: var(--rich-gold);
    }

    .btn-checkout {
        background: linear-gradient(135deg, var(--primary-gold), var(--rich-gold));
        color: var(--pure-white);
        padding: 15px 40px;
        font-size: 1.1rem;
        border: 2px solid transparent;
        box-shadow: 0 15px 30px rgba(212, 175, 55, 0.3);
    }

    .btn-checkout:hover {
        background: linear-gradient(135deg, var(--rich-gold), var(--deep-gold));
        color: var(--pure-white);
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(212, 175, 55, 0.4);
    }

    /* Alert Styles */
    .alert {
        border-radius: 15px;
        border: none;
        padding: 20px 25px;
        margin-bottom: 30px;
        opacity: 0;
        animation: fadeInUp 0.5s ease forwards;
        backdrop-filter: blur(10px);
    }

    .alert-success {
        background: rgba(212, 175, 55, 0.1);
        color: var(--deep-gray);
        border: 2px solid var(--primary-gold);
        border-left: 6px solid var(--rich-gold);
    }

    .alert-danger {
        background: rgba(213, 0, 0, 0.1);
        color: #d50000;
        border: 2px solid #d50000;
        border-left: 6px solid #d50000;
    }

    .alert-info {
        background: rgba(212, 175, 55, 0.1);
        color: var(--deep-gray);
        border: 2px solid var(--primary-gold);
        border-left: 6px solid var(--primary-gold);
    }

    /* Empty cart state */
    .empty-cart {
        text-align: center;
        padding: 80px 20px;
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(25px);
        border: 2px solid var(--primary-gold);
        border-radius: 35px;
        margin: 40px 0;
        position: relative;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    }

    .empty-cart::after {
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

    .empty-cart-icon {
        font-size: 5rem;
        margin-bottom: 30px;
        color: var(--primary-gold);
        opacity: 0.7;
    }

    .empty-cart h2 {
        font-size: 2.5rem;
        font-weight: 300;
        background: linear-gradient(45deg, var(--deep-gray), var(--primary-gold));
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 20px;
        letter-spacing: 2px;
    }

    .empty-cart-text {
        font-size: 1.2rem;
        margin-bottom: 40px;
        color: var(--dark-gray);
        font-weight: 300;
    }

    /* Footer buttons */
    .cart-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 40px;
        opacity: 0;
        animation: fadeInUp 0.8s ease forwards;
        animation-delay: 0.3s;
        gap: 20px;
    }

    /* Product Image Styles */
    .product-image {
        width: 80px;
        height: 80px;
        border-radius: 15px;
        object-fit: cover;
        margin-right: 20px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        transition: all 0.4s ease;
        border: 2px solid var(--primary-gold);
    }

    .product-image:hover {
        transform: scale(1.1) rotate(2deg);
        box-shadow: 0 15px 30px rgba(212, 175, 55, 0.2);
        border-color: var(--rich-gold);
    }

    .product-info {
        display: flex;
        align-items: center;
    }

    .product-details {
        flex: 1;
    }

    .product-name {
        font-weight: 600;
        margin-bottom: 8px;
        color: var(--deep-gray);
        font-size: 1.1rem;
    }

    .product-category {
        font-size: 0.85rem;
        color: var(--dark-gray);
        background: rgba(212, 175, 55, 0.1);
        padding: 4px 12px;
        border-radius: 15px;
        display: inline-block;
    }

    /* Animation delay classes */
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }
    .delay-4 { animation-delay: 0.4s; }
    .delay-5 { animation-delay: 0.5s; }
    .delay-6 { animation-delay: 0.6s; }
    .delay-7 { animation-delay: 0.7s; }
    .delay-8 { animation-delay: 0.8s; }
    .delay-9 { animation-delay: 0.9s; }
    .delay-10 { animation-delay: 1.0s; }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes gold-glow {
        0% { 
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.2);
        }
        100% { 
            box-shadow: 0 0 40px rgba(212, 175, 55, 0.4);
        }
    }

    /* Responsive adjustments */
    @media (max-width: 1024px) {
        .cart-actions {
            flex-direction: column;
            gap: 20px;
        }

        .cart-actions form {
            width: 100%;
        }

        .btn-checkout {
            width: 100%;
        }
    }

    @media (max-width: 768px) {
        .container {
            padding: 0 15px;
        }

        .page-title {
            font-size: 3rem;
        }

        .cart-table {
            min-width: 650px;
        }

        .table-responsive {
            margin-bottom: 30px;
        }

        .product-image {
            width: 60px;
            height: 60px;
        }

         .navbar-links {
                gap: 20px;
            }
            
            .nav-link {
                font-size: 0.9rem;
                padding: 6px 12px;
            }
            .navbar-brand {
                font-size: 1.2rem;
            }
            
            .navbar-links {
                gap: 15px;
            }
    }

    @media (max-width: 480px) {
        .page-title {
            font-size: 2.5rem;
        }

        .empty-cart h2 {
            font-size: 2rem;
        }

        .cart-card {
            margin: 20px 0;
            padding: 0;
        }

        .cart-table th,
        .cart-table td {
            padding: 15px 10px;
        }
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track {
        background: var(--light-gray);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb {
        background: var(--primary-gold);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--rich-gold);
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
                @php $storeId = session('store_id'); @endphp
                @if(!empty($storeId))
                    <a href="{{ route('store.show', ['id' => $storeId]) }}" class="nav-link">Products</a>
                    <a href="{{ route('store.about', ['id' => $storeId]) }}" class="nav-link">About Us</a>
                @endif
                @auth
                    <a href="{{ route('orders.index') }}" class="nav-link">My Orders</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">shopping cart</h1>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    @if(empty($cart))
    <div class="empty-cart">
        <div class="empty-cart-icon">
            <i class="fa fa-shopping-cart"></i>
        </div>
        <h2>Your cart is empty</h2>
        <p class="empty-cart-text">Looks like you haven't added any products to your cart yet.</p>
        @php
        $storeId = session('store_id');
        @endphp

        @if(!empty($storeId))
        <a href="{{ route('store.show', ['id' => $storeId]) }}" class="btn btn-secondary">Continue Shopping</a>
        @else
        <a href="{{ route('store.show', ['id' => $storeId]) }}" class="btn btn-secondary">Continue Shopping</a>
        @endif
    </div>
    @else
    <div class="cart-card">
        <div class="card-body table-responsive">
            <table class="table cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($cart as $id => $item)
                    @php
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                    $delayClass = 'delay-' . min(($loop->index + 1), 10);
                    $imagePath = isset($item['image']) ? $item['image'] : '/images/product-placeholder.jpg';
                    $category = isset($item['category']) ? $item['category'] : '';
                    @endphp
                    <tr class="{{ $delayClass }}">
                        <td>
                            <div class="product-info">
                                <img src="{{ $imagePath }}" alt="{{ $item['name'] }}" class="product-image">
                                <div class="product-details">
                                    <div class="product-name">{{ $item['name'] }}</div>
                                    @if($category)
                                    <div class="product-category">{{ $category }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="fw-bold">${{ number_format($item['price'], 2) }}</td>
                        <td>
                            <form class="quantity-form d-flex align-items-center">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $id }}">
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="10" class="qty-input">
                                <button type="submit" class="btn btn-update ms-2">Update</button>
                            </form>
                        </td>
                        <td class="fw-bold item-subtotal">${{ number_format($subtotal, 2) }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="remove-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-remove">Remove</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                        <td><strong class="cart-total">${{ number_format($total, 2) }}</strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="cart-actions">
        @php
        $storeId = session('store_id');
        @endphp

        @if(!empty($storeId))
        <a href="{{ route('store.show', ['id' => $storeId]) }}" class="btn btn-secondary">Continue Shopping</a>
        @else
        <a href="{{ route('store.show', ['id' => $storeId]) }}" class="btn btn-secondary">Continue Shopping</a>
        @endif
        <form action="{{ route('cart.checkout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-checkout">Proceed to Checkout</button>
        </form>
    </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // AJAX quantity update
        const quantityForms = document.querySelectorAll('.quantity-form');
        quantityForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // Prevent the form from submitting normally

                const button = this.querySelector('.btn-update');
                const quantityInput = this.querySelector('.qty-input');
                const productId = this.querySelector('input[name="product_id"]').value;
                const quantity = quantityInput.value;
                const row = this.closest('tr');
                const subtotalCell = row.querySelector('.item-subtotal');
                const totalElement = document.querySelector('.cart-total');

                // Show loading state
                button.classList.add('animate-pulse');
                button.innerHTML = 'Updating...';

                // Send AJAX request
                fetch('{{ route("cart.update") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            product_id: productId,
                            quantity: quantity
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update subtotal for this item
                            subtotalCell.textContent = '$' + data.subtotal.toFixed(2);

                            // Update total cart price
                            totalElement.textContent = '$' + data.cartTotal.toFixed(2);

                            // Success animation
                            subtotalCell.classList.add('highlight');
                            totalElement.classList.add('highlight');
                            setTimeout(() => {
                                subtotalCell.classList.remove('highlight');
                                totalElement.classList.remove('highlight');
                            }, 1000);
                        } else {
                            // Show error if any
                            alert(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred while updating the cart');
                    })
                    .finally(() => {
                        // Reset button state
                        button.classList.remove('animate-pulse');
                        button.innerHTML = 'Update';
                    });
            });
        });

        // Add animation to quantity input
        const inputs = document.querySelectorAll('.qty-input');
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                this.classList.add('animate-pulse');
                setTimeout(() => {
                    this.classList.remove('animate-pulse');
                }, 500);
            });
        });

        // Animate remove button
        const removeForms = document.querySelectorAll('.remove-form');
        removeForms.forEach(form => {
            form.addEventListener('submit', function() {
                const row = this.closest('tr');
                row.style.animation = 'fadeOut 0.5s ease forwards';
            });
        });

        // Add hover effect to product images
        const productImages = document.querySelectorAll('.product-image');
        productImages.forEach(img => {
            img.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.1)';
            });

            img.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });

        // Define animations
        const style = document.createElement('style');
        style.textContent = `
        @keyframes fadeOut {
            from { opacity: 1; transform: translateX(0); }
            to { opacity: 0; transform: translateX(20px); }
        }
        
        @keyframes highlight {
            0% { background-color: transparent; }
            50% { background-color: rgba(0, 0, 0, 0.1); }
            100% { background-color: transparent; }
        }
        
        .highlight {
            animation: highlight 1s ease;
        }
        
        @keyframes animatePulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .animate-pulse {
            animation: animatePulse 0.5s ease;
        }
    `;
        document.head.appendChild(style);
    });
</script>
@endsection