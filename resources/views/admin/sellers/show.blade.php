@extends('layouts.admin.app')

@section('content')

@section('content')
<div class="content-wrapper" style="background: linear-gradient(135deg, #fdfbf7 0%, #fff8e7 100%);">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0" style="color: #b8860b; font-weight: 600;">Seller Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right" style="background: rgba(184, 134, 11, 0.1); border-radius: 20px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #b8860b; text-decoration: none;">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.sellers.index') }}" style="color: #b8860b; text-decoration: none;">Sellers</a></li>
                        <li class="breadcrumb-item active" style="color: #8b6914;">{{ $seller->name }}</li>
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
                <div class="alert alert-dismissible fade show" role="alert" style="background: linear-gradient(135deg, #ffd700, #ffed4e); border: 1px solid #b8860b; color: #8b6914; border-radius: 10px;">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: #8b6914;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="row">
                <!-- Seller Information -->
                <div class="col-md-4">
                    <div class="card" style="background: white; border: 2px solid #ffd700; border-radius: 15px; box-shadow: 0 8px 25px rgba(184, 134, 11, 0.2);">
                        <div class="card-body box-profile" style="padding: 2rem;">
                            <div class="text-center mb-4">
                                <div style="background: linear-gradient(135deg, #ffd700, #ffed4e); border-radius: 50%; width: 100px; height: 100px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                    <i class="fas fa-user-circle" style="font-size: 4rem; color: white;"></i>
                                </div>
                            </div>
                            <h3 class="profile-username text-center" style="color: #b8860b; font-weight: 600; margin-bottom: 0.5rem;">{{ $seller->name }}</h3>
                            <p class="text-center mb-4">
                                @if($seller->is_approved)
                                    <span class="badge" style="background: linear-gradient(135deg, #ffd700, #ffed4e); color: #8b6914; padding: 8px 16px; border-radius: 20px; font-weight: 500;">✓ Approved Seller</span>
                                @else
                                    <span class="badge" style="background: linear-gradient(135deg, #fff2cc, #ffe066); color: #cc8800; padding: 8px 16px; border-radius: 20px; font-weight: 500;">⏳ Pending Approval</span>
                                @endif
                            </p>

                            <div style="background: #fdfbf7; border-radius: 10px; padding: 1rem; margin-bottom: 2rem;">
                                <div class="mb-3 pb-3" style="border-bottom: 1px solid #f0e68c;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span style="color: #b8860b; font-weight: 600;"><i class="fas fa-envelope mr-2"></i>Email</span>
                                        <a href="mailto:{{ $seller->email }}" style="color: #8b6914; text-decoration: none;">{{ $seller->email }}</a>
                                    </div>
                                </div>
                                <div class="mb-3 pb-3" style="border-bottom: 1px solid #f0e68c;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span style="color: #b8860b; font-weight: 600;"><i class="fas fa-phone mr-2"></i>Phone</span>
                                        <span style="color: #8b6914;">{{ $seller->phone ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span style="color: #b8860b; font-weight: 600;"><i class="fas fa-map-marker-alt mr-2"></i>Address</span>
                                        <span style="color: #8b6914;">{{ $seller->address ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center">
                                <form method="POST" action="{{ route('admin.sellers.toggle-status', $seller) }}" 
                                      style="display: inline-block;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="btn mb-2"
                                            style="background: {{ $seller->is_approved ? 'linear-gradient(135deg, #dc3545, #c82333)' : 'linear-gradient(135deg, #ffd700, #ffed4e)' }}; 
                                                   color: {{ $seller->is_approved ? 'white' : '#8b6914' }}; 
                                                   border: none; 
                                                   padding: 10px 20px; 
                                                   border-radius: 25px; 
                                                   font-weight: 600;
                                                   box-shadow: 0 4px 15px rgba(184, 134, 11, 0.3);"
                                            onclick="return confirm('Are you sure you want to {{ $seller->is_approved ? 'reject' : 'approve' }} this seller?')">
                                        <i class="fas {{ $seller->is_approved ? 'fa-times' : 'fa-check' }} mr-2"></i>
                                        {{ $seller->is_approved ? 'Reject Seller' : 'Approve Seller' }}
                                    </button>
                                </form>
                                <br>
                                <a href="{{ route('admin.sellers.index') }}" 
                                   class="btn"
                                   style="background: white; 
                                          color: #b8860b; 
                                          border: 2px solid #ffd700; 
                                          padding: 10px 20px; 
                                          border-radius: 25px; 
                                          text-decoration: none; 
                                          font-weight: 600;">
                                    <i class="fas fa-arrow-left mr-2"></i> Back to List
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics and Details -->
                <div class="col-md-8">
                    <!-- Statistics Row -->
                    <div class="row mb-4">
                        <div class="col-lg-3 col-6">
                            <div class="small-box" style="background: linear-gradient(135deg, #ffd700, #ffed4e); border-radius: 15px; box-shadow: 0 6px 20px rgba(184, 134, 11, 0.3);">
                                <div class="inner" style="color: white; padding: 1.5rem;">
                                    <h3 style="font-weight: 700; margin-bottom: 0.5rem;">{{ $totalStores }}</h3>
                                    <p style="font-weight: 500; margin: 0;">Total Stores</p>
                                </div>
                                <div class="icon" style="position: absolute; top: 20px; right: 20px;">
                                    <i class="fas fa-store" style="font-size: 2rem; color: rgba(255, 255, 255, 0.7);"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="small-box" style="background: linear-gradient(135deg, #ffed4e, #fff59d); border-radius: 15px; box-shadow: 0 6px 20px rgba(184, 134, 11, 0.3);">
                                <div class="inner" style="color: #8b6914; padding: 1.5rem;">
                                    <h3 style="font-weight: 700; margin-bottom: 0.5rem;">{{ $totalProducts }}</h3>
                                    <p style="font-weight: 500; margin: 0;">Total Products</p>
                                </div>
                                <div class="icon" style="position: absolute; top: 20px; right: 20px;">
                                    <i class="fas fa-box" style="font-size: 2rem; color: rgba(139, 105, 20, 0.5);"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="small-box" style="background: linear-gradient(135deg, #fff59d, #ffeb3b); border-radius: 15px; box-shadow: 0 6px 20px rgba(184, 134, 11, 0.3);">
                                <div class="inner" style="color: #8b6914; padding: 1.5rem;">
                                    <h3 style="font-weight: 700; margin-bottom: 0.5rem;">{{ $totalOrders }}</h3>
                                    <p style="font-weight: 500; margin: 0;">Total Orders</p>
                                </div>
                                <div class="icon" style="position: absolute; top: 20px; right: 20px;">
                                    <i class="fas fa-shopping-cart" style="font-size: 2rem; color: rgba(139, 105, 20, 0.5);"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="small-box" style="background: linear-gradient(135deg, #b8860b, #daa520); border-radius: 15px; box-shadow: 0 6px 20px rgba(184, 134, 11, 0.3);">
                                
                                <div class="icon" style="position: absolute; top: 20px; right: 20px;">
                                    <i class="fas fa-calendar" style="font-size: 2rem; color: rgba(255, 255, 255, 0.7);"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stores List -->
                    @if($seller->stores->count() > 0)
                        <div class="card mb-4" style="background: white; border: 2px solid #ffd700; border-radius: 15px; box-shadow: 0 6px 20px rgba(184, 134, 11, 0.2);">
                            <div class="card-header" style="background: linear-gradient(135deg, #ffd700, #ffed4e); border-radius: 13px 13px 0 0; border: none;">
                                <h3 class="card-title" style="color: white; font-weight: 600; margin: 0;">
                                    <i class="fas fa-store mr-2"></i>Seller's Stores
                                </h3>
                            </div>
                            <div class="card-body" style="padding: 2rem;">
                                <div class="row">
                                    @foreach($seller->stores as $store)
                                        <div class="col-md-6 mb-3">
                                            <div class="card" style="background: #fdfbf7; border: 1px solid #f0e68c; border-radius: 10px; transition: all 0.3s ease;">
                                                <div class="card-body" style="padding: 1.5rem;">
                                                    <h5 class="card-title" style="color: #b8860b; font-weight: 600;">{{ $store->name }}</h5>
                                                    <p class="card-text" style="color: #8b6914;">{{ Str::limit($store->description, 100) }}</p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <small style="color: #b8860b; font-weight: 500;">
                                                            <i class="fas fa-box mr-1"></i>Products: {{ $store->products->count() }}
                                                        </small>
                                                        <a href="{{ route('admin.stores.show', $store) }}" 
                                                           class="btn btn-sm"
                                                           style="background: linear-gradient(135deg, #ffd700, #ffed4e); 
                                                                  color: white; 
                                                                  border: none; 
                                                                  padding: 6px 12px; 
                                                                  border-radius: 15px; 
                                                                  text-decoration: none; 
                                                                  font-weight: 500;">
                                                            View Store
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Recent Products -->
                    @if($seller->products->count() > 0)
                        <div class="card" style="background: white; border: 2px solid #ffd700; border-radius: 15px; box-shadow: 0 6px 20px rgba(184, 134, 11, 0.2);">
                            <div class="card-header" style="background: linear-gradient(135deg, #ffd700, #ffed4e); border-radius: 13px 13px 0 0; border: none;">
                                <h3 class="card-title" style="color: white; font-weight: 600; margin: 0;">
                                    <i class="fas fa-box mr-2"></i>Recent Products
                                </h3>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table class="table table-hover text-nowrap" style="margin: 0;">
                                    <thead style="background: #fdfbf7;">
                                        <tr>
                                            <th style="color: #b8860b; font-weight: 600; padding: 1rem;">Product Name</th>
                                            <th style="color: #b8860b; font-weight: 600; padding: 1rem;">Category</th>
                                            <th style="color: #b8860b; font-weight: 600; padding: 1rem;">Price</th>
                                            <th style="color: #b8860b; font-weight: 600; padding: 1rem;">Store</th>
                                            <th style="color: #b8860b; font-weight: 600; padding: 1rem;">Created</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($seller->products->take(10) as $product)
                                            <tr style="border-bottom: 1px solid #f0e68c;">
                                                <td style="color: #8b6914; padding: 1rem; font-weight: 500;">{{ $product->name }}</td>
                                                <td style="color: #8b6914; padding: 1rem;">{{ $product->category->name ?? 'N/A' }}</td>
                                                <td style="color: #b8860b; padding: 1rem; font-weight: 600;">${{ number_format($product->price, 2) }}</td>
                                                <td style="color: #8b6914; padding: 1rem;">{{ $product->store->name ?? 'N/A' }}</td>
                                                <td style="color: #8b6914; padding: 1rem;">{{ $product->created_at->format('M d, Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if($seller->products->count() > 10)
                                <div class="card-footer text-center" style="background: #fdfbf7; border-radius: 0 0 13px 13px; border: none;">
                                    <span style="color: #b8860b; font-weight: 500;">Showing 10 of {{ $seller->products->count() }} products</span>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>

<style>
/* Hover effects */
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(184, 134, 11, 0.3) !important;
}

.small-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(184, 134, 11, 0.4) !important;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(184, 134, 11, 0.4) !important;
}

/* Table row hover */
.table-hover tbody tr:hover {
    background-color: rgba(255, 215, 0, 0.1) !important;
}

/* Breadcrumb hover */
.breadcrumb a:hover {
    color: #8b6914 !important;
}
</style>
@endsection