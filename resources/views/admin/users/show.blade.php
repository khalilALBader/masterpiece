@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper" style="background: linear-gradient(135deg, #fdfbf7 0%, #fff8e7 100%);">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0" style="color: #b8860b; font-weight: 600;">User Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right" style="background: rgba(184, 134, 11, 0.1); border-radius: 20px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #b8860b; text-decoration: none;">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" style="color: #b8860b; text-decoration: none;">Users</a></li>
                        <li class="breadcrumb-item active" style="color: #8b6914;">{{ $user->name }}</li>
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
                <!-- User Information -->
                <div class="col-md-4">
                    <div class="card" style="background: white; border: 2px solid #ffd700; border-radius: 15px; box-shadow: 0 8px 25px rgba(184, 134, 11, 0.2);">
                        <div class="card-body box-profile" style="padding: 2rem;">
                            <div class="text-center mb-4">
                                <div style="background: linear-gradient(135deg, #ffd700, #ffed4e); border-radius: 50%; width: 100px; height: 100px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                    <i class="fas fa-user-circle" style="font-size: 4rem; color: white;"></i>
                                </div>
                            </div>
                            <h3 class="profile-username text-center" style="color: #b8860b; font-weight: 600; margin-bottom: 0.5rem;">{{ $user->name }}</h3>
                            <p class="text-center mb-4">
                                @if($user->email_verified_at)
                                    <span class="badge" style="background: linear-gradient(135deg, #ffd700, #ffed4e); color: #8b6914; padding: 8px 16px; border-radius: 20px; font-weight: 500;">✓ Verified User</span>
                                @else
                                    <span class="badge" style="background: linear-gradient(135deg, #fff2cc, #ffe066); color: #cc8800; padding: 8px 16px; border-radius: 20px; font-weight: 500;">⏳ Unverified</span>
                                @endif
                            </p>

                            <div style="background: #fdfbf7; border-radius: 10px; padding: 1rem; margin-bottom: 2rem;">
                                <div class="mb-3 pb-3" style="border-bottom: 1px solid #f0e68c;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span style="color: #b8860b; font-weight: 600;"><i class="fas fa-envelope mr-2"></i>Email</span>
                                        <a href="mailto:{{ $user->email }}" style="color: #8b6914; text-decoration: none;">{{ $user->email }}</a>
                                    </div>
                                </div>
                                <div class="mb-3 pb-3" style="border-bottom: 1px solid #f0e68c;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span style="color: #b8860b; font-weight: 600;"><i class="fas fa-calendar mr-2"></i>Member Since</span>
                                        <span style="color: #8b6914;">{{ $user->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                                <div class="mb-3 pb-3" style="border-bottom: 1px solid #f0e68c;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span style="color: #b8860b; font-weight: 600;"><i class="fas fa-shopping-cart mr-2"></i>Total Orders</span>
                                        <span style="color: #8b6914;">{{ $user->orders->count() }}</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span style="color: #b8860b; font-weight: 600;"><i class="fas fa-dollar-sign mr-2"></i>Total Spent</span>
                                        <span style="color: #8b6914;">${{ number_format($user->orders->sum('total_price'), 2) }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center">
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
                                      style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn mb-2"
                                            style="background: linear-gradient(135deg, #dc3545, #c82333); 
                                                   color: white; 
                                                   border: none; 
                                                   padding: 10px 20px; 
                                                   border-radius: 25px; 
                                                   font-weight: 600;
                                                   box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);"
                                            onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                        <i class="fas fa-trash mr-2"></i>
                                        Delete User
                                    </button>
                                </form>
                                <br>
                                <a href="{{ route('admin.users.index') }}" 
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
                                    <h3 style="font-weight: 700; margin-bottom: 0.5rem;">{{ $user->orders->count() }}</h3>
                                    <p style="font-weight: 500; margin: 0;">Total Orders</p>
                                </div>
                                <div class="icon" style="position: absolute; top: 20px; right: 20px;">
                                    <i class="fas fa-shopping-cart" style="font-size: 2rem; color: rgba(255, 255, 255, 0.7);"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="small-box" style="background: linear-gradient(135deg, #ffed4e, #fff59d); border-radius: 15px; box-shadow: 0 6px 20px rgba(184, 134, 11, 0.3);">
                                <div class="inner" style="color: #8b6914; padding: 1.5rem;">
                                    
                                    <h3 style="font-weight: 700; margin-bottom: 0.5rem;">${{ number_format($user->orders->where('status', 'delivered')->sum('total_price'), 0) }}</h3>
                                    <p style="font-weight: 500; margin: 0;">Total Spent</p>
                                </div>
                                <div class="icon" style="position: absolute; top: 20px; right: 20px;">
                                    <i class="fas fa-dollar-sign" style="font-size: 2rem; color: rgba(139, 105, 20, 0.5);"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="small-box" style="background: linear-gradient(135deg, #fff59d, #ffeb3b); border-radius: 15px; box-shadow: 0 6px 20px rgba(184, 134, 11, 0.3);">
                                <div class="inner" style="color: #8b6914; padding: 1.5rem;">
                                    <h3 style="font-weight: 700; margin-bottom: 0.5rem;">{{ $user->orders->where('status', 'completed')->count() }}</h3>
                                    <p style="font-weight: 500; margin: 0;">Completed</p>
                                </div>
                                <div class="icon" style="position: absolute; top: 20px; right: 20px;">
                                    <i class="fas fa-check-circle" style="font-size: 2rem; color: rgba(139, 105, 20, 0.5);"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="small-box" style="background: linear-gradient(135deg, #b8860b, #daa520); border-radius: 15px; box-shadow: 0 6px 20px rgba(184, 134, 11, 0.3);">
                                <div class="inner" style="color: white; padding: 1.5rem;">
                                    <h3 style="font-weight: 700; margin-bottom: 0.5rem;">{{ $user->orders->where('status', 'pending')->count() }}</h3>
                                    <p style="font-weight: 500; margin: 0;">Pending</p>
                                </div>
                                <div class="icon" style="position: absolute; top: 20px; right: 20px;">
                                    <i class="fas fa-clock" style="font-size: 2rem; color: rgba(255, 255, 255, 0.7);"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order History -->
                    @if($user->orders->count() > 0)
                        <div class="card" style="background: white; border: 2px solid #ffd700; border-radius: 15px; box-shadow: 0 6px 20px rgba(184, 134, 11, 0.2);">
                            <div class="card-header" style="background: linear-gradient(135deg, #ffd700, #ffed4e); border-radius: 13px 13px 0 0; border: none;">
                                <h3 class="card-title" style="color: white; font-weight: 600; margin: 0;">
                                    <i class="fas fa-shopping-bag mr-2"></i>Order History
                                </h3>
                            </div>
                            <div class="card-body" style="padding: 2rem;">
                                <div class="row">
                                    @foreach($user->orders->take(6) as $order)
                                        <div class="col-md-6 mb-4">
                                            <div class="card" style="background: #fdfbf7; border: 1px solid #f0e68c; border-radius: 10px; transition: all 0.3s ease;">
                                                <div class="card-body" style="padding: 1.5rem;">
                                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                                        <div>
                                                            <h5 class="card-title" style="color: #b8860b; font-weight: 600; margin-bottom: 0.5rem;">Order #{{ $order->id }}</h5>
                                                            <p class="text-muted mb-0" style="font-size: 0.875rem;">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                                                        </div>
                                                        <span class="badge" style="
                                                            @if($order->status == 'completed') background: linear-gradient(135deg, #28a745, #20c997); 
                                                            @elseif($order->status == 'pending') background: linear-gradient(135deg, #ffc107, #ffed4e); 
                                                            @elseif($order->status == 'cancelled') background: linear-gradient(135deg, #dc3545, #c82333);
                                                            @else background: linear-gradient(135deg, #6c757d, #495057); @endif
                                                            color: white; padding: 6px 12px; border-radius: 15px; font-weight: 500; font-size: 0.75rem;">
                                                            {{ ucfirst($order->status) }}
                                                        </span>
                                                    </div>
                                                    
                                                    @if($order->store)
                                                    <div class="mb-2">
                                                        <small style="color: #b8860b; font-weight: 500;">
                                                            <i class="fas fa-store mr-1"></i>{{ $order->store->name }}
                                                        </small>
                                                    </div>
                                                    @endif
                                                    
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <p class="mb-0" style="color: #8b6914; font-weight: 500;">
                                                                <i class="fas fa-box mr-1"></i>{{ $order->orderItems->count() }} items
                                                            </p>
                                                        </div>
                                                        <div class="text-right">
                                                            <h5 class="mb-0" style="color: #b8860b; font-weight: 700;">${{ number_format($order->total_price, 2) }}</h5>
                                                        </div>
                                                    </div>
                                                    
                                                    @if($order->orderItems->count() > 0)
                                                    <div class="mt-3 pt-3" style="border-top: 1px solid #f0e68c;">
                                                        <div class="order-items" style="max-height: 120px; overflow-y: auto;">
                                                            @foreach($order->orderItems->take(3) as $item)
                                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                                <small style="color: #8b6914;">
                                                                    {{ $item->product->name ?? 'Product #' . $item->product_id }} ({{ $item->quantity }}x)
                                                                </small>
                                                                <small style="color: #b8860b; font-weight: 500;">${{ number_format($item->price * $item->quantity, 2) }}</small>
                                                            </div>
                                                            @endforeach
                                                            @if($order->orderItems->count() > 3)
                                                            <small style="color: #8b6914; font-style: italic;">+{{ $order->orderItems->count() - 3 }} more items</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @if($user->orders->count() > 6)
                                <div class="text-center mt-3">
                                    <span style="color: #b8860b; font-weight: 500;">Showing 6 of {{ $user->orders->count() }} orders</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="card" style="background: white; border: 2px solid #ffd700; border-radius: 15px; box-shadow: 0 6px 20px rgba(184, 134, 11, 0.2);">
                            <div class="card-header" style="background: linear-gradient(135deg, #ffd700, #ffed4e); border-radius: 13px 13px 0 0; border: none;">
                                <h3 class="card-title" style="color: white; font-weight: 600; margin: 0;">
                                    <i class="fas fa-shopping-bag mr-2"></i>Order History
                                </h3>
                            </div>
                            <div class="card-body text-center" style="padding: 3rem;">
                                <div style="background: #fdfbf7; border-radius: 50%; width: 120px; height: 120px; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem;">
                                    <i class="fas fa-shopping-cart" style="font-size: 3rem; color: #b8860b;"></i>
                                </div>
                                <h4 style="color: #b8860b; font-weight: 600; margin-bottom: 1rem;">No Orders Yet</h4>
                                <p style="color: #8b6914; margin: 0;">This user hasn't placed any orders yet.</p>
                            </div>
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

/* Order items scroll */
.order-items::-webkit-scrollbar {
    width: 4px;
}

.order-items::-webkit-scrollbar-track {
    background: #f0e68c;
    border-radius: 2px;
}

.order-items::-webkit-scrollbar-thumb {
    background: #b8860b;
    border-radius: 2px;
}

/* Breadcrumb hover */
.breadcrumb a:hover {
    color: #8b6914 !important;
}
</style>
@endsection