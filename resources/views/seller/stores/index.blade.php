@extends('layouts.seller.app')



@section('content')
<style>
    .modern-container {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }

    .store-card {
        background: linear-gradient(145deg, #ffffff 0%, #fefefe 100%);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(212, 175, 55, 0.1);
        border: 1px solid rgba(212, 175, 55, 0.1);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .store-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(212, 175, 55, 0.15);
    }

    .card-header-modern {
        background: linear-gradient(135deg, #d4af37 0%, #f4e197 100%);
        color: white;
        padding: 2rem;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .card-header-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .card-header-modern:hover::before {
        left: 100%;
    }

    .card-title {
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .btn-gold {
        background: linear-gradient(135deg, #d4af37 0%, #f4e197 100%);
        color: white;
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 50px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    .btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
        color: white;
    }

    .modern-table {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .modern-table thead {
        background: linear-gradient(135deg, #d4af37 0%, #f4e197 100%);
        color: white;
    }

    .modern-table thead th {
        padding: 1.5rem 1rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
        font-size: 0.9rem;
    }

    .modern-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(212, 175, 55, 0.1);
    }

    .modern-table tbody tr:hover {
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.05) 0%, rgba(244, 225, 151, 0.05) 100%);
        transform: scale(1.01);
    }

    .modern-table tbody td {
        padding: 1.5rem 1rem;
        vertical-align: middle;
        border: none;
    }

    .store-logo {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        object-fit: cover;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.2);
        transition: all 0.3s ease;
    }

    .store-logo:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
    }

    .no-logo {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-size: 0.8rem;
        font-weight: 600;
        border: 2px dashed rgba(212, 175, 55, 0.3);
    }

    .product-count {
        background: linear-gradient(135deg, #d4af37 0%, #f4e197 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        display: inline-block;
        min-width: 60px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .btn-action {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        border: none;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .btn-view {
        background: linear-gradient(135deg, #17a2b8 0%, #20c997 100%);
        color: white;
    }

    .btn-edit {
        background: linear-gradient(135deg, #d4af37 0%, #f4e197 100%);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, #dc3545 0%, #fd7e8f 100%);
        color: white;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        color: white;
        text-decoration: none;
    }

    .alert-modern {
        border-radius: 15px;
        border: none;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
        border-left: 5px solid #28a745;
    }

    .alert-danger {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
        border-left: 5px solid #dc3545;
    }

    .alert-info {
        background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
        color: #0c5460;
        border-left: 5px solid #d4af37;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .empty-state-icon {
        font-size: 4rem;
        color: #d4af37;
        margin-bottom: 1rem;
    }

    .empty-state h3 {
        color: #333;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .empty-state p {
        color: #6c757d;
        margin-bottom: 2rem;
    }

    @media (max-width: 768px) {
        .card-header-modern {
            padding: 1.5rem;
        }
        
        .card-title {
            font-size: 1.5rem;
        }
        
        .modern-table {
            font-size: 0.9rem;
        }
        
        .action-buttons {
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .btn-action {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="modern-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="store-card">
                    <div class="card-header-modern d-flex justify-content-between align-items-center flex-wrap">
                        <h1 class="card-title">✨ My Premium Stores</h1>
                        <a href="{{ route('seller.stores.create') }}" class="btn btn-gold">
                            <i class="fas fa-plus me-2"></i>Create New Store
                        </a>
                    </div>

                    <div class="card-body p-0">
                        @if (session('success'))
                            <div class="mx-4 mt-4">
                                <div class="alert alert-success alert-modern" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                </div>
                            </div>
                        @endif
                        
                        @if (session('error'))
                            <div class="mx-4 mt-4">
                                <div class="alert alert-danger alert-modern" role="alert">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                                </div>
                            </div>
                        @endif

                        @if($stores->count() > 0)
                            <div class="p-4">
                                <div class="table-responsive">
                                    <table class="table modern-table mb-0">
                                        <thead>
                                            <tr>
                                                <th><i class="fas fa-image me-2"></i>Logo</th>
                                                <th><i class="fas fa-store me-2"></i>Store Name</th>
                                                <th><i class="fas fa-box me-2"></i>Products</th>
                                                <th><i class="fas fa-calendar me-2"></i>Created</th>
                                                <th><i class="fas fa-cog me-2"></i>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($stores as $store)
                                                <tr>
                                                    <td>
                                                        @if($store->logo_url)
                                                            <img src="{{ $store->logo_url }}" alt="{{ $store->name }} Logo" class="store-logo">
                                                        @else
                                                            <div class="no-logo">No Logo</div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="fw-bold text-dark">{{ $store->name }}</div>
                                                    </td>
                                                    <td>
                                                        <span class="product-count">{{ $store->products->count() }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-muted">{{ $store->created_at ? $store->created_at->format('M d, Y') : 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="action-buttons">
                                                            <a href="{{ route('seller.stores.show', $store->id) }}" class="btn-action btn-view">
                                                                <i class="fas fa-eye"></i> View
                                                            </a>
                                                            <a href="{{ route('seller.stores.edit', $store->id) }}" class="btn-action btn-edit">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </a>
                                                            <form action="{{ route('seller.stores.destroy', $store->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn-action btn-delete" onclick="return confirm('Are you sure you want to delete this store? This action cannot be undone.')">
                                                                    <i class="fas fa-trash"></i> Delete
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @else
                            <div class="p-4">
                                <div class="empty-state">
                                    <div class="empty-state-icon">🏪</div>
                                    <h3>No Stores Yet</h3>
                                    <p>Start building your business empire by creating your first premium store.</p>
                                    <a href="{{ route('seller.stores.create') }}" class="btn btn-gold">
                                        <i class="fas fa-plus me-2"></i>Create Your First Store
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection