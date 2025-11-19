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

    .gold-table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.1);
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
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.15);
    }

    .gold-table tbody td {
        padding: 15px 12px;
        vertical-align: middle;
        font-weight: 500;
        color: #000000;
        /* تغيير لون النص إلى أسود */
    }

    .btn-gold {
        background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 0.85rem;
    }

    .btn-gold:hover {
        background: linear-gradient(135deg, #b8941f 0%, #9a7a1a 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
        color: white;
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
        background: linear-gradient(135deg, #fff9e6 0%, #fef7d9 100%);
        border: 2px solid #d4af37;
        border-left: 5px solid #d4af37;
        color: #b8941f;
        border-radius: 10px;
        padding: 20px 25px;
        text-align: center;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.15);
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

    .container {
        background: linear-gradient(135deg, #fafafa 0%, #ffffff 100%);
        min-height: 100vh;
        padding: 20px 15px;
    }

    .order-id {
        font-weight: 700;
        color: #b8941f;
        font-size: 1.1rem;
    }

    .customer-name {
        font-weight: 600;
        color: #000000;
        /* تغيير إلى أسود */
    }

    .order-total {
        font-weight: 700;
        color: #28a745;
        font-size: 1.1rem;
    }

    .order-date {
        color: #000000;
        /* تغيير إلى أسود */
        font-size: 0.9rem;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card gold-card">
                <div class="card-header gold-header">
                    <h4><i class="fas fa-clipboard-list me-3"></i>Order Management Dashboard</h4>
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

                    @if(count($orders) > 0)
                    <div class="table-responsive">
                        <table class="table gold-table">
                            <thead>
                                <tr>
                                    <th class="text-black"><i class="fas fa-hashtag me-2"></i>Order ID</th>
                                    <th class="text-black"><i class="fas fa-user me-2"></i>Customer</th>
                                    <th class="text-black"><i class="fas fa-calendar me-2"></i>Date</th>
                                    <th class="text-black"><i class="fas fa-dollar-sign me-2"></i>Total Amount</th>
                                    <th class="text-black"><i class="fas fa-info-circle me-2"></i>Status</th>
                                    <th class="text-black"><i class="fas fa-cogs me-2"></i>Actions</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $index => $order)
                                <tr>
                                    <td class="order-id">#{{ $index }}</td>
                                    <td class="customer-name">
                                        <i class="fas fa-user-circle me-2" style="color: #d4af37;"></i>
                                        {{ $order->user->name }}
                                    </td>
                                    <td class="order-date">
                                        <i class="fas fa-clock me-2" style="color: #6c757d;"></i>
                                        {{ $order->created_at->format('M d, Y H:i') }}
                                    </td>
                                    <td class="order-total">${{ number_format($order->total_price, 2) }}</td>
                                    <td>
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
                                    </td>
                                    <td>
                                        <a href="{{ route('seller.orders.show', $order->id) }}" class="btn btn-gold">
                                            <i class="fas fa-eye me-1"></i>View Details
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="alert-gold-info">
                        <i class="fas fa-info-circle fa-2x mb-3" style="color: #d4af37;"></i>
                        <br>
                        <strong>No orders found for your products.</strong>
                        <br>
                        <small>Orders will appear here once customers start purchasing your products.</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection