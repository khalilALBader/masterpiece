@extends('layouts.admin.app')

@section('content')
<style>
    :root {
        --gold-primary: #D4AF37;
        --gold-light: #F4E6A1;
        --gold-dark: #B8860B;
        --gold-accent: #FFD700;
        --white-primary: #FFFFFF;
        --white-secondary: #F8F9FA;
        --text-dark: #2C3E50;
        --text-muted: #6C757D;
    }

    .content-wrapper {
        background: linear-gradient(135deg, var(--white-primary) 0%, var(--white-secondary) 100%);
        min-height: 100vh;
    }

    .gold-gradient {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-accent) 100%);
    }

    .gold-card {
        background: var(--white-primary);
        border: 2px solid var(--gold-light);
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.15);
        transition: all 0.3s ease;
    }

    .gold-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(212, 175, 55, 0.25);
    }

    .gold-header {
        background: var(--gold-primary);
        color: var(--white-primary);
        border-radius: 13px 13px 0 0;
        padding: 20px;
        position: relative;
        overflow: hidden;
    }

    .gold-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
    }

    .store-logo {
        width: 120px;
        height: 120px;
        border: 4px solid var(--gold-accent);
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 8px 20px rgba(212, 175, 55, 0.3);
    }

    .store-icon {
        color: var(--gold-primary);
        font-size: 5rem;
        text-shadow: 0 4px 8px rgba(212, 175, 55, 0.3);
    }

    .gold-badge {
        background: var(--gold-primary);
        color: var(--white-primary);
        padding: 8px 16px;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.8rem;
    }

    .pending-badge {
        background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
        color: var(--white-primary);
        padding: 8px 16px;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.8rem;
    }

    .gold-list-item {
        background: var(--white-primary);
        border: 1px solid var(--gold-light);
        border-radius: 8px;
        margin-bottom: 8px;
        padding: 15px 20px;
        transition: all 0.3s ease;
    }

    .gold-list-item:hover {
        background: linear-gradient(135deg, var(--white-primary) 0%, var(--gold-light) 100%);
        transform: translateX(5px);
    }

    .gold-btn-primary {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-accent) 100%);
        border: none;
        color: var(--white-primary);
        padding: 12px 24px;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    .gold-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
        color: var(--white-primary);
    }

    .gold-btn-secondary {
        background: var(--white-primary);
        border: 2px solid var(--gold-primary);
        color: var(--gold-primary);
        padding: 10px 22px;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
    }

    .gold-btn-secondary:hover {
        background: var(--gold-primary);
        color: var(--white-primary);
        transform: translateY(-2px);
    }

    .gold-stats-box {
        background: var(--white-primary);
        border: 2px solid var(--gold-light);
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .gold-stats-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.1), transparent);
        transition: left 0.5s;
    }

    .gold-stats-box:hover::before {
        left: 100%;
    }

    .gold-stats-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(212, 175, 55, 0.2);
    }

    .gold-stats-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--gold-primary);
        margin-bottom: 10px;
    }

    .gold-stats-label {
        color: var(--text-muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.9rem;
    }

    .gold-stats-icon {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 2rem;
        color: var(--gold-light);
        opacity: 0.7;
    }

    .social-btn {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .social-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .facebook-btn {
        background: linear-gradient(135deg, #3b5998 0%, #4267B2 100%);
        color: white;
    }

    .instagram-btn {
        background: linear-gradient(135deg, #E4405F 0%, #C13584 50%, #833AB4 100%);
        color: white;
    }

    .whatsapp-btn {
        background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
        color: white;
    }

    .gold-table {
        background: var(--white-primary);
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.1);
    }

    .gold-table thead {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-accent) 100%);
        color: var(--white-primary);
    }

    .gold-table thead th {
        padding: 20px 15px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.9rem;
    }

    .gold-table tbody tr {
        transition: all 0.3s ease;
    }

    .gold-table tbody tr:hover {
        background: linear-gradient(135deg, var(--white-primary) 0%, var(--gold-light) 100%);
        transform: translateX(5px);
    }

    .gold-table tbody td {
        padding: 15px;
        border-bottom: 1px solid var(--gold-light);
    }

    .breadcrumb-gold {
        background: var(--white-primary);
        border: 1px solid var(--gold-light);
        border-radius: 25px;
        padding: 10px 20px;
    }

    .breadcrumb-gold .breadcrumb-item a {
        color: var(--gold-primary);
        text-decoration: none;
        font-weight: 500;
    }

    .breadcrumb-gold .breadcrumb-item.active {
        color: var(--text-dark);
        font-weight: 600;
    }

    .empty-state {
        background: var(--white-primary);
        border: 2px dashed var(--gold-light);
        border-radius: 15px;
        padding: 60px 40px;
        text-align: center;
    }

    .empty-state-icon {
        color: var(--gold-light);
        font-size: 4rem;
        margin-bottom: 20px;
    }
    .social-icon {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 70px;
        height: 70px;
        border-radius: 50%;
        text-decoration: none;
        color: white;
        font-size: 22px;
        transition: 0.3s;
        position: relative;
    }

    .social-icon span {
        font-size: 12px;
        margin-top: 5px;
        color: black;
        font-weight: 500;
    }

    .social-icon.facebook {
        background-color: #3b5998;
    }

    .social-icon.instagram {
        background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fd5949 45%, #d6249f 60%, #285AEB 90%);
    }

    .social-icon.whatsapp {
        background-color: #25D366;
    }

    .social-icon:hover {
        transform: scale(1.1);
        opacity: 0.9;
    }
</style>

<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-sm-6">
                    <h1 class="m-0" style="color: var(--gold-primary); font-weight: 700; font-size: 2.5rem;">
                        <i class="fas fa-store mr-3"></i>Store Details
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb breadcrumb-gold float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.stores.index') }}">Stores</a></li>
                        <li class="breadcrumb-item active">{{ $store->name }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Store Information -->
                <div class="col-md-4 mb-4">
                    <div class="gold-card">
                        <div class="gold-header text-center">
                            <h3 class="mb-0" style="font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">
                                Store Profile
                            </h3>
                        </div>
                        <div class="card-body" style="padding: 30px;">
                            <div class="text-center mb-4">
                                @if($store->logo_url)
                                <img src="{{ $store->logo_url }}" alt="Store Logo" class="store-logo">
                                @else
                                <i class="fas fa-store store-icon"></i>
                                @endif
                            </div>

                            <h3 class="text-center mb-3" style="color: var(--gold-primary); font-weight: 700; font-size: 1.8rem;">
                                {{ $store->name }}
                            </h3>

                            @if($store->description)
                            <p class="text-center mb-4" style="color: var(--text-muted); font-style: italic;">
                                {{ $store->description }}
                            </p>
                            @endif

                            <div class="mb-4">
                                <div class="gold-list-item">
                                    <strong style="color: var(--gold-primary);">Owner</strong>
                                    <a href="{{ route('admin.sellers.show', $store->seller) }}"
                                        class="float-right" style="color: var(--gold-primary); font-weight: 600;">
                                        {{ $store->seller->name }}
                                    </a>
                                </div>

                                <div class="gold-list-item">
                                    <strong style="color: var(--gold-primary);">Owner Status</strong>
                                    <span class="float-right">
                                        @if($store->seller->is_approved)
                                        <span class="gold-badge">Approved</span>
                                        @else
                                        <span class="pending-badge">Pending</span>
                                        @endif
                                    </span>
                                </div>

                                @if($store->phone)
                                <div class="gold-list-item">
                                    <strong style="color: var(--gold-primary);">Phone</strong>
                                    <span class="float-right" style="color: var(--text-dark);">{{ $store->phone }}</span>
                                </div>
                                @endif

                                @if($store->email)
                                <div class="gold-list-item">
                                    <strong style="color: var(--gold-primary);">Email</strong>
                                    <a href="mailto:{{ $store->email }}" class="float-right"
                                        style="color: var(--gold-primary);">{{ $store->email }}</a>
                                </div>
                                @endif

                                <div class="gold-list-item">
                                    <strong style="color: var(--gold-primary);">Created</strong>
                                    <span class="float-right" style="color: var(--text-dark);">{{ $store->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>

                            <!-- Social Media Links -->
                            @if($store->facebook || $store->instagram || $store->whatsapp)
                            <div class="text-center mb-4">
                                <h5 style="color: var(--gold-primary); font-weight: 600; margin-bottom: 20px;">
                                    <i class="fas fa-share-alt me-2"></i>Social Media
                                </h5>

                                <div class="d-flex justify-content-center gap-3 flex-wrap">
                                    @if($store->whatsapp)
                                    <a href="{{ $store->whatsapp }}" target="_blank" class="social-icon whatsapp" title="WhatsApp">
                                        <i class="fab fa-whatsapp"></i>
                                        <span>WhatsApp</span>
                                    </a>
                                    @endif

                                    @if($store->facebook)
                                    <a href="{{ $store->facebook }}" target="_blank" class="social-icon facebook" title="Facebook">
                                        <i class="fab fa-facebook-f"></i>
                                        <span>Facebook</span>
                                    </a>
                                    @endif

                                    @if($store->instagram)
                                    <a href="{{ $store->instagram }}" target="_blank" class="social-icon instagram" title="Instagram">
                                        <i class="fab fa-instagram"></i>
                                        <span>Instagram</span>
                                    </a>
                                    @endif
                                </div>
                            </div>
                            @endif


                            <div class="text-center">
                                <a href="{{ route('store.show', $store->id) }}"
                                    class="gold-btn-primary mr-2" target="_blank">
                                    <i class="fas fa-external-link-alt mr-2"></i>Visit Store
                                </a>
                                <a href="{{ route('admin.stores.index') }}" class="gold-btn-secondary">
                                    <i class="fas fa-arrow-left mr-2"></i>Back to List
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics and Details -->
                <div class="col-md-8">
                    <!-- Statistics Row -->
                    <div class="row mb-4">
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="gold-stats-box">
                                <i class="fas fa-box gold-stats-icon"></i>
                                <div class="gold-stats-number">{{ $totalProducts }}</div>
                                <div class="gold-stats-label">Total Products</div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="gold-stats-box">
                                <i class="fas fa-shopping-cart gold-stats-icon"></i>
                                <div class="gold-stats-number">{{ $totalOrders }}</div>
                                <div class="gold-stats-label">Total Orders</div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="gold-stats-box">
                                <i class="fas fa-calendar gold-stats-icon"></i>
                                <div class="gold-stats-number">{{ $store->created_at->diffInDays(now()) }}</div>
                                <div class="gold-stats-label">Days Active</div>
                            </div>
                        </div>
                    </div>

                    <!-- About Content -->
                    @if($store->about_content || $store->mission_statement)
                    <div class="gold-card mb-4">
                        <div class="gold-header">
                            <h3 class="mb-0" style="font-weight: 700;">
                                <i class="fas fa-info-circle mr-2"></i>About Store
                            </h3>
                        </div>
                        <div class="card-body" style="padding: 30px;">
                            @if($store->about_banner_img)
                            <div class="text-center mb-4">
                                <img src="{{ $store->about_banner_img }}" alt="About Banner"
                                    class="img-fluid" style="max-height: 200px; border-radius: 10px; box-shadow: 0 4px 15px rgba(212, 175, 55, 0.2);">
                            </div>
                            @endif

                            @if($store->about_content)
                            <div class="mb-4">
                                <h5 style="color: var(--gold-primary); font-weight: 600; margin-bottom: 15px;">
                                    <i class="fas fa-store mr-2"></i>About Us
                                </h5>
                                <p style="color: var(--text-dark); line-height: 1.8;">{{ $store->about_content }}</p>
                            </div>
                            @endif

                            @if($store->mission_statement)
                            <div>
                                <h5 style="color: var(--gold-primary); font-weight: 600; margin-bottom: 15px;">
                                    <i class="fas fa-bullseye mr-2"></i>Mission Statement
                                </h5>
                                <p style="color: var(--text-dark); line-height: 1.8;">{{ $store->mission_statement }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Products List -->
                    @if($store->products->count() > 0)
                    <div class="gold-card">
                        <div class="gold-header">
                            <h3 class="mb-0" style="font-weight: 700;">
                                <i class="fas fa-box-open mr-2"></i>Store Products
                            </h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="gold-table">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Product Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th>Created</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($store->products->take(10) as $product)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <strong style="color: var(--text-dark);">{{ $product->name }}</strong>
                                                </div>
                                            </td>
                                            <td style="color: var(--text-muted);">{{ $product->category->name ?? 'N/A' }}</td>
                                            <td style="color: var(--gold-primary); font-weight: 600;">${{ number_format($product->price, 2) }}</td>
                                            <td style="color: var(--text-muted);">{{ $product->stock ?? 'N/A' }}</td>
                                            <td style="color: var(--text-muted);">{{ $product->created_at->format('M d, Y') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if($store->products->count() > 10)
                        <div class="card-footer text-center" style="background: var(--white-secondary); padding: 20px;">
                            <span style="color: var(--text-muted); font-weight: 500;">
                                Showing 10 of {{ $store->products->count() }} products
                            </span>
                        </div>
                        @endif
                    </div>
                    @else
                    <div class="empty-state">
                        <i class="fas fa-box-open empty-state-icon"></i>
                        <h4 style="color: var(--gold-primary); font-weight: 600; margin-bottom: 10px;">No Products Yet</h4>
                        <p style="color: var(--text-muted);">This store doesn't have any products yet.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection