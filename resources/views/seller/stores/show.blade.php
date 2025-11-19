@extends('layouts.seller.app')



@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Store Details</h5>
                    <div>
                        <a href="{{ route('seller.stores.edit', $store->id) }}" class="btn btn-primary btn-sm">Edit Store</a>
                        <a href="{{ route('seller.stores.index') }}" class="btn btn-secondary btn-sm">Back to Stores</a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-3">
                            @if($store->logo_url)
                                <img src="{{ $store->logo_url }}" alt="{{ $store->name }} Logo" class="img-fluid rounded">
                            @else
                                <div class="bg-light p-5 rounded">
                                    <p class="text-muted mb-0">No Logo Available</p>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h3 class="mb-3">{{ $store->name }}</h3>
                            <p><strong>Created:</strong> {{ $store->created_at->format('F d, Y') }}</p>
                            <p><strong>Last Updated:</strong> {{ $store->updated_at->format('F d, Y') }}</p>
                            
                            <div class="mb-4">
                                <h5>Description</h5>
                                <p>{{ $store->description }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mt-4">
                        <h5>Store Products ({{ $store->products->count() }})</h5>
                        
                        @if($store->products->count() > 0)
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($store->products as $product)
                                            <tr>
                                                <td>
                                                    @if($product->image_url)
                                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="height: 40px; width: 40px;" class="img-thumbnail">
                                                    @else
                                                        <div class="bg-light text-center p-1">No Image</div>
                                                    @endif
                                                </td>
                                                <td>{{ $product->name }}</td>
                                                <td>${{ number_format($product->price, 2) }}</td>
                                                <td>
                                                    <a href="{{ route('seller.products.edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                No products in this store yet. 
                                <a href="{{ route('seller.products.create') }}">Add a product</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection