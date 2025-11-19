@extends('layouts.seller.app')

@section('content')
<style>
    .gold-card {
        background: linear-gradient(135deg, #ffffff 0%, #fdfbf7 100%);
        border: 2px solid #d4af37;
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.15);
    }
    
    .gold-header {
        background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
        color: white;
        border-bottom: 3px solid #b8941f;
    }
    
    .btn-gold {
        background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }
    
    .btn-gold:hover {
        background: linear-gradient(135deg, #b8941f 0%, #9a7a1a 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
        color: white;
    }
    
    .btn-gold-danger {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
    }
    
    .btn-gold-danger:hover {
        background: linear-gradient(135deg, #c82333 0%, #a71e2a 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
        color: white;
    }
    
    .gold-text {
        color: #b8941f;
        font-weight: 600;
    }
    
    .price-highlight {
        background: linear-gradient(135deg, #fff9e6 0%, #fef7d9 100%);
        border-left: 4px solid #d4af37;
        padding: 10px 15px;
        border-radius: 5px;
        margin: 10px 0;
    }
    
    .info-section {
        background: rgba(212, 175, 55, 0.05);
        border-radius: 8px;
        padding: 20px;
        margin: 15px 0;
    }
    
    .no-image-placeholder {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 2px dashed #d4af37;
        color: #b8941f;
        font-weight: 600;
    }
    
    .product-image {
        border: 3px solid #d4af37;
        border-radius: 10px;
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.2);
    }
    
    .container {
        background: linear-gradient(135deg, #fafafa 0%, #ffffff 100%);
        min-height: 100vh;
        padding: 20px 15px;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card gold-card">
                <div class="card-header gold-header d-flex justify-content-between align-items-center">
                    <h1 class="mb-0" style="text-shadow: 0 2px 4px rgba(0,0,0,0.3);">{{ $product->name }}</h1>
                    <div>
                        <a href="{{ route('seller.products.edit', $product->id) }}" class="btn btn-gold me-2">
                            <i class="fas fa-edit me-1"></i>Edit Product
                        </a>
                        <form action="{{ route('seller.products.destroy', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-gold-danger" onclick="return confirm('Are you sure you want to delete this product?')">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card-body" style="background: white;">
                    <div class="row">
                        <div class="col-md-5">
                            @if($product->image_url)
                                <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" class="img-fluid product-image mb-3">
                            @else
                                <div class="text-center p-5 no-image-placeholder mb-3 rounded">
                                    <i class="fas fa-image fa-3x mb-3" style="color: #d4af37;"></i>
                                    <br>No image available
                                </div>
                            @endif
                        </div>
                        <div class="col-md-7">
                            <div class="price-highlight">
                                <h3 class="gold-text mb-0">
                                    <i class="fas fa-dollar-sign"></i>{{ number_format($product->price, 2) }}
                                </h3>
                            </div>
                            
                            <div class="info-section">
                                <div class="row">
                                    <div class="col-sm-6 mb-3">
                                        <p class="mb-1"><strong class="gold-text">Category:</strong></p>
                                        <span class="badge" style="background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%); color: white; font-size: 0.9em;">
                                            {{ $product->category->name }}
                                        </span>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <p class="mb-1"><strong class="gold-text">Store:</strong></p>
                                        <span class="badge" style="background: linear-gradient(135deg, #6c757d 0%, #495057 100%); color: white; font-size: 0.9em;">
                                            {{ $product->store->name }}
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <h5 class="gold-text mb-3">
                                        <i class="fas fa-align-left me-2"></i>Product Description
                                    </h5>
                                    <div style="background: white; padding: 20px; border-radius: 8px; border-left: 4px solid #d4af37; line-height: 1.6;">
                                        {{ $product->description }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection