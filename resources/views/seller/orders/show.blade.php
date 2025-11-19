@extends('layouts.seller.app')

@section('content')
<style>
    .gold-card {
        background: linear-gradient(135deg, #ffffff 0%, #fdfbf7 100%);
        border: 2px solid #d4af37;
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.15);
        border-radius: 15px;
    }

    .gold-header {
        background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
        color: white;
        border-bottom: 3px solid #b8941f;
        border-radius: 13px 13px 0 0;
        padding: 20px 25px;
    }

    .gold-header h4 {
        margin: 0;
        font-weight: 700;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        font-size: 1.5rem;
    }

    .btn-gold {
        background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        border-radius: 8px;
        padding: 10px 20px;
    }

    .btn-gold:hover {
        background: linear-gradient(135deg, #b8941f 0%, #9a7a1a 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
        color: white;
    }

    .btn-gold-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
        border-radius: 8px;
        padding: 8px 16px;
    }

    .btn-gold-secondary:hover {
        background: linear-gradient(135deg, #495057 0%, #343a40 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
        color: white;
    }

    .info-section {
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.05) 0%, rgba(212, 175, 55, 0.1) 100%);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-left: 5px solid #d4af37;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.1);
    }

    .info-section h5 {
        color: #b8941f;
        font-weight: 700;
        margin-bottom: 15px;
        font-size: 1.2rem;
    }

    .info-section p {
        margin-bottom: 8px;
        line-height: 1.6;
    }

    .info-section strong {
        color: #b8941f;
        font-weight: 600;
    }

    .status-update-card {
        background: linear-gradient(135deg, #fff9e6 0%, #fef7d9 100%);
        border: 2px solid #d4af37;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.15);
    }

    .status-update-header {
        background: linear-gradient(135deg, #b8941f 0%, #9a7a1a 100%);
        color: white;
        border-radius: 10px 10px 0 0;
        padding: 15px 20px;
    }

    .status-update-header h6 {
        margin: 0;
        font-weight: 600;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
    }

    .gold-table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.1);
        border: 2px solid rgba(212, 175, 55, 0.2);
    }

    .gold-table thead {
        background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
    }

    .gold-table thead th {
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        padding: 15px 12px;
        border: none;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
    }

    .gold-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(212, 175, 55, 0.1);
    }

    .gold-table tbody tr:hover {
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.05) 0%, rgba(212, 175, 55, 0.1) 100%);
    }

    .gold-table tbody td {
        padding: 15px 12px;
        vertical-align: middle;
        font-weight: 500;
    }

    .gold-table tfoot {
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.1) 0%, rgba(212, 175, 55, 0.15) 100%);
        font-weight: 700;
    }

    .gold-table tfoot td {
        padding: 15px 12px;
        border-top: 2px solid #d4af37;
        color: #b8941f;
    }

    .badge-gold-pending {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        color: #856404;
        font-weight: 600;
        padding: 8px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-gold-processing {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        font-weight: 600;
        padding: 8px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-gold-shipped {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        font-weight: 600;
        padding: 8px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-gold-delivered {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        color: white;
        font-weight: 600;
        padding: 8px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-gold-cancelled {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
        font-weight: 600;
        padding: 8px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .alert-gold-success {
        background: linear-gradient(135deg, #d1edcc 0%, #c3e6be 100%);
        border: 2px solid #28a745;
        border-left: 5px solid #28a745;
        color: #155724;
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.15);
    }

    .alert-gold-danger {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        border: 2px solid #dc3545;
        border-left: 5px solid #dc3545;
        color: #721c24;
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.15);
    }

    .alert-gold-info {
        background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
        border: 2px solid #17a2b8;
        border-left: 5px solid #17a2b8;
        color: #0c5460;
        border-radius: 10px;
        padding: 15px 20px;
        margin-top: 20px;
        box-shadow: 0 4px 15px rgba(23, 162, 184, 0.15);
    }

    .container {
        background: linear-gradient(135deg, #fafafa 0%, #ffffff 100%);
        min-height: 100vh;
        padding: 20px 15px;
    }

    .form-control-gold {
        border: 2px solid rgba(212, 175, 55, 0.3);
        border-radius: 8px;
        padding: 10px 15px;
        background: white;
        transition: all 0.3s ease;
    }

    .form-control-gold:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        background: #fefefe;
    }

    .product-image-thumb {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border: 3px solid #d4af37;
        border-radius: 12px;
        margin-right: 15px;
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
        transition: all 0.3s ease;
    }

    .product-image-thumb:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
    }

    .product-image-placeholder {
        width: 80px;
        height: 80px;
        border: 3px solid #d4af37;
        border-radius: 12px;
        margin-right: 15px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.2);
    }

    .order-id-highlight {
        color: #b8941f;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .price-highlight {
        color: #28a745;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .product-info {
        flex: 1;
    }

    .product-name {
        color: #495057;
        font-weight: 600;
        margin-bottom: 5px;
        font-size: 1rem;
    }

    .product-sku {
        color: #6c757d;
        font-size: 0.85rem;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card gold-card">
                <div class="card-header gold-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-file-invoice me-3"></i>Order #{{ $order->id }} Details</h4>
                    <a href="{{ route('seller.orders.index') }}" class="btn btn-gold-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Orders
                    </a>
                </div>
                <div class="card-body" style="background: white; padding: 30px;">
                    @if (session('success'))
                    <div class="alert-gold-success" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    </div>
                    @endif

                    @if (session('error'))
                    <div class="alert-gold-danger" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                    </div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="info-section">
                                <h5><i class="fas fa-info-circle me-2"></i>Order Information</h5>
                                <p><strong>Order ID:</strong> <span class="order-id-highlight">#{{ $order->id }}</span></p>
                                <p><strong>Date:</strong> <i class="fas fa-calendar me-2" style="color: #d4af37;"></i>{{ $order->created_at->format('M d, Y H:i') }}</p>
                                <p><strong>Status:</strong>
                                    <span class="
                                        @if($order->status == 'pending') badge-gold-pending
                                        @elseif($order->status == 'processing') badge-gold-processing
                                        @elseif($order->status == 'shipped') badge-gold-shipped
                                        @elseif($order->status == 'delivered') badge-gold-delivered
                                        @elseif($order->status == 'cancelled') badge-gold-cancelled
                                        @endif">
                                        @if($order->status == 'pending') <i class="fas fa-clock me-1"></i>
                                        @elseif($order->status == 'processing') <i class="fas fa-cog me-1"></i>
                                        @elseif($order->status == 'shipped') <i class="fas fa-shipping-fast me-1"></i>
                                        @elseif($order->status == 'delivered') <i class="fas fa-check me-1"></i>
                                        @elseif($order->status == 'cancelled') <i class="fas fa-times me-1"></i>
                                        @endif
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-section">
                                <h5><i class="fas fa-user me-2"></i>Customer Information</h5>
                                <p><strong>Name:</strong> <i class="fas fa-user-circle me-2" style="color: #d4af37;"></i>{{ $order->user->name }}</p>
                                <p><strong>Email:</strong> <i class="fas fa-envelope me-2" style="color: #d4af37;"></i>{{ $order->user->email }}</p>
                                @if($order->shipping_address)
                                <p><strong>Shipping Address:</strong> <i class="fas fa-map-marker-alt me-2" style="color: #d4af37;"></i>{{ $order->shipping_address }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Order Status Update Form -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card status-update-card">
                                <div class="card-header status-update-header">
                                    <h6><i class="fas fa-edit me-2"></i>Update Order Status</h6>
                                </div>
                                <div class="card-body" style="padding: 25px;">
                                    <form action="{{ route('seller.orders.update-status', $order->id) }}" method="POST" class="d-flex align-items-center flex-wrap gap-3">
                                        @csrf
                                        @method('PATCH')
                                        <div class="form-group mb-0">
                                            <label for="status" class="form-label me-3" style="color: #b8941f; font-weight: 600;">
                                                <i class="fas fa-tags me-1"></i>Status:
                                            </label>
                                            <select name="status" id="status" class="form-control form-control-gold" style="min-width: 200px;">
                                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>🕐 Pending</option>
                                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>⚙️ Processing</option>
                                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>🚚 Shipped</option>
                                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>✅ Delivered</option>
                                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌ Cancelled</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-gold">
                                            <i class="fas fa-save me-2"></i>Update Status
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5 style="color: #b8941f; font-weight: 700; margin-bottom: 20px;">
                            <i class="fas fa-shopping-cart me-2"></i>Order Items (Your Products Only)
                        </h5>
                        <div class="table-responsive">
                            <table class="table gold-table">
                                <thead>
                                    <tr>
                                        <th class="text-black"><i class="fas fa-box me-2"></i>Product</th>
                                        <th class="text-black"><i class="fas fa-dollar-sign me-2"></i>Price</th>
                                        <th class="text-black"><i class="fas fa-sort-numeric-up me-2"></i>Quantity</th>
                                        <th class="text-black"><i class="fas fa-calculator me-2"></i>Subtotal</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = 0; @endphp
                                    @foreach($sellerItems as $item)
                                    @php $subtotal = $item->price * $item->quantity; $total += $subtotal; @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item->product->image && file_exists(public_path('storage/' . $item->product->image)))
                                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                                    alt="{{ $item->product->name }}"
                                                    class="product-image-thumb"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <div class="product-image-placeholder" style="display: none;">
                                                    <i class="fas fa-image fa-2x" style="color: #d4af37;"></i>
                                                </div>
                                                @elseif($item->product->image)
                                                <img src="{{ $item->product->image }}"
                                                    alt="{{ $item->product->name }}"
                                                    class="product-image-thumb"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <div class="product-image-placeholder" style="display: none;">
                                                    <i class="fas fa-image fa-2x" style="color: #d4af37;"></i>
                                                </div>
                                                @else
                                                <div class="product-image-placeholder">
                                                    <i class="fas fa-image fa-2x" style="color: #d4af37;"></i>
                                                </div>
                                                @endif
                                                <div class="product-info">
                                                    <h6 class="product-name mb-1">{{ $item->product->name }}</h6>
                                                    @if($item->product->sku)
                                                    <small class="product-sku">
                                                        <i class="fas fa-barcode me-1"></i>SKU: {{ $item->product->sku }}
                                                    </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="price-highlight">${{ number_format($item->price, 2) }}</td>
                                        <td>
                                            <span class="badge" style="background: linear-gradient(135deg, #6c757d 0%, #495057 100%); color: white; padding: 8px 12px; border-radius: 15px;">
                                                {{ $item->quantity }}
                                            </span>
                                        </td>
                                        <td class="price-highlight">${{ number_format($subtotal, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong><i class="fas fa-calculator me-2"></i>Total (Your Products):</strong></td>
                                        <td><strong class="price-highlight" style="font-size: 1.2rem;">${{ number_format($total, 2) }}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    @if($order->notes)
                    <div class="mt-4">
                        <h5 style="color: #b8941f; font-weight: 700; margin-bottom: 15px;">
                            <i class="fas fa-sticky-note me-2"></i>Order Notes
                        </h5>
                        <div class="alert-gold-info">
                            <i class="fas fa-comment-alt me-2"></i>{{ $order->notes }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection