@extends('layouts.seller')

@section('content')
<style>
    .store-create-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #fef7cd 0%, #ffffff 50%, #fef3c7 100%);
        padding: 3rem 1rem;
    }

    .main-wrapper {
        max-width: 800px;
        margin: 0 auto;
    }

    .header-section {
        text-align: center;
        margin-bottom: 3rem;
    }

    .header-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, #f59e0b, #eab308);
        border-radius: 50%;
        margin-bottom: 1rem;
        box-shadow: 0 10px 25px rgba(245, 158, 11, 0.3);
    }

    .header-icon svg {
        width: 32px;
        height: 32px;
        color: white;
    }

    .main-title {
        font-size: 2.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, #d97706, #ca8a04);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 0.5rem;
    }

    .subtitle {
        color: #6b7280;
        font-size: 1.1rem;
    }

    .main-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 24px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(245, 158, 11, 0.2);
        overflow: hidden;
    }

    .card-header {
        background: linear-gradient(135deg, #f59e0b, #eab308);
        padding: 2rem;
        color: white;
    }

    .card-header h2 {
        font-size: 1.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        margin: 0;
    }

    .card-header svg {
        width: 24px;
        height: 24px;
        margin-right: 0.5rem;
    }

    .card-body {
        padding: 3rem;
    }

    .error-alert {
        margin-bottom: 2rem;
        background: #fef2f2;
        border-left: 4px solid #ef4444;
        border-radius: 0 12px 12px 0;
        padding: 1.5rem;
    }

    .error-header {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .error-header svg {
        width: 20px;
        height: 20px;
        color: #ef4444;
        margin-right: 0.5rem;
    }

    .error-header h3 {
        color: #991b1b;
        font-weight: 600;
        margin: 0;
    }

    .error-list {
        color: #dc2626;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .error-list li {
        display: flex;
        align-items: flex-start;
        margin-bottom: 0.25rem;
    }

    .error-list li::before {
        content: '';
        width: 6px;
        height: 6px;
        background: #ef4444;
        border-radius: 50%;
        margin: 8px 8px 0 0;
        flex-shrink: 0;
    }

    .form-group {
        margin-bottom: 2rem;
    }

    .form-label {
        display: flex;
        align-items: center;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
    }

    .form-label svg {
        width: 16px;
        height: 16px;
        color: #f59e0b;
        margin-right: 0.5rem;
    }

    .required {
        color: #ef4444;
        margin-left: 0.25rem;
    }

    .form-input {
        width: 100%;
        padding: 1rem 1.25rem;
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.2s ease;
        position: relative;
    }

    .form-input:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
    }

    .input-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        width: 20px;
        height: 20px;
        color: #9ca3af;
    }

    .textarea-input {
        resize: none;
        font-family: inherit;
    }

    .file-upload-area {
        position: relative;
    }

    .file-input {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 10;
    }

    .file-drop-zone {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 128px;
        background: linear-gradient(135deg, #fef7cd, #fef3c7);
        border: 2px dashed #f59e0b;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .file-drop-zone:hover {
        border-color: #d97706;
        background: linear-gradient(135deg, #fef3c7, #fde68a);
    }

    .file-content {
        text-align: center;
    }

    .file-content svg {
        width: 32px;
        height: 32px;
        color: #f59e0b;
        margin: 0 auto 0.5rem;
        transition: color 0.2s ease;
    }

    .file-drop-zone:hover .file-content svg {
        color: #d97706;
    }

    .file-text {
        font-weight: 600;
        color: #d97706;
        margin-bottom: 0.25rem;
    }

    .file-subtext {
        font-size: 0.75rem;
        color: #6b7280;
    }

    .current-logo {
        margin-top: 1rem;
        padding: 1rem;
        background: #fef7cd;
        border-radius: 12px;
        border: 1px solid #f59e0b;
        text-align: center;
    }

    .current-logo img {
        max-height: 96px;
        max-width: 100%;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin: 0 auto;
    }

    .current-logo p {
        color: #d97706;
        font-weight: 600;
        margin: 0.5rem 0 0;
        font-size: 0.9rem;
    }

    .help-text {
        font-size: 0.9rem;
        color: #6b7280;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
    }

    .help-text svg {
        width: 16px;
        height: 16px;
        color: #f59e0b;
        margin-right: 0.25rem;
    }

    .form-actions {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        padding-top: 2rem;
        border-top: 1px solid #e5e7eb;
    }

    @media (min-width: 640px) {
        .form-actions {
            flex-direction: row;
        }
    }

    .btn {
        flex: 1;
        font-weight: 600;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 2px solid transparent;
        cursor: pointer;
        font-size: 1rem;
    }

    .btn svg {
        width: 16px;
        height: 16px;
        margin-right: 0.5rem;
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #374151;
        border-color: transparent;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
        border-color: #d1d5db;
    }

    .btn-primary {
        background: linear-gradient(135deg, #f59e0b, #eab308);
        color: white;
        box-shadow: 0 4px 6px rgba(245, 158, 11, 0.3);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #d97706, #ca8a04);
        box-shadow: 0 8px 15px rgba(245, 158, 11, 0.4);
        transform: translateY(-1px);
    }

    .footer-text {
        text-align: center;
        margin-top: 2rem;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .footer-text a {
        color: #d97706;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s ease;
    }

    .footer-text a:hover {
        color: #b45309;
    }

    @media (max-width: 768px) {
        .store-create-container {
            padding: 2rem 1rem;
        }

        .main-title {
            font-size: 2rem;
        }

        .card-body {
            padding: 2rem;
        }
    }
</style>

<div class="store-create-container">
    <div class="main-wrapper">
        <!-- Header Section -->
        <div class="header-section">
            <div class="header-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2 0h4M9 3v18m6-18v18M9 7h6m-6 4h6m-6 4h6"></path>
                </svg>
            </div>
            <h1 class="main-title">Create Your Store</h1>
            <p class="subtitle">Build your digital storefront with style</p>
        </div>

        <!-- Main Card -->
        <div class="main-card">
            <!-- Card Header -->
            <div class="card-header">
                <h2>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Store Information
                </h2>
            </div>

            <!-- Card Body -->
            <div class="card-body">
                <!-- Error Messages -->
                @if ($errors->any())
                <div class="error-alert">
                    <div class="error-header">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <h3>Please fix the following errors:</h3>
                    </div>
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('seller.stores.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Store Name Field -->
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            Store Name
                            <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <input 
                                type="text" 
                                class="form-input" 
                                id="name" 
                                name="name" 
                                value="{{ old('name') }}" 
                                required
                                placeholder="Enter your store name"
                            >
                            <svg class="input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Description Field -->
                    <div class="form-group">
                        <label for="description" class="form-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Description
                            <span class="required">*</span>
                        </label>
                        <textarea 
                            class="form-input textarea-input" 
                            id="description" 
                            name="description" 
                            rows="4" 
                            required
                            placeholder="Describe your store and what makes it special..."
                        >{{ old('description') }}</textarea>
                    </div>

                    <!-- Logo Upload Field -->
                    <div class="form-group">
                        <label for="logo" class="form-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Store Logo
                        </label>
                        
                        <!-- Custom File Upload -->
                        <div class="file-upload-area">
                            <input 
                                type="file" 
                                class="file-input" 
                                id="logo" 
                                name="logo" 
                                accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml"
                                onchange="updateFileName(this)"
                            >
                            <div class="file-drop-zone">
                                <div class="file-content">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="file-text">
                                        <span id="file-name">Click to upload logo</span>
                                    </p>
                                    <p class="file-subtext">JPEG, PNG, GIF, or SVG</p>
                                </div>
                            </div>
                        </div>

                        @if(isset($store) && $store->logo_url)
                        <div class="current-logo">
                            <img src="{{ $store->logo_url }}" alt="Current Logo">
                            <p>Current logo</p>
                        </div>
                        @endif

                        <p class="help-text">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Upload an image file for your store logo (max 2MB)
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="form-actions">
                        <a href="{{ route('seller.stores.index') }}" class="btn btn-secondary">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Create Store
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer-text">
            <p>
                Need help? 
                <a href="#">Contact Support</a>
            </p>
        </div>
    </div>
</div>

<script>
function updateFileName(input) {
    const fileName = input.files[0]?.name || 'Click to upload logo';
    document.getElementById('file-name').textContent = fileName;
}
</script>
@endsection