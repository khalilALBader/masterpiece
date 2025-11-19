@extends('layouts.admin.app')

@section('content')
<style>
    /* Custom Gold & White Theme */
    :root {
        --gold-primary: #FFD700;
        --gold-secondary: #DAA520;
        --gold-light: #FFF8DC;
        --gold-dark: #B8860B;
        --white: #FFFFFF;
        --off-white: #FAFAFA;
        --text-dark: #333333;
        --text-muted: #6C757D;
        --shadow-gold: rgba(218, 165, 32, 0.2);
    }

    .content-wrapper {
        background: linear-gradient(135deg, var(--white) 0%, var(--gold-light) 100%);
        min-height: 100vh;
    }

    .content-header {
        background: linear-gradient(90deg, var(--white) 0%, var(--gold-light) 100%);
        border-bottom: 3px solid var(--gold-primary);
        padding: 2rem 0;
        margin-bottom: 2rem;
    }

    .content-header h1 {
        color: var(--gold-dark);
        font-weight: 700;
        text-shadow: 0 2px 4px rgba(184, 134, 11, 0.1);
    }

    .breadcrumb {
        background: transparent;
        padding: 0;
    }

    .breadcrumb-item a {
        color: var(--gold-secondary);
        text-decoration: none;
        font-weight: 500;
    }

    .breadcrumb-item a:hover {
        color: var(--gold-dark);
    }

    .breadcrumb-item.active {
        color: var(--text-dark);
        font-weight: 600;
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(218, 165, 32, 0.15);
        background: var(--white);
        margin-bottom: 2rem;
        overflow: hidden;
    }

    .card-header {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-secondary) 100%);
        border: none;
        padding: 1.5rem;
    }

    .card-header h3 {
        color: var(--white);
        font-weight: 600;
        margin: 0;
        font-size: 1.25rem;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    }

    .card-body {
        padding: 2rem;
        background: var(--white);
    }

    .form-group label {
        color: var(--gold-dark);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .form-control {
        border: 2px solid var(--gold-light);
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: var(--white);
    }

    .form-control:focus {
        border-color: var(--gold-primary);
        box-shadow: 0 0 0 0.2rem var(--shadow-gold);
        outline: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-secondary) 100%);
        border: none;
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(218, 165, 32, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(218, 165, 32, 0.4);
        background: linear-gradient(135deg, var(--gold-secondary) 0%, var(--gold-dark) 100%);
    }

    .table {
        background: var(--white);
        border-radius: 10px;
        overflow: hidden;
    }

    .table thead th {
        background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold-primary) 100%);
        color: var(--gold-dark);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
        padding: 1.25rem 1rem;
        font-size: 0.9rem;
    }

    .table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid var(--gold-light);
    }

    .table tbody tr:hover {
        background: linear-gradient(90deg, var(--white) 0%, var(--gold-light) 100%);
        transform: scale(1.01);
        box-shadow: 0 4px 15px rgba(218, 165, 32, 0.1);
    }

    .table tbody td {
        padding: 1.25rem 1rem;
        vertical-align: middle;
        border: none;
        color: var(--text-dark);
    }

    .alert-success {
        background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold-primary) 100%);
        border: 2px solid var(--gold-secondary);
        color: var(--gold-dark);
        border-radius: 15px;
        padding: 1.5rem;
        font-weight: 500;
        box-shadow: 0 4px 15px rgba(218, 165, 32, 0.2);
    }

    .badge-info {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-secondary) 100%);
        color: var(--white);
        font-weight: 600;
        padding: 0.5rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
    }

    .btn-info {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-secondary) 100%);
        border: none;
        color: var(--white);
        border-radius: 8px;
        padding: 0.5rem 0.75rem;
        transition: all 0.3s ease;
    }

    .btn-info:hover {
        background: linear-gradient(135deg, var(--gold-secondary) 0%, var(--gold-dark) 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(218, 165, 32, 0.3);
    }

    .btn-secondary {
        background: var(--white);
        border: 2px solid var(--gold-primary);
        color: var(--gold-dark);
        border-radius: 8px;
        padding: 0.5rem 0.75rem;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background: var(--gold-primary);
        color: var(--white);
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(218, 165, 32, 0.3);
    }

    .text-primary {
        color: var(--gold-dark) !important;
    }

    .img-circle {
        border: 3px solid var(--gold-primary);
        border-radius: 50%;
        box-shadow: 0 2px 8px rgba(218, 165, 32, 0.2);
    }

    .store-logo-placeholder {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold-primary) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
    }

    .store-logo-placeholder i {
        color: var(--gold-dark);
        font-size: 1.2rem;
    }

    .pagination .page-link {
        color: var(--gold-dark);
        border: 1px solid var(--gold-light);
        background: var(--white);
        margin: 0 2px;
        border-radius: 8px;
    }

    .pagination .page-link:hover {
        background: var(--gold-primary);
        color: var(--white);
        border-color: var(--gold-primary);
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-secondary) 100%);
        border-color: var(--gold-primary);
        color: var(--white);
    }

    .filter-section {
        background: linear-gradient(135deg, var(--white) 0%, var(--gold-light) 100%);
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .no-stores-message {
        text-align: center;
        padding: 3rem;
        color: var(--text-muted);
        font-size: 1.1rem;
    }

    .store-info {
        display: flex;
        align-items: center;
    }

    .store-details {
        margin-left: 1rem;
    }

    .store-name {
        font-weight: 700;
        color: var(--gold-dark);
        font-size: 1.1rem;
        margin-bottom: 0.25rem;
    }

    .store-description {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .contact-info {
        font-size: 0.9rem;
    }

    .contact-info i {
        color: var(--gold-primary);
        margin-right: 0.5rem;
    }

    .contact-info a {
        color: var(--gold-dark);
        text-decoration: none;
    }

    .contact-info a:hover {
        color: var(--gold-primary);
        text-decoration: underline;
    }

    .seller-info a {
        color: var(--gold-dark);
        font-weight: 600;
        text-decoration: none;
    }

    .seller-info a:hover {
        color: var(--gold-primary);
        text-decoration: underline;
    }
</style>

<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-store mr-3"></i>Stores Management
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Stores</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Success Message -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            <!-- Filter and Search Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter mr-2"></i>Filter & Search
                    </h3>
                </div>
                <div class="card-body filter-section">
                    <form method="GET" action="{{ route('admin.stores.index') }}">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="seller_status">
                                        <i class="fas fa-user-check mr-1"></i>Seller Status
                                    </label>
                                    <select class="form-control" id="seller_status" name="seller_status">
                                        <option value="">All Sellers</option>
                                        <option value="approved" {{ request('seller_status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="pending" {{ request('seller_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="seller_id">
                                        <i class="fas fa-user mr-1"></i>Specific Seller
                                    </label>
                                    <select class="form-control" id="seller_id" name="seller_id">
                                        <option value="">All Sellers</option>
                                        @foreach($sellers as $sellerOption)
                                        <option value="{{ $sellerOption->id }}"
                                            {{ request('seller_id') == $sellerOption->id ? 'selected' : '' }}>
                                            {{ $sellerOption->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="search">
                                        <i class="fas fa-search mr-1"></i>Search
                                    </label>
                                    <input type="text" class="form-control" id="search" name="search"
                                        placeholder="Search by store name or description..." value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fas fa-filter mr-1"></i>Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Stores Table Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-2"></i>Stores List
                    </h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag mr-1"></i>ID</th>
                                <th><i class="fas fa-store mr-1"></i>Store Name</th>
                                <th><i class="fas fa-user mr-1"></i>Seller</th>
                                <th><i class="fas fa-check-circle mr-1"></i>Status</th>
                                <th><i class="fas fa-box mr-1"></i>Products</th>
                                <th><i class="fas fa-phone mr-1"></i>Contact</th>
                                <th><i class="fas fa-calendar mr-1"></i>Created</th>
                                <th><i class="fas fa-cogs mr-1"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stores as $store)
                            <tr>
                                <td><strong>{{ $store->id }}</strong></td>
                                <td>
                                    <div class="store-info">
                                        @if($store->logo_url)
                                        <img src="{{ $store->logo_url }}" alt="Logo"
                                            class="img-circle" style="width: 40px; height: 40px;">
                                        @else
                                        <div class="store-logo-placeholder">
                                            <i class="fas fa-store"></i>
                                        </div>
                                        @endif
                                        <div class="store-details">
                                            <div class="store-name">{{ $store->name }}</div>
                                            @if($store->description)
                                            <div class="store-description">{{ Str::limit($store->description, 50) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="seller-info">
                                        @if($store->seller)
                                        <a href="{{ route('admin.sellers.show', $store->seller->id) }}">
                                            <i class="fas fa-user-tie mr-1"></i>{{ $store->seller->name }}
                                        </a>
                                        @else
                                        <span class="text-muted">
                                            <i class="fas fa-user-times mr-1"></i>No seller assigned
                                        </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($store->seller)
                                    @if($store->seller->status == 'approved')
                                    <span class="badge badge-success">
                                        <i class="fas fa-check mr-1"></i>Approved
                                    </span>
                                    @else
                                    <span class="badge badge-warning">
                                        <i class="fas fa-clock mr-1"></i>Pending
                                    </span>
                                    @endif
                                    @else
                                    <span class="badge badge-secondary">
                                        <i class="fas fa-minus mr-1"></i>N/A
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-info">
                                        <i class="fas fa-boxes mr-1"></i>{{ $store->products->count() }}
                                    </span>
                                </td>
                                <td>
                                    <div class="contact-info">
                                        @if($store->phone)
                                        <div class="mb-1">
                                            <i class="fas fa-phone"></i> {{ $store->phone }}
                                        </div>
                                        @endif
                                        @if($store->email)
                                        <div>
                                            <i class="fas fa-envelope"></i>
                                            <a href="mailto:{{ $store->email }}">{{ $store->email }}</a>
                                        </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <i class="fas fa-calendar-alt text-primary mr-1"></i>
                                    {{ $store->created_at->format('M d, Y') }}
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.stores.show', $store) }}"
                                            class="btn btn-info btn-sm" title="View Details">
                                            <i class="fas fa-eye me-1 text-warning"></i>View Details
                                            </a>
                                        </a>
                                       
                                        

                                       
                                        <a href="{{ route('store.show', $store->id) }}"
                                            class="btn btn-warning btn-sm text-white"
                                            title="زيارة المتجر" target="_blank">
                                            <i class="fas fa-external-link-alt me-1"></i>visit Store 
                                        </a>


                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="no-stores-message">
                                    <i class="fas fa-store-slash fa-3x text-muted mb-3"></i>
                                    <div>No stores found matching your criteria.</div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($stores->hasPages())
                <div class="card-footer clearfix">
                    {{ $stores->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection