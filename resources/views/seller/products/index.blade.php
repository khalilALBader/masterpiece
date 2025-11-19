@extends('layouts.seller.app')

@section('content')
<style>
    .gold-theme {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #333;
    }
    
    .gold-card {
        background: white;
        border: 2px solid #ffd700;
        box-shadow: 0 8px 32px rgba(255, 215, 0, 0.2);
        border-radius: 15px;
    }
    
    .gold-header {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #333;
        font-weight: bold;
        border-radius: 13px 13px 0 0;
        padding: 20px;
    }
    
    .gold-btn {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        border: none;
        color: #333;
        font-weight: bold;
        transition: all 0.3s ease;
        border-radius: 8px;
    }
    
    .gold-btn:hover {
        background: linear-gradient(135deg, #ffed4e 0%, #ffd700 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 215, 0, 0.4);
        color: #333;
    }
    
    .search-container {
        background: white;
        border: 2px solid #ffd700;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 16px rgba(255, 215, 0, 0.1);
    }
    
    .search-input {
        border: 2px solid #ffd700;
        border-radius: 8px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }
    
    .search-input:focus {
        border-color: #ffed4e;
        box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
        outline: none;
    }
    
    .gold-table {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(255, 215, 0, 0.1);
    }
    
    .gold-table thead {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #333;
    }
    
    .gold-table thead th {
        font-weight: bold;
        padding: 15px;
        border: none;
    }
    
    .gold-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    }
    
    .gold-table tbody tr:hover {
        background: rgba(255, 215, 0, 0.05);
        transform: scale(1.01);
    }
    
    .gold-table tbody td {
        padding: 15px;
        vertical-align: middle;
    }
    
    .product-image {
        border: 2px solid #ffd700;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .product-image:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);
    }
    
    .no-image-placeholder {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #333;
        font-weight: bold;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
    }
    
    .btn-group .btn {
        margin: 0 2px;
        border-radius: 6px;
    }
    
    .alert-gold {
        background: rgba(255, 215, 0, 0.1);
        border: 1px solid #ffd700;
        color: #333;
        border-radius: 8px;
    }
    
    .page-header {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #333;
        padding: 30px 0;
        margin-bottom: 30px;
        border-radius: 15px;
        text-align: center;
    }
    
    .stats-card {
        background: white;
        border: 2px solid #ffd700;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        text-align: center;
        transition: all 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(255, 215, 0, 0.2);
    }
    
    .stats-number {
        font-size: 2.5rem;
        font-weight: bold;
        color: #ffd700;
    }
    
    .filter-badge {
        background: #ffd700;
        color: #333;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        margin: 2px;
        display: inline-block;
    }
</style>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="display-4 mb-0">✨ My Products Dashboard </h1>
        
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $products->count() }}</div>
                <div>Total Products</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">${{ number_format($products->sum('price'), 2) }}</div>
                <div>Total Value</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $products->where('created_at', '>=', now()->subDays(30))->count() }}</div>
                <div>Added This Month</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $products->groupBy('store_id')->count() }}</div>
                <div>Active Stores</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="gold-card">
                <div class="gold-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">🏆 Product Management Center</h4>
                    <a href="{{ route('seller.products.create') }}" class="btn gold-btn">
                        <i class="fas fa-plus"></i> Add New Product
                    </a>
                </div>
                
                <div class="card-body p-4">
                    @if (session('status'))
                        <div class="alert alert-success alert-gold">
                            <i class="fas fa-check-circle"></i> {{ session('status') }}
                        </div>
                    @endif
                    
                    @if (session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                        </div>
                    @endif

                    <!-- Advanced Search Container -->
                    <div class="search-container">
                        <h5 class="mb-3"><i class="fas fa-search"></i> Advanced Search & Filters</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="searchName" class="form-label">Product Name</label>
                                    <input type="text" class="form-control search-input" id="searchName" placeholder="Search by product name...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="searchStore" class="form-label">Store</label>
                                    <select class="form-control search-input" id="searchStore">
                                        <option value="">All Stores</option>
                                        @foreach($products->groupBy('store.name') as $storeName => $storeProducts)
                                            <option value="{{ $storeName }}">{{ $storeName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="minPrice" class="form-label">Min Price</label>
                                    <input type="number" class="form-control search-input" id="minPrice" placeholder="$0" step="0.01">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="maxPrice" class="form-label">Max Price</label>
                                    <input type="number" class="form-control search-input" id="maxPrice" placeholder="$999" step="0.01">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label class="form-label">&nbsp;</label>
                                    <button type="button" class="btn gold-btn w-100" onclick="clearFilters()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Active Filters Display -->
                        <div id="activeFilters" class="mt-3" style="display: none;">
                            <small class="text-muted">Active filters:</small>
                            <div id="filterBadges"></div>
                        </div>
                        
                        <!-- Search Results Count -->
                        <div class="mt-3">
                            <small class="text-muted">
                                Showing <span id="resultCount">{{ $products->count() }}</span> of {{ $products->count() }} products
                            </small>
                        </div>
                    </div>
                    
                    @if($products->count() > 0)
                        <div class="table-responsive">
                            <table class="table gold-table" id="productsTable">
                                <thead>
                                    <tr>
                                        <th><i class="fas fa-image"></i> Image</th>
                                        <th><i class="fas fa-tag"></i> Name</th>
                                        <th><i class="fas fa-dollar-sign"></i> Price</th>
                                        <th><i class="fas fa-store"></i> Store</th>
                                        <th><i class="fas fa-cogs"></i> Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="productsTableBody">
                                    @foreach($products as $product)
                                        <tr class="product-row" 
                                            data-name="{{ strtolower($product->name) }}"
                                            data-store="{{ strtolower($product->store->name) }}"
                                            data-price="{{ $product->price }}">
                                            <td>
                                                @if($product->image_url)
                                                    <img src="{{ asset($product->image_url) }}" 
                                                         width="60" height="60" 
                                                         alt="{{ $product->name }}" 
                                                         class="product-image">
                                                @else
                                                    <div class="no-image-placeholder" style="width: 60px; height: 60px;">
                                                        No Image
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ $product->name }}</strong>
                                                @if($product->description)
                                                    <br><small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="h5 text-success">${{ number_format($product->price, 2) }}</span>
                                            </td>
                                            <td>
                                                <span class="badge" style="background: #ffd700; color: #333; padding: 8px 12px; border-radius: 20px;">
                                                    {{ $product->store->name }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('seller.products.show', $product->id) }}" 
                                                       class="btn btn-sm btn-info" title="View Product">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('seller.products.edit', $product->id) }}" 
                                                       class="btn btn-sm btn-warning" title="Edit Product">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('seller.products.destroy', $product->id) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                title="Delete Product"
                                                                onclick="return confirm('Are you sure you want to delete this product?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- No Results Message -->
                        <div id="noResults" class="alert alert-gold text-center" style="display: none;">
                            <i class="fas fa-search"></i>
                            <h5>No products found matching your search criteria</h5>
                            <p>Try adjusting your filters or search terms</p>
                        </div>
                        
                    @else
                        <div class="alert alert-gold text-center">
                            <i class="fas fa-box-open fa-3x mb-3"></i>
                            <h4>No Products Yet</h4>
                            <p>You don't have any products yet. Start building your inventory!</p>
                            <a href="{{ route('seller.products.create') }}" class="btn gold-btn btn-lg">
                                <i class="fas fa-plus"></i> Add Your First Product
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchName = document.getElementById('searchName');
    const searchStore = document.getElementById('searchStore');
    const minPrice = document.getElementById('minPrice');
    const maxPrice = document.getElementById('maxPrice');
    const productRows = document.querySelectorAll('.product-row');
    const resultCount = document.getElementById('resultCount');
    const noResults = document.getElementById('noResults');
    const productsTable = document.getElementById('productsTable');
    const activeFilters = document.getElementById('activeFilters');
    const filterBadges = document.getElementById('filterBadges');

    function updateActiveFilters() {
        const filters = [];
        
        if (searchName.value.trim()) {
            filters.push({ type: 'Name', value: searchName.value.trim() });
        }
        if (searchStore.value.trim()) {
            filters.push({ type: 'Store', value: searchStore.value.trim() });
        }
        if (minPrice.value.trim()) {
            filters.push({ type: 'Min Price', value: '$' + minPrice.value.trim() });
        }
        if (maxPrice.value.trim()) {
            filters.push({ type: 'Max Price', value: '$' + maxPrice.value.trim() });
        }

        if (filters.length > 0) {
            activeFilters.style.display = 'block';
            filterBadges.innerHTML = filters.map(filter => 
                `<span class="filter-badge">${filter.type}: ${filter.value}</span>`
            ).join('');
        } else {
            activeFilters.style.display = 'none';
        }
    }

    function filterProducts() {
        const nameFilter = searchName.value.toLowerCase().trim();
        const storeFilter = searchStore.value.toLowerCase().trim();
        const minPriceFilter = parseFloat(minPrice.value) || 0;
        const maxPriceFilter = parseFloat(maxPrice.value) || Infinity;
        
        let visibleCount = 0;
        
        productRows.forEach(row => {
            const productName = row.dataset.name;
            const productStore = row.dataset.store;
            const productPrice = parseFloat(row.dataset.price);
            
            const nameMatch = !nameFilter || productName.includes(nameFilter);
            const storeMatch = !storeFilter || productStore === storeFilter;
            const priceMatch = productPrice >= minPriceFilter && productPrice <= maxPriceFilter;
            
            if (nameMatch && storeMatch && priceMatch) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        resultCount.textContent = visibleCount;
        
        if (visibleCount === 0) {
            noResults.style.display = 'block';
            productsTable.style.display = 'none';
        } else {
            noResults.style.display = 'none';
            productsTable.style.display = 'table';
        }
        
        updateActiveFilters();
    }

    // Add event listeners
    searchName.addEventListener('input', filterProducts);
    searchStore.addEventListener('change', filterProducts);
    minPrice.addEventListener('input', filterProducts);
    maxPrice.addEventListener('input', filterProducts);

    // Add enter key support for input fields
    [searchName, minPrice, maxPrice].forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                filterProducts();
            }
        });
    });
});

function clearFilters() {
    document.getElementById('searchName').value = '';
    document.getElementById('searchStore').value = '';
    document.getElementById('minPrice').value = '';
    document.getElementById('maxPrice').value = '';
    
    // Reset all rows to visible
    document.querySelectorAll('.product-row').forEach(row => {
        row.style.display = '';
    });
    
    // Reset counters
    document.getElementById('resultCount').textContent = '{{ $products->count() }}';
    document.getElementById('noResults').style.display = 'none';
    document.getElementById('productsTable').style.display = 'table';
    document.getElementById('activeFilters').style.display = 'none';
}
</script>
@endsection