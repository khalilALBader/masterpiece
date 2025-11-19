@extends('layouts.seller.app')

@section('content')
<style>
    :root {
        --primary-gold: #DAA520;
        --light-gold: #FFD700;
        --dark-gold: #B8860B;
        --gold-hover: #CD853F;
        --white: #ffffff;
        --off-white: #fefefe;
        --cream: #fffef7;
        --text-dark: #2c2c2c;
        --text-light: #666666;
        --text-muted: #999999;
        --border-light: rgba(218, 165, 32, 0.2);
        --border-medium: rgba(218, 165, 32, 0.4);
        --shadow-gold: rgba(218, 165, 32, 0.15);
        --shadow-light: rgba(0, 0, 0, 0.05);
        --gradient-gold: linear-gradient(135deg, #DAA520 0%, #FFD700 50%, #DAA520 100%);
        --gradient-white: linear-gradient(135deg, #ffffff 0%, #fefefe 50%, #ffffff 100%);
    }

    body {
        background: linear-gradient(135deg, #fefefe 0%, #f8f8f8 100%);
        font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        color: var(--text-dark);
    }

    .page-container {
        margin-top: 2rem;
        margin-bottom: 4rem;
        position: relative;
    }

    .page-container::before {
        content: '';
        position: absolute;
        top: -20px;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-gold);
        border-radius: 2px;
        box-shadow: 0 2px 10px var(--shadow-gold);
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        background: var(--gradient-gold);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
        text-shadow: 2px 2px 4px rgba(218, 165, 32, 0.1);
    }

    .page-subtitle {
        color: var(--text-light);
        margin-bottom: 2rem;
        font-size: 1.1rem;
        font-weight: 400;
    }

    .card {
        background: var(--gradient-white);
        border-radius: 20px;
        box-shadow: 0 8px 32px var(--shadow-light), 0 0 0 1px var(--border-light);
        border: none;
        overflow: hidden;
        position: relative;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--gradient-gold);
    }

    .card-body {
        padding: 3rem;
        position: relative;
    }

    .form-label {
        color: var(--text-dark);
        font-weight: 600;
        font-size: 0.95rem;
        margin-bottom: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
    }

    .form-label::after {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0;
        width: 30px;
        height: 2px;
        background: var(--gradient-gold);
        border-radius: 1px;
    }

    .form-control, .form-select {
        border: 2px solid var(--border-light);
        border-radius: 12px;
        padding: 1rem 1.25rem;
        font-size: 1rem;
        color: var(--text-dark);
        background: var(--white);
        transition: all 0.3s ease;
        position: relative;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-gold);
        box-shadow: 0 0 0 4px rgba(218, 165, 32, 0.1), 0 4px 20px var(--shadow-gold);
        outline: none;
        transform: translateY(-2px);
    }

    .form-control:hover, .form-select:hover {
        border-color: var(--border-medium);
        box-shadow: 0 2px 10px var(--shadow-light);
    }

    textarea.form-control {
        min-height: 140px;
        resize: vertical;
    }

    .form-text {
        color: var(--text-muted);
        font-size: 0.875rem;
        margin-top: 0.75rem;
        font-style: italic;
    }

    .mb-4 {
        margin-bottom: 2rem;
    }

    .image-dropzone {
        border: 3px dashed var(--border-medium);
        border-radius: 16px;
        padding: 3rem 2rem;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        background: var(--cream);
        overflow: hidden;
    }

    .image-dropzone::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.1), transparent);
        transition: all 0.8s ease;
    }

    .image-dropzone:hover::before {
        left: 100%;
    }

    .image-dropzone:hover, .image-dropzone.dragover {
        border-color: var(--primary-gold);
        background: rgba(255, 215, 0, 0.05);
        transform: scale(1.02);
        box-shadow: 0 8px 30px var(--shadow-gold);
    }

    .dropzone-icon {
        height: 64px;
        width: 64px;
        background: var(--gradient-gold);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        position: relative;
        box-shadow: 0 4px 20px var(--shadow-gold);
    }

    .dropzone-icon::after {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        background: var(--gradient-gold);
        z-index: -1;
        opacity: 0.3;
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.3; }
        50% { transform: scale(1.1); opacity: 0.1; }
    }

    .dropzone-icon svg {
        color: var(--white);
        height: 28px;
        width: 28px;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
    }

    .dropzone-text {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.75rem;
        font-size: 1.1rem;
    }

    .dropzone-hint {
        color: var(--text-light);
        font-size: 0.9rem;
    }

    .file-input {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    .image-preview {
        margin-top: 1.5rem;
        text-align: center;
        display: none;
    }

    .image-preview img {
        max-height: 250px;
        max-width: 100%;
        border-radius: 12px;
        box-shadow: 0 8px 32px var(--shadow-light);
        border: 3px solid var(--white);
    }

    .file-name {
        margin-top: 1rem;
        font-size: 0.9rem;
        color: var(--text-light);
        font-weight: 500;
    }

    .btn-primary {
        background: var(--gradient-gold);
        border: none;
        padding: 1rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        color: var(--white);
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 20px var(--shadow-gold);
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: all 0.5s ease;
    }

    .btn-primary:hover::before {
        left: 100%;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px var(--shadow-gold);
    }

    .btn-outline {
        background: var(--white);
        border: 2px solid var(--border-medium);
        color: var(--primary-gold);
        padding: 1rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-outline:hover {
        background: var(--cream);
        border-color: var(--primary-gold);
        color: var(--dark-gold);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px var(--shadow-light);
    }

    .form-section {
        margin-bottom: 3rem;
        position: relative;
    }

    .form-section::after {
        content: '';
        position: absolute;
        bottom: -1.5rem;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--border-light), transparent);
    }

    .form-section:last-child::after {
        display: none;
    }

    .form-section-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 2rem;
        padding: 1rem 0;
        position: relative;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .form-section-title::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 4px;
        height: 100%;
        background: var(--gradient-gold);
        border-radius: 2px;
    }

    .form-section-title::after {
        content: '';
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        width: 60px;
        height: 2px;
        background: var(--gradient-gold);
        border-radius: 1px;
    }

    .two-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    @media (max-width: 768px) {
        .two-columns {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .card-body {
            padding: 2rem 1.5rem;
        }
        
        .page-title {
            font-size: 1.5rem;
        }
    }

    .input-group-text {
        background: var(--gradient-gold);
        border: 2px solid var(--primary-gold);
        border-right: none;
        color: var(--white);
        border-radius: 12px 0 0 12px;
        font-weight: 600;
        padding: 1rem 1.25rem;
    }

    .input-group .form-control {
        border-radius: 0 12px 12px 0;
        border-left: none;
    }

    .input-group .form-control:focus {
        border-left: 2px solid var(--primary-gold);
    }

    .alert-danger {
        background: linear-gradient(135deg, #ffe6e6 0%, #fff0f0 100%);
        border: 2px solid #ffcccc;
        border-radius: 12px;
        color: #cc0000;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .alert-danger ul {
        margin: 0;
        padding-left: 1.5rem;
    }

    .alert-danger li {
        margin-bottom: 0.5rem;
        font-weight: 500;
    }

    /* Floating label effect */
    .form-floating {
        position: relative;
    }

    .form-floating .form-control:focus ~ .form-label,
    .form-floating .form-control:not(:placeholder-shown) ~ .form-label {
        transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
        color: var(--primary-gold);
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb {
        background: var(--gradient-gold);
        border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--dark-gold);
    }

    /* Loading animation */
    .btn-primary:disabled {
        position: relative;
        color: transparent;
    }

    .btn-primary:disabled::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        top: 50%;
        left: 50%;
        margin-left: -10px;
        margin-top: -10px;
        border: 2px solid transparent;
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<div class="container page-container">
    <h1 class="page-title">Add New Product</h1>
    <p class="page-subtitle">Create a stunning product listing with our premium interface</p>

    <div class="card">
        <div class="card-body">
            @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
                @csrf
                
                <div class="form-section">
                    <h2 class="form-section-title">Product Information</h2>
                    
                    <div class="mb-4">
                        <label for="name" class="form-label">Product Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required placeholder="Enter product name">
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Product Description</label>
                        <textarea name="description" id="description" class="form-control" required placeholder="Describe your product in detail...">{{ old('description') }}</textarea>
                        <div class="form-text">Provide a comprehensive description of your product's features and benefits</div>
                    </div>

                    <div class="two-columns">
                        <div class="mb-4">
                            <label for="price" class="form-label">Price</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" min="0" name="price" id="price" class="form-control" value="{{ old('price') }}" required placeholder="0.00">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="category_id" class="form-label">Category</label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">Select a category</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="store_id" class="form-label">Store</label>
                        <select name="store_id" id="store_id" class="form-select" required>
                            <option value="">Select a store</option>
                            @foreach($stores as $store)
                            <option value="{{ $store->id }}" {{ old('store_id') == $store->id ? 'selected' : '' }}>
                                {{ $store->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-section">
                    <h2 class="form-section-title">Product Image</h2>
                    
                    <div class="image-dropzone" id="image-dropzone">
                        <div class="dropzone-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="dropzone-text">Drop your image here, or browse</h3>
                        <p class="dropzone-hint">Supports: JPG, PNG, GIF, SVG (Max 2MB)</p>
                        <input type="file" name="image" id="image" class="file-input" accept="image/jpeg,image/png,image/gif,image/svg+xml" required>
                        
                        <div class="image-preview" id="image-preview">
                            <img src="#" alt="Product image preview">
                            <div class="file-name" id="file-name"></div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-4">
                    <a href="{{ route('seller.products.index') }}" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Create Product</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dropzone = document.getElementById('image-dropzone');
        const fileInput = document.getElementById('image');
        const previewContainer = document.getElementById('image-preview');
        const previewImage = previewContainer.querySelector('img');
        const fileName = document.getElementById('file-name');
        const form = document.getElementById('productForm');
        const submitBtn = document.getElementById('submitBtn');
        
        // Handle file selection
        fileInput.addEventListener('change', function() {
            displayFile(this.files[0]);
        });
        
        // Handle drag events
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight() {
            dropzone.classList.add('dragover');
        }
        
        function unhighlight() {
            dropzone.classList.remove('dragover');
        }
        
        // Handle dropped files
        dropzone.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                fileInput.files = files;
                displayFile(files[0]);
            }
        }
        
        function displayFile(file) {
            if (!file) return;
            
            // Display file name
            fileName.textContent = file.name;
            
            // Show preview for images
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.style.display = 'block';
                    
                    // Change the dropzone text
                    dropzone.querySelector('.dropzone-text').textContent = 'Change product image';
                    dropzone.querySelector('.dropzone-hint').style.display = 'none';
                    dropzone.querySelector('.dropzone-icon').style.display = 'none';
                };
                
                reader.readAsDataURL(file);
            }
        }
        
        // Form submission with loading state
        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Creating...';
        });
        
        // Add smooth focus transitions
        const inputs = document.querySelectorAll('.form-control, .form-select');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    });
</script>
@endsection