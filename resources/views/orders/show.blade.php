@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-gold me-3">
                        <i class="fas fa-arrow-left me-2"></i>Back to Orders
                    </a>
                    <div>
                        <h2 class="fw-bold text-dark mb-1">Order #{{ $order->id }}</h2>
                        <p class="text-muted mb-0">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                   
                    <button class="btn btn-gold btn-sm" onclick="window.print()">
                        <i class="fas fa-print me-1"></i> Print Order
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success-gold alert-dismissible fade show shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Order Summary Card -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-gold white-card">
                <div class="card-header bg-transparent border-bottom py-4">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="gold-icon-bg rounded-circle p-3 me-3">
                                    <i class="fas fa-receipt text-gold fs-4"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold text-dark mb-1">Order Summary</h4>
                                    <p class="text-muted mb-0">{{ $order->orderItems->count() }} item(s)</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 text-md-end">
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
                            
                            <div class="status-badge status-{{ $config['class'] }} mb-2" style="--status-color: {{ $config['color'] }}">
                                <div class="status-icon">
                                    <i class="fas fa-{{ $config['icon'] }}"></i>
                                </div>
                                <div class="status-content">
                                    <span class="status-text">{{ $config['text'] }}</span>
                                    <div class="status-line"></div>
                                </div>
                            </div>
                            <h3 class="fw-bold text-gold mb-0">${{ number_format($order->total_price, 2) }}</h3>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <!-- Store Information -->
                    @if($order->store)
                    <div class="store-info mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-store text-gold me-3 fs-5"></i>
                                <div>
                                    <h5 class="fw-bold text-dark mb-1">{{ $order->store->name }}</h5>
                                    
                                </div>
                            </div>
                            @if($order->store->phone)
                            <div class="text-end">
                                <small class="text-muted">Contact Store</small>
                                <p class="mb-0 fw-semibold text-dark">{{ $order->store->phone }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Order Items -->
                    <div class="mb-4">
                        <h5 class="fw-bold text-dark mb-3">
                            <i class="fas fa-list text-gold me-2"></i>Order Items
                        </h5>
                        <div class="table-responsive">
                            <table class="table align-middle gold-table">
                                <thead class="gold-table-header">
                                    <tr>
                                        <th class="border-0 fw-semibold text-dark">Product</th>
                                        <th class="border-0 fw-semibold text-center text-dark">Unit Price</th>
                                        <th class="border-0 fw-semibold text-center text-dark">Quantity</th>
                                        <th class="border-0 fw-semibold text-end text-dark">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderItems as $item)
                                        <tr class="order-item-row">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    
                                                    <div>
                                                        <h6 class="mb-1 text-dark fw-semibold">{{ $item->product->name ?? $item->name ?? 'Product' }}</h6>
                                                        @if($item->product && $item->product->sku)
                                                        <small class="text-muted d-block">SKU: {{ $item->product->sku }}</small>
                                                        @endif
                                                        @if($item->product && $item->product->description)
                                                        <small class="text-muted">{{ Str::limit($item->product->description, 50) }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="fw-semibold text-dark">${{ number_format($item->price, 2) }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="quantity-badge">{{ $item->quantity }}</span>
                                            </td>
                                            <td class="text-end">
                                                <span class="fw-bold text-gold fs-5">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Order Totals -->
                    <div class="order-totals">
                        <div class="row justify-content-end">
                            <div class="col-md-6">
                                <div class="totals-section">
                                    @php
                                        $subtotal = $order->orderItems->sum(function($item) {
                                            return $item->price * $item->quantity;
                                        });
                                        $tax = $order->tax ?? 0;
                                        $shipping = $order->shipping_cost ?? 0;
                                        $discount = $order->discount ?? 0;
                                    @endphp
                                    
                                    <div class="d-flex justify-content-between py-2">
                                        <span class="text-muted">Subtotal:</span>
                                        <span class="fw-semibold text-dark">${{ number_format($subtotal, 2) }}</span>
                                    </div>
                                    
                                    @if($tax > 0)
                                    <div class="d-flex justify-content-between py-2">
                                        <span class="text-muted">Tax:</span>
                                        <span class="fw-semibold text-dark">${{ number_format($tax, 2) }}</span>
                                    </div>
                                    @endif
                                    
                                    @if($shipping > 0)
                                    <div class="d-flex justify-content-between py-2">
                                        <span class="text-muted">Shipping:</span>
                                        <span class="fw-semibold text-dark">${{ number_format($shipping, 2) }}</span>
                                    </div>
                                    @endif
                                    
                                    @if($discount > 0)
                                    <div class="d-flex justify-content-between py-2">
                                        <span class="text-success">Discount:</span>
                                        <span class="fw-semibold text-success">-${{ number_format($discount, 2) }}</span>
                                    </div>
                                    @endif
                                    
                                    <hr class="gold-divider">
                                    <div class="d-flex justify-content-between py-2">
                                        <span class="fw-bold text-dark fs-5">Total:</span>
                                        <span class="fw-bold text-gold fs-4">${{ number_format($order->total_price, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Information Sidebar -->
        <div class="col-lg-4">
            <!-- Order Timeline -->
            <div class="card border-0 shadow-gold white-card mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="fas fa-history text-gold me-2"></i>Order Timeline
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="timeline">
                        @php
                            $timelineSteps = [
                                'pending' => ['title' => 'Order Placed', 'desc' => 'Your order has been received', 'active' => true],
                                'processing' => ['title' => 'Processing', 'desc' => 'We are preparing your order', 'active' => in_array($order->status, ['processing', 'shipped', 'delivered', 'completed'])],
                                'shipped' => ['title' => 'Shipped', 'desc' => 'Your order is on the way', 'active' => in_array($order->status, ['shipped', 'delivered', 'completed'])],
                                'delivered' => ['title' => 'Delivered', 'desc' => 'Order successfully delivered', 'active' => in_array($order->status, ['delivered', 'completed'])]
                            ];
                        @endphp
                        
                        @foreach($timelineSteps as $status => $step)
                        <div class="timeline-item {{ $step['active'] ? 'active' : '' }}">
                            <div class="timeline-marker">
                                <i class="fas fa-{{ $step['active'] ? 'check' : 'circle' }}"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="fw-semibold mb-1 {{ $step['active'] ? 'text-gold' : 'text-muted' }}">{{ $step['title'] }}</h6>
                                <p class="mb-0 small text-muted">{{ $step['desc'] }}</p>
                                @if($step['active'] && $status === $order->status)
                                <small class="text-gold">{{ $order->updated_at->format('M d, Y g:i A') }}</small>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Customer Information -->
            @if($order->user)
            <div class="card border-0 shadow-gold white-card mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="fas fa-user text-gold me-2"></i>Customer Information
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="customer-info">
                        <div class="d-flex align-items-center mb-3">
                            <div class="customer-avatar me-3">
                                <i class="fas fa-user-circle text-gold fs-3"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">{{ $order->user->name }}</h6>
                                <p class="text-muted mb-0 small">{{ $order->user->email }}</p>
                            </div>
                        </div>
                        @if($order->user->phone)
                        <div class="contact-item">
                            <i class="fas fa-phone text-gold me-2"></i>
                            <span class="text-dark">{{ $order->user->phone }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Shipping Information -->
            @if($order->shipping_address || $order->billing_address)
            <div class="card border-0 shadow-gold white-card mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="fas fa-map-marker-alt text-gold me-2"></i>Addresses
                    </h5>
                </div>
                <div class="card-body p-4">
                    @if($order->shipping_address)
                    <div class="address-section mb-3">
                        <h6 class="fw-semibold text-dark mb-2">Shipping Address</h6>
                        <div class="address-details">
                            <p class="mb-1 text-dark">{{ $order->shipping_address }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($order->billing_address && $order->billing_address !== $order->shipping_address)
                    <div class="address-section">
                        <h6 class="fw-semibold text-dark mb-2">Billing Address</h6>
                        <div class="address-details">
                            <p class="mb-1 text-dark">{{ $order->billing_address }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

    </div>
</div>

<style>
:root {
    --gold-primary: #D4AF37;
    --gold-secondary: #B8860B;
    --gold-light: #F5DEB3;
    --gold-bg: #FFF8DC;
    --white: #FFFFFF;
    --dark: #2C3E50;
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

.white-card {
    background: var(--white);
    border: 1px solid rgba(212, 175, 55, 0.1);
}

.shadow-gold {
    box-shadow: 0 0.5rem 1rem rgba(212, 175, 55, 0.15) !important;
}

.gold-icon-bg {
    background: linear-gradient(135deg, rgba(212, 175, 55, 0.1), rgba(212, 175, 55, 0.2));
    border: 1px solid rgba(212, 175, 55, 0.2);
}

.store-info {
    background: linear-gradient(135deg, var(--gold-bg), rgba(212, 175, 55, 0.1));
    border: 1px solid rgba(212, 175, 55, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
}

.gold-table-header {
    background: linear-gradient(135deg, var(--gold-bg), rgba(212, 175, 55, 0.1));
}

.gold-table tbody tr:hover {
    background-color: rgba(212, 175, 55, 0.05);
}

.order-item-row {
    transition: all 0.3s ease;
}

.product-image {
    border: 2px solid rgba(212, 175, 55, 0.2);
    transition: all 0.3s ease;
}

.product-image:hover {
    border-color: var(--gold-primary);
    transform: scale(1.05);
}

.product-placeholder {
    background: linear-gradient(135deg, rgba(212, 175, 55, 0.1), rgba(212, 175, 55, 0.2));
    border: 1px solid rgba(212, 175, 55, 0.3);
    border-radius: 8px;
}

.quantity-badge {
    background: linear-gradient(135deg, var(--gold-primary), var(--gold-secondary));
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 600;
}

.order-totals {
    background: linear-gradient(135deg, rgba(212, 175, 55, 0.05), rgba(212, 175, 55, 0.1));
    border: 1px solid rgba(212, 175, 55, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
}

.totals-section {
    background: var(--white);
    padding: 1.5rem;
    border-radius: 8px;
    border: 1px solid rgba(212, 175, 55, 0.1);
}

.gold-divider {
    border-color: rgba(212, 175, 55, 0.3);
    margin: 1rem 0;
}

.alert-success-gold {
    background: linear-gradient(135deg, rgba(212, 175, 55, 0.1), rgba(212, 175, 55, 0.05));
    border: 1px solid var(--gold-primary);
    color: var(--gold-secondary);
}

.bg-success-gold {
    background: linear-gradient(135deg, var(--gold-primary), var(--gold-secondary)) !important;
    color: white !important;
}

/* Status Badge Design */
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

/* Timeline Styles */
.timeline {
    position: relative;
}

.timeline-item {
    display: flex;
    margin-bottom: 2rem;
    position: relative;
}

.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 11px;
    top: 24px;
    width: 2px;
    height: calc(100% + 8px);
    background: rgba(212, 175, 55, 0.2);
}

.timeline-item.active:not(:last-child)::after {
    background: var(--gold-primary);
}

.timeline-marker {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: rgba(212, 175, 55, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    flex-shrink: 0;
    position: relative;
    z-index: 2;
}

.timeline-item.active .timeline-marker {
    background: var(--gold-primary);
    color: white;
    animation: timelinePulse 2s ease-in-out infinite;
}

.timeline-content {
    flex: 1;
    padding-top: 2px;
}

.customer-avatar {
    opacity: 0.8;
    transition: all 0.3s ease;
}

.customer-info:hover .customer-avatar {
    opacity: 1;
    transform: scale(1.1);
}

.contact-item {
    display: flex;
    align-items: center;
    padding: 0.5rem 0;
}

.address-section {
    padding: 1rem;
    background: rgba(212, 175, 55, 0.05);
    border-radius: 8px;
    border: 1px solid rgba(212, 175, 55, 0.1);
}

.payment-info {
    background: rgba(212, 175, 55, 0.05);
    padding: 1rem;
    border-radius: 8px;
    border: 1px solid rgba(212, 175, 55, 0.1);
}

.fw-mono {
    font-family: 'Courier New', monospace;
}

/* Animations */
@keyframes statusPulse {
    0%, 100% { opacity: 1; width: 100%; }
    50% { opacity: 0.5; width: 70%; }
}

@keyframes timelinePulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.7); }
    50% { box-shadow: 0 0 0 8px rgba(212, 175, 55, 0); }
}

/* Print Styles */
@media print {
    .btn, .card-header, .timeline { display: none; }
    .card { border: 1px solid #ccc !important; box-shadow: none !important; }
    body { background: white !important; }
}

/* Responsive Design */
@media (max-width: 768px) {
    .status-badge {
        margin-bottom: 1rem;
    }
    
    .timeline-item {
        margin-bottom: 1.5rem;
    }
    
    .order-totals {
        margin-top: 2rem;
    }
}
</style>

<script>
function cancelOrder(orderId) {
    if (confirm('Are you sure you want to cancel this order? This action cannot be undone.')) {
        // Add your cancel order logic here
        console.log('Cancelling order:', orderId);
        // Example: window.location.href = '/orders/' + orderId + '/cancel';
    }
}

// Print functionality
window.addEventListener('beforeprint', function() {
    document.body.classList.add('printing');
});

window.addEventListener('afterprint', function() {
    document.body.classList.remove('printing');
});

// Add animation on page load
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('fade-in-up');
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
</script>

<style>
.fade-in-up {
    animation: fadeInUp 0.6s ease-out forwards;
    opacity: 0;
    transform: translateY(30px);
}

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

@endsection