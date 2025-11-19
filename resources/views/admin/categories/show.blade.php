@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper" style="background: linear-gradient(135deg, #fdfbf7 0%, #fff8e7 100%); min-height: 100vh; padding: 20px;">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0" style="color: #b8860b; font-weight: 600;">Category Details: {{ $category->name }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right" style="background: rgba(184, 134, 11, 0.1); border-radius: 20px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #b8860b; text-decoration: none;">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}" style="color: #b8860b; text-decoration: none;">Categories</a></li>
                        <li class="breadcrumb-item active" style="color: #8b6914;">Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card mb-4" style="background: white; border: 2px solid #ffd700; border-radius: 15px; box-shadow: 0 8px 25px rgba(184, 134, 11, 0.2);">
                <div class="card-header" style="background: linear-gradient(135deg, #ffd700, #ffed4e); border-radius: 13px 13px 0 0; color: white;">
                    <h3 class="card-title" style="font-weight: 600;">Category Information</h3>
                </div>
                <div class="card-body" style="padding: 2rem;">
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold" style="color: #b8860b;">ID:</div>
                        <div class="col-md-9" style="color: #8b6914;">{{ $category->id }}</div>
                    </div>
                    <hr style="border-color: #f0e68c;">
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold" style="color: #b8860b;">Name:</div>
                        <div class="col-md-9" style="color: #8b6914;">{{ $category->name }}</div>
                    </div>
                    <hr style="border-color: #f0e68c;">
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold" style="color: #b8860b;">Description:</div>
                        <div class="col-md-9" style="color: #8b6914;">{{ $category->description ?: 'No description available' }}</div>
                    </div>
                    <hr style="border-color: #f0e68c;">
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold" style="color: #b8860b;">Created At:</div>
                        <div class="col-md-9" style="color: #8b6914;">{{ $category->created_at->format('F d, Y h:i A') }}</div>
                    </div>
                    <hr style="border-color: #f0e68c;">
                    <div class="row">
                        <div class="col-md-3 font-weight-bold" style="color: #b8860b;">Updated At:</div>
                        <div class="col-md-9" style="color: #8b6914;">{{ $category->updated_at->format('F d, Y h:i A') }}</div>
                    </div>
                </div>
                <div class="card-footer text-right" style="background: #fdfbf7; border-radius: 0 0 13px 13px;">
                    <div class="btn-group">
                        <a href="{{ route('admin.categories.edit', $category) }}" 
                           class="btn mr-2"
                           style="background: linear-gradient(135deg, #4e7cff, #6a8eff); 
                                  color: white; 
                                  border: none; 
                                  padding: 8px 16px; 
                                  border-radius: 20px; 
                                  font-weight: 500;">
                            Edit
                        </a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn"
                                    style="background: linear-gradient(135deg, #dc3545, #c82333); 
                                           color: white; 
                                           border: none; 
                                           padding: 8px 16px; 
                                           border-radius: 20px; 
                                           font-weight: 500;">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card" style="background: white; border: 2px solid #ffd700; border-radius: 15px; box-shadow: 0 8px 25px rgba(184, 134, 11, 0.2);">
                <div class="card-header" style="background: linear-gradient(135deg, #ffd700, #ffed4e); border-radius: 13px 13px 0 0; color: white;">
                    <h3 class="card-title" style="font-weight: 600;">Products in this Category ({{ $category->products->count() }})</h3>
                </div>
                <div class="card-body">
                    @if($category->products->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead style="background: #fdfbf7;">
                                    <tr>
                                        <th style="color: #b8860b; font-weight: 600; padding: 1rem;">ID</th>
                                        <th style="color: #b8860b; font-weight: 600; padding: 1rem;">Name</th>
                                        <th style="color: #b8860b; font-weight: 600; padding: 1rem;">Price</th>
                                        <th style="color: #b8860b; font-weight: 600; padding: 1rem;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($category->products as $product)
                                        <tr style="border-bottom: 1px solid #f0e68c;">
                                            <td style="color: #8b6914; padding: 1rem;">{{ $product->id }}</td>
                                            <td style="color: #8b6914; padding: 1rem;">{{ $product->name }}</td>
                                            <td style="color: #b8860b; font-weight: 500; padding: 1rem;">${{ number_format($product->price, 2) }}</td>
                                            <td style="padding: 1rem;">
                                                <a href="#" 
                                                   class="btn btn-sm"
                                                   style="background: linear-gradient(135deg, #ffd700, #ffed4e); 
                                                          color: white; 
                                                          border: none; 
                                                          border-radius: 15px;">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert" style="background: #fdfbf7; border: 1px solid #f0e68c; color: #8b6914; border-radius: 10px;">
                            No products found in this category.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(184, 134, 11, 0.3) !important;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(184, 134, 11, 0.4) !important;
    }

    .breadcrumb a:hover {
        color: #8b6914 !important;
        text-decoration: underline;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(255, 215, 0, 0.1) !important;
    }
</style>
@endsection