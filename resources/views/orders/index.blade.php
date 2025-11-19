@extends('layouts.app')

@section('content')

<div class="container-fluid px-4">

    <nav class="navbar py-3 fixed-top">
        <div class="container">
            <div class="navbar-content d-flex justify-content-end align-items-center">
                <a href="/" class="navbar-brand me-auto">MARKETPLACE</a>

                <div class="navbar-links d-flex gap-3">
                    @if($store)
                    <a href="{{ route('store.about', ['id' => $store->id]) }}" class="nav-link">About Us</a>
                    <a href="{{ route('orders.index') }}" class="nav-link">My Orders</a>
                    <a href="{{ route('store.show', ['id' => $store->id]) }}" class="nav-link">Products</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold text-dark mb-1">My Orders</h2>
                    <p class="text-muted mb-0">Track and manage your purchase history</p>
                </div>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm gold-select" id="statusFilter" style="width: auto;">
                        <option value="">All Orders</option>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <button class="btn btn-gold btn-sm" id="refreshOrders">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success-gold alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($orders->count() > 0)
    <!-- Orders Summary Cards -->
    <div class="row mb-4">
        @php
        $totalOrders = $orders->count();
        $totalSpent = $orders->where('status', 'delivered')->sum('total_price');
        $pendingOrders = $orders->where('status', 'pending')->count();
        $completedOrders = $orders->whereIn('status', ['delivered', 'completed'])->count();
        @endphp

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-gold h-100 white-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="gold-icon-bg rounded-3 p-3">
                                <i class="fas fa-shopping-bag text-gold fs-4"></i>
                            </div>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">Total Orders</h6>
                            <h3 class="mb-0 fw-bold text-dark">{{ $totalOrders }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-gold h-100 white-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="gold-icon-bg rounded-3 p-3">
                                <i class="fas fa-dollar-sign text-gold fs-4"></i>
                            </div>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">Total Spent</h6>
                            <h3 class="mb-0 fw-bold text-gold">${{ number_format($totalSpent, 2) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-gold h-100 white-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="gold-icon-bg rounded-3 p-3">
                                <i class="fas fa-clock text-gold fs-4"></i>
                            </div>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">Pending</h6>
                            <h3 class="mb-0 fw-bold text-dark">{{ $pendingOrders }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-gold h-100 white-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="gold-icon-bg rounded-3 p-3">
                                <i class="fas fa-check-circle text-gold fs-4"></i>
                            </div>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">Completed</h6>
                            <h3 class="mb-0 fw-bold text-dark">{{ $completedOrders }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders List -->
    <div class="row" id="ordersContainer">
        @foreach($orders as $order)
        <div class="col-12 mb-4 order-item" data-status="{{ $order->status }}" data-order-id="{{ $order->id }}">
            <div class="card border-0 shadow-gold hover-shadow-gold transition-all white-card">
                <div class="card-header bg-transparent border-bottom-0 py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="gold-icon-bg rounded-circle p-2 me-3">
                                    <i class="fas fa-receipt text-gold"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1 fw-bold text-dark">Order #{{ $order->id }}</h5>
                                    <p class="text-muted mb-0 small">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ $order->created_at->format('F d, Y \a\t g:i A') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <div class="d-flex align-items-center justify-content-md-end">
                                @php
                                $statusConfig = [
                                'pending' => ['class' => 'pending', 'icon' => 'clock', 'text' => 'Pending', 'color' => '#FF8C00'],
                                'processing' => ['class' => 'processing', 'icon' => 'cog', 'text' => 'Processing', 'color' => '#4169E1'],
                                'shipped' => ['class' => 'shipped', 'icon' => 'truck', 'text' => 'Shipped', 'color' => '#9370DB'],
                                'delivered' => ['class' => 'delivered', 'icon' => 'check-circle', 'text' => 'Delivered', 'color' => '#32CD32'],
                                'completed' => ['class' => 'completed', 'icon' => 'check-circle', 'text' => 'Completed', 'color' => '#32CD32'],
                                'cancelled' => ['class' => 'cancelled', 'icon' => 'times-circle', 'text' => 'Cancelled', 'color' => '#DC143C']
                                ];
                                $config = $statusConfig[$order->status] ?? ['class' => 'unknown', 'icon' => 'question', 'text' => 'Unknown', 'color' => '#6c757d'];
                                @endphp

                                <div class="status-badge status-{{ $config['class'] }} me-3" style="--status-color: {{ $config['color'] }}">
                                    <div class="status-icon">
                                        <i class="fas fa-{{ $config['icon'] }}"></i>
                                    </div>
                                    <div class="status-content">
                                        <span class="status-text">{{ $config['text'] }}</span>
                                        <div class="status-line"></div>
                                    </div>
                                </div>

                                <h4 class="mb-0 fw-bold text-gold">${{ number_format($order->total_price, 2) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-2">
                    @if($order->store)
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="store-info">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-store text-gold me-2"></i>
                                    <span class="fw-semibold text-dark">{{ $order->store->name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="row">
                        <div class="col-12">
                            <h6 class="fw-semibold mb-3 text-dark">
                                <i class="fas fa-list text-gold me-2"></i>Order Items
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle gold-table">
                                    <thead class="gold-table-header">
                                        <tr>
                                            <th class="border-0 fw-semibold text-dark">Product</th>
                                            <th class="border-0 fw-semibold text-center text-dark">Price</th>
                                            <th class="border-0 fw-semibold text-center text-dark">Qty</th>
                                            <th class="border-0 fw-semibold text-end text-dark">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->orderItems as $item)
                                        <tr>
                                            <td>
                                                <div class="product-info d-flex align-items-center">
                                                    

                                                    <div class="product-details">
                                                        <div class="product-name fw-bold text-dark mb-1">
                                                            {{ $item->product->name ?? 'Product Name' }}
                                                        </div>
                                                        @if($item->product && $item->product->sku)
                                                        <div class="product-category text-muted small">
                                                            SKU: {{ $item->product->sku }}
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center fw-semibold text-dark">${{ number_format($item->price, 2) }}</td>
                                            <td class="text-center">
                                                <span class="quantity-badge">{{ $item->quantity }}</span>
                                            </td>
                                            <td class="text-end fw-bold text-gold">${{ number_format($item->price * $item->quantity, 2) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex gap-2">
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-gold">
                                        <i class="fas fa-eye me-1"></i> View Details
                                    </a>
                                   
                                </div>
                                <div class="text-muted small">
                                    Last updated: {{ $order->updated_at->format('M d, Y g:i A') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-gold text-center white-card">
                <div class="card-body py-5">
                    <div class="mb-4">
                        <div class="empty-state-icon mx-auto d-flex align-items-center justify-content-center"
                            style="width: 100px; height: 100px;">
                            <i class="fas fa-shopping-bag text-gold" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-3 text-dark">No Orders Yet</h4>
                    <p class="text-muted mb-4">You haven't made any purchases yet. Start exploring our amazing products!</p>
                    <a href="{{ route('home') }}" class="btn btn-gold btn-lg px-4">
                        <i class="fas fa-shopping-cart me-2"></i>Start Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>




<style>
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


    #statusFilter {
        z-index: 1050;
        position: relative;
    }

    #refreshOrders {
        z-index: 1050;
        position: relative;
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


    @media (max-width: 768px) {
        .navbar-links {
            gap: 20px;
        }

        .nav-link {
            font-size: 0.9rem;
            padding: 6px 12px;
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



    :root {
        --rich-gold: #FFD700;
        --gold-primary: #D4AF37;
        --gold-secondary: #B8860B;
        --pure-white: #FFFFFF;
        --deep-gold: #B8860B;
        --soft-white: #FAFAFA;
        --off-white: #F5F5F5;
        --gold-light: #F5DEB3;
        --gold-bg: #FFF8DC;
        --white: #FFFFFF;
        --light-gold: #FFF9E6;
        --dark: #2C3E50;
        --glass-white: rgba(255, 255, 255, 0.3);
        --glass-gold: rgba(212, 175, 55, 0.2);
    }


    body {
        background-color: var(--white);
    }

    .text-gold {
        color: var(--gold-primary) !important;
    }

    .btn-gold {
        background: linear-gradient(135deg, var(--gold-primary), var(--gold-secondary));
        border: none;
        color: white;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .btn-gold:hover {
        background: linear-gradient(135deg, var(--gold-secondary), #996515);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
    }

    .btn-outline-gold {
        border: 2px solid var(--gold-primary);
        color: var(--gold-primary);
        background: transparent;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .btn-outline-gold:hover {
        background: var(--gold-primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
    }

    .gold-select {
        border: 2px solid var(--gold-light);
        border-radius: 8px;
        background-color: var(--white);
        color: var(--dark);
        transition: all 0.3s ease;
    }

    .gold-select:focus {
        border-color: var(--gold-primary);
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
    }

    .white-card {
        background: var(--white);
        border: 1px solid rgba(212, 175, 55, 0.1);
    }

    .shadow-gold {
        box-shadow: 0 0.5rem 1rem rgba(212, 175, 55, 0.15) !important;
    }

    .hover-shadow-gold {
        transition: all 0.3s ease;
    }

    .hover-shadow-gold:hover {
        box-shadow: 0 1rem 3rem rgba(212, 175, 55, 0.25) !important;
        transform: translateY(-5px);
        border: 1px solid rgba(212, 175, 55, 0.3);
    }

    .gold-icon-bg {
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.1), rgba(212, 175, 55, 0.2));
        border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .store-info {
        background: linear-gradient(135deg, var(--gold-bg), rgba(212, 175, 55, 0.1));
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 12px;
        padding: 1rem;
    }

    .gold-table-header {
        background: linear-gradient(135deg, var(--gold-bg), rgba(212, 175, 55, 0.1));
    }

    .gold-table tbody tr:hover {
        background-color: rgba(212, 175, 55, 0.05);
    }

    .product-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .product-details {
        display: flex;
        flex-direction: column;
    }


    .quantity-badge {
        background: linear-gradient(135deg, var(--gold-primary), var(--gold-secondary));
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .empty-state-icon {
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.1), rgba(212, 175, 55, 0.2));
        border: 2px solid rgba(212, 175, 55, 0.3);
        border-radius: 50%;
    }

    .alert-success-gold {
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.1), rgba(212, 175, 55, 0.05));
        border: 1px solid var(--gold-primary);
        color: var(--gold-secondary);
    }

    /* Enhanced Status Badge Design */
    .status-badge {
        display: inline-flex;
        align-items: center;
        background: var(--white);
        border: 2px solid var(--status-color);
        border-radius: 25px;
        padding: 8px 16px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .status-badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .status-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: var(--status-color);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        position: relative;
        z-index: 2;
    }

    .status-icon i {
        color: white;
        font-size: 12px;
    }

    .status-content {
        position: relative;
        z-index: 2;
    }

    .status-text {
        font-weight: 600;
        font-size: 14px;
        color: var(--status-color);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-line {
        height: 2px;
        background: linear-gradient(90deg, var(--status-color), transparent);
        border-radius: 1px;
        margin-top: 2px;
        animation: statusPulse 2s ease-in-out infinite;
    }

    /* Status-specific animations */
    .status-pending .status-icon {
        animation: pendingPulse 2s ease-in-out infinite;
    }

    .status-processing .status-icon i {
        animation: processingRotate 2s linear infinite;
    }

    .status-shipped .status-icon {
        animation: shippedMove 3s ease-in-out infinite;
    }

    .status-delivered,
    .status-completed {
        background: linear-gradient(135deg, rgba(50, 205, 50, 0.05), rgba(50, 205, 50, 0.1));
    }

    .status-delivered .status-icon,
    .status-completed .status-icon {
        animation: deliveredBounce 2s ease-in-out infinite;
    }

    .status-cancelled {
        opacity: 0.7;
    }

    @keyframes statusPulse {

        0%,
        100% {
            opacity: 1;
            width: 100%;
        }

        50% {
            opacity: 0.5;
            width: 70%;
        }
    }

    @keyframes pendingPulse {

        0%,
        100% {
            opacity: 1;
            transform: scale(1);
        }

        50% {
            opacity: 0.7;
            transform: scale(0.95);
        }
    }

    @keyframes processingRotate {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    @keyframes shippedMove {

        0%,
        100% {
            transform: translateX(0);
        }

        25% {
            transform: translateX(-2px);
        }

        75% {
            transform: translateX(2px);
        }
    }

    @keyframes deliveredBounce {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }
    }

    .transition-all {
        transition: all 0.3s ease;
    }

    .order-item {
        animation: fadeInUp 0.5s ease-out;
    }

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

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .status-badge {
            padding: 6px 12px;
            margin-bottom: 10px;
        }

        .status-text {
            font-size: 12px;
        }

        .status-icon {
            width: 20px;
            height: 20px;
            margin-right: 8px;
        }

        .status-icon i {
            font-size: 10px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Status filter functionality
        const statusFilter = document.getElementById('statusFilter');
        const orderItems = document.querySelectorAll('.order-item');

        statusFilter.addEventListener('change', function() {
            const selectedStatus = this.value;

            orderItems.forEach(item => {
                if (!selectedStatus || item.dataset.status === selectedStatus) {
                    item.style.display = 'block';
                    item.style.animation = 'fadeInUp 0.5s ease-out';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        // Refresh orders with animation
        document.getElementById('refreshOrders').addEventListener('click', function() {
            this.innerHTML = '<i class="fas fa-sync-alt fa-spin"></i> Refreshing...';
            setTimeout(() => {
                location.reload();
            }, 500);
        });
    });

    function cancelOrder(orderId) {
        if (confirm('Are you sure you want to cancel this order?')) {
            // Add your cancel order logic here
            console.log('Cancelling order:', orderId);
            // Example: window.location.href = '/orders/' + orderId + '/cancel';
        }
    }
</script>
@endsection