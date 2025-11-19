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
        overflow: hidden;
    }
    
    .gold-header {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        color: #333;
        font-weight: bold;
        padding: 25px;
        text-align: center;
        position: relative;
    }
    
    .gold-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, transparent, #fff, transparent);
    }
    
    .form-section {
        background: white;
        border: 1px solid rgba(255, 215, 0, 0.3);
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 4px 16px rgba(255, 215, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .form-section:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 215, 0, 0.15);
    }
    
    .section-title {
        color: #ffd700;
        font-weight: bold;
        font-size: 1.2rem;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .section-title i {
        color: #ffd700;
        font-size: 1.3rem;
    }
    
    .gold-input {
        border: 2px solid #ffd700;
        border-radius: 8px;
        padding: 12px 15px;
        transition: all 0.3s ease;
        background: rgba(255, 215, 0, 0.02);
    }
    
    .gold-input:focus {
        border-color: #ffed4e;
        box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
        outline: none;
        background: white;
    }
    
    .gold-label {
        color: #333;
        font-weight: 600;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .gold-btn {
        background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
        border: none;
        color: #333;
        font-weight: bold;
        padding: 12px 30px;
        border-radius: 8px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .gold-btn:hover {
        background: linear-gradient(135deg, #ffed4e 0%, #ffd700 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 215, 0, 0.4);
        color: #333;
        text-decoration: none;
    }
    
    .gold-btn-secondary {
        background: white;
        border: 2px solid #ffd700;
        color: #333;
        font-weight: bold;
        padding: 12px 30px;
        border-radius: 8px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .gold-btn-secondary:hover {
        background: rgba(255, 215, 0, 0.1);
        border-color: #ffed4e;
        color: #333;
        text-decoration: none;
        transform: translateY(-1px);
    }
    
    .image-preview-container {
        background: rgba(255, 215, 0, 0.05);
        border: 2px dashed #ffd700;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .image-preview-container:hover {
        background: rgba(255, 215, 0, 0.1);
        border-color: #ffed4e;
    }
    
    .current-image {
        max-width: 250px;
        max-height: 250px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
        border: 3px solid #ffd700;
    }
    
    .current-image:hover {
        transform: scale(1.05);
        box-shadow: 0 12px 35px rgba(255, 215, 0, 0.3);
    }
    
    .file-upload-area {
        background: white;
        border: 2px dashed #ffd700;
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 15px;
    }
    
    .file-upload-area:hover {
        background: rgba(255, 215, 0, 0.05);
        border-color: #ffed4e;
    }
    
    .file-upload-area.dragover {
        background: rgba(255, 215, 0, 0.1);
        border-color: #ffed4e;
        transform: scale(1.02);
    }
    
    .breadcrumb-gold {
        background: rgba(255, 215, 0, 0.1);
        border-radius: 8px;
        padding: 10px 15px;
        margin-bottom: 20px;
    }
    
    .breadcrumb-gold a {
        color: #333;
        text-decoration: none;
        font-weight: 500;
    }
    
    .breadcrumb-gold a:hover {
        color: #ffd700;
    }
    
    .validation-feedback {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.875rem;
        margin-top: 5px;
    }
    
    .character-counter {
        font-size: 0.8rem;
        color: #666;
        margin-top: 5px;
        text-align: right;
    }
    
    .required-asterisk {
        color: #dc3545;
        margin-left: 3px;
    }
    
    .form-help {
        font-size: 0.85rem;
        color: #666;
        margin-top: 5px;
        font-style: italic;
    }
    
    .price-input-container {
        position: relative;
    }
    
    .price-symbol {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #ffd700;
        font-weight: bold;
        font-size: 1.1rem;
    }
    
    .price-input {
        padding-left: 35px;
    }
    
    .progress-indicator {
        background: rgba(255, 215, 0, 0.1);
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid rgba(255, 215, 0, 0.3);
    }
    
    .progress-step {
        display: inline-block;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #ffd700;
        color: #333;
        text-align: center;
        line-height: 30px;
        font-weight: bold;
        margin-right: 10px;
    }
</style>

<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-gold">
            <li class="breadcrumb-item">
                <a href="{{ route('seller.dashboard') }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('seller.products.index') }}">
                    <i class="fas fa-box"></i> Products
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                <i class="fas fa-edit"></i> Edit Product
            </li>
        </ol>
    </nav>

    <!-- Progress Indicator -->
    <div class="progress-indicator">
        <div class="d-flex align-items-center">
            <span class="progress-step">2</span>
            <span><strong>Step 2:</strong> Edit your product details to keep your inventory up to date</span>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="gold-card">
                <div class="gold-header">
                    <h1 class="display-4 mb-2">
                        <i class="fas fa-edit"></i> Edit Product
                    </h1>
                    <p class="lead mb-0">Update your product information</p>
                </div>

                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle"></i> Please fix the following errors:</h6>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('seller.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="editProductForm">
                        @csrf
                        @method('PUT')

                        <!-- Basic Information Section -->
                        <div class="form-section">
                            <h4 class="section-title">
                                <i class="fas fa-info-circle"></i>
                                Basic Information
                            </h4>
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="name" class="gold-label">
                                            <i class="fas fa-tag"></i>
                                            Product Name<span class="required-asterisk">*</span>
                                        </label>
                                        <input type="text" 
                                               name="name" 
                                               id="name" 
                                               class="form-control gold-input" 
                                               value="{{ old('name', $product->name) }}" 
                                               required
                                               maxlength="100"
                                               placeholder="Enter a descriptive product name...">
                                        <div class="character-counter">
                                            <span id="nameCounter">{{ strlen($product->name) }}</span>/100 characters
                                        </div>
                                        @error('name')
                                            <div class="validation-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="price" class="gold-label">
                                            <i class="fas fa-dollar-sign"></i>
                                            Price<span class="required-asterisk">*</span>
                                        </label>
                                        <div class="price-input-container">
                                            <span class="price-symbol">$</span>
                                            <input type="number" 
                                                   step="0.01" 
                                                   name="price" 
                                                   id="price" 
                                                   class="form-control gold-input price-input" 
                                                   value="{{ old('price', $product->price) }}" 
                                                   required
                                                   min="0"
                                                   placeholder="0.00">
                                        </div>
                                        <div class="form-help">Enter price in USD</div>
                                        @error('price')
                                            <div class="validation-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="description" class="gold-label">
                                    <i class="fas fa-align-left"></i>
                                    Description<span class="required-asterisk">*</span>
                                </label>
                                <textarea name="description" 
                                          id="description" 
                                          class="form-control gold-input" 
                                          rows="4" 
                                          required
                                          maxlength="1000"
                                          placeholder="Describe your product in detail...">{{ old('description', $product->description) }}</textarea>
                                <div class="character-counter">
                                    <span id="descCounter">{{ strlen($product->description) }}</span>/1000 characters
                                </div>
                                <div class="form-help">Provide a detailed description to help customers understand your product</div>
                                @error('description')
                                    <div class="validation-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Classification Section -->
                        <div class="form-section">
                            <h4 class="section-title">
                                <i class="fas fa-sitemap"></i>
                                Classification
                            </h4>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="category_id" class="gold-label">
                                            <i class="fas fa-list"></i>
                                            Category<span class="required-asterisk">*</span>
                                        </label>
                                        <select name="category_id" id="category_id" class="form-control gold-input" required>
                                            <option value="">Select a category...</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" 
                                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="form-help">Choose the most appropriate category for your product</div>
                                        @error('category_id')
                                            <div class="validation-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="store_id" class="gold-label">
                                            <i class="fas fa-store"></i>
                                            Store<span class="required-asterisk">*</span>
                                        </label>
                                        <select name="store_id" id="store_id" class="form-control gold-input" required>
                                            <option value="">Select a store...</option>
                                            @foreach($stores as $store)
                                                <option value="{{ $store->id }}" 
                                                        {{ old('store_id', $product->store_id) == $store->id ? 'selected' : '' }}>
                                                    {{ $store->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="form-help">Choose which store will sell this product</div>
                                        @error('store_id')
                                            <div class="validation-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Image Section -->
                        <div class="form-section">
                            <h4 class="section-title">
                                <i class="fas fa-camera"></i>
                                Product Image
                            </h4>
                            
                            <div class="image-preview-container">
                                @if($product->image_url)
                                    <div class="mb-3">
                                        <h6 class="text-muted mb-3">
                                            <i class="fas fa-image"></i> Current Image
                                        </h6>
                                        <img src="{{ asset($product->image_url) }}" 
                                             alt="{{ $product->name }}" 
                                             class="current-image"
                                             id="currentImage">
                                    </div>
                                @else
                                    <div class="mb-3">
                                        <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                        <p class="text-muted">No current image</p>
                                    </div>
                                @endif

                                <div class="file-upload-area" onclick="document.getElementById('image').click()">
                                    <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                    <h6>Click to upload new image</h6>
                                    <p class="text-muted mb-0">or drag and drop an image file here</p>
                                    <small class="text-muted">
                                        Supported formats: JPG, PNG, GIF (Max size: 5MB)
                                    </small>
                                </div>
                                
                                <input type="file" 
                                       name="image" 
                                       id="image" 
                                       class="d-none" 
                                       accept="image/*"
                                       onchange="previewImage(this)">
                                
                                <div class="form-help mt-2">
                                    Upload a new image to replace the current one (optional). High-quality images help increase sales!
                                </div>
                                @error('image')
                                    <div class="validation-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-section">
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn gold-btn btn-lg w-100">
                                        <i class="fas fa-save"></i>
                                        Update Product
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <a href="{{ route('seller.products.index') }}" class="btn gold-btn-secondary btn-lg w-100">
                                        <i class="fas fa-arrow-left"></i>
                                        Back to Products
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counters
    const nameInput = document.getElementById('name');
    const descInput = document.getElementById('description');
    const nameCounter = document.getElementById('nameCounter');
    const descCounter = document.getElementById('descCounter');

    if (nameInput && nameCounter) {
        nameInput.addEventListener('input', function() {
            nameCounter.textContent = this.value.length;
        });
    }

    if (descInput && descCounter) {
        descInput.addEventListener('input', function() {
            descCounter.textContent = this.value.length;
        });
    }

    // Drag and drop functionality
    const fileUploadArea = document.querySelector('.file-upload-area');
    const fileInput = document.getElementById('image');

    if (fileUploadArea && fileInput) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            fileUploadArea.classList.add('dragover');
        }

        function unhighlight(e) {
            fileUploadArea.classList.remove('dragover');
        }

        fileUploadArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;

            if (files.length > 0) {
                fileInput.files = files;
                previewImage(fileInput);
            }
        }
    }

    // Form validation
    const form = document.getElementById('editProductForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#dc3545';
                } else {
                    field.style.borderColor = '#ffd700';
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    }
});

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const currentImage = document.getElementById('currentImage');
            if (currentImage) {
                currentImage.src = e.target.result;
            } else {
                // Create new image preview if none exists
                const imageContainer = document.querySelector('.image-preview-container');
                const existingPreview = imageContainer.querySelector('.new-image-preview');
                
                if (existingPreview) {
                    existingPreview.remove();
                }
                
                const newImageDiv = document.createElement('div');
                newImageDiv.className = 'mb-3 new-image-preview';
                newImageDiv.innerHTML = `
                    <h6 class="text-success mb-3">
                        <i class="fas fa-image"></i> New Image Preview
                    </h6>
                    <img src="${e.target.result}" alt="New Image" class="current-image">
                `;
                
                imageContainer.insertBefore(newImageDiv, imageContainer.querySelector('.file-upload-area'));
            }
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection