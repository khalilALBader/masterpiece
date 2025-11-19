@extends('layouts.seller.app')



@section('content')
<style>
    .gold-white-theme {
        background: linear-gradient(135deg, #f8f9fa 0%, #fff8e1 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }
    
    .gold-card {
        background: linear-gradient(145deg, #ffffff 0%, #fffdf7 100%);
        border: 2px solid #d4af37;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.15);
        overflow: hidden;
        margin-bottom: 2rem;
    }
    
    .gold-card-header {
        background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
        color: white;
        padding: 1.5rem;
        border-bottom: none;
        text-align: center;
    }
    
    .gold-card-header h4 {
        font-weight: 600;
        font-size: 1.8rem;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .gold-card-body {
        padding: 2rem;
        background: white;
    }
    
    .gold-alert-error {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        border: 1px solid #dc3545;
        border-radius: 8px;
        color: #721c24;
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid #dc3545;
    }
    
    .form-label {
        color: #b8941f;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .form-control, .form-select {
        border: 2px solid #f0e68c;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        background: #fafafa;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        background: white;
    }
    
    .form-control.is-invalid {
        border-color: #dc3545;
    }
    
    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    
    .gold-btn-primary {
        background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        text-decoration: none;
        display: inline-block;
    }
    
    .gold-btn-primary:hover {
        background: linear-gradient(135deg, #b8941f 0%, #9a7b1a 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
        color: white;
        text-decoration: none;
    }
    
    .gold-btn-secondary {
        background: white;
        border: 2px solid #d4af37;
        color: #b8941f;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        margin-right: 1rem;
    }
    
    .gold-btn-secondary:hover {
        background: #d4af37;
        color: white;
        transform: translateY(-2px);
        text-decoration: none;
    }
    
    .current-logo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 3px solid #d4af37;
        object-fit: cover;
        margin-bottom: 1rem;
    }
    
    .logo-placeholder {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 3px solid #d4af37;
        background: linear-gradient(135deg, #f0e68c 0%, #d4af37 100%);
        color: white;
        font-size: 2rem;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }
    
    .section-title {
        color: #b8941f;
        font-weight: 600;
        font-size: 1.2rem;
        margin: 2rem 0 1rem 0;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #f0e68c;
    }
    
    .gold-text-muted {
        color: #999 !important;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
</style>

<div class="gold-white-theme">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="gold-card">
                    <div class="gold-card-header">
                        <h4 class="mb-0">✨ Edit Store ✨</h4>
                    </div>
                    
                    <div class="gold-card-body">
                        <!-- Validation Errors -->
                        @if($errors->any())
                            <div class="gold-alert-error">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('seller.stores.update', $store->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <!-- Store Basic Information -->
                            <div class="section-title">
                                <i class="fas fa-store me-2"></i>Store Information
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="name" class="form-label">Store Name *</label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $store->name) }}" 
                                           placeholder="Enter your store name"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-12 mb-3">
                                    <label for="description" class="form-label">Store Description *</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="4" 
                                              placeholder="Describe your store and what you sell..."
                                              required>{{ old('description', $store->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Store Logo -->
                            <div class="section-title">
                                <i class="fas fa-image me-2"></i>Store Logo
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="logo" class="form-label">Current Logo</label>
                                    <div class="mb-3">
                                        @if($store->logo_url)
                                            <img src="{{ $store->logo_url }}" alt="Current Store Logo" class="current-logo">
                                        @else
                                            <div class="logo-placeholder">
                                                {{ strtoupper(substr($store->name, 0, 2)) }}
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <label for="logo" class="form-label">Upload New Logo (Optional)</label>
                                    <input type="file" 
                                           class="form-control @error('logo') is-invalid @enderror" 
                                           id="logo" 
                                           name="logo" 
                                           accept="image/*">
                                    <div class="gold-text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Supported formats: JPEG, PNG, JPG, GIF, SVG. Maximum size: 2MB
                                    </div>
                                    @error('logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Contact Information -->
                            <div class="section-title">
                                <i class="fas fa-address-card me-2"></i>Contact Information
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="text" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" 
                                           name="phone" 
                                           value="{{ old('phone', $store->phone) }}" 
                                           placeholder="e.g., +1234567890">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email', $store->email) }}" 
                                           placeholder="store@example.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Social Media Links -->
                            <div class="section-title">
                                <i class="fas fa-share-alt me-2"></i>Social Media (Optional)
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="facebook" class="form-label">Facebook Page URL</label>
                                    <input type="url" 
                                           class="form-control @error('facebook') is-invalid @enderror" 
                                           id="facebook" 
                                           name="facebook" 
                                           value="{{ old('facebook', $store->facebook) }}" 
                                           placeholder="https://facebook.com/yourstore">
                                    @error('facebook')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="instagram" class="form-label">Instagram Profile URL</label>
                                    <input type="url" 
                                           class="form-control @error('instagram') is-invalid @enderror" 
                                           id="instagram" 
                                           name="instagram" 
                                           value="{{ old('instagram', $store->instagram) }}" 
                                           placeholder="https://instagram.com/yourstore">
                                    @error('instagram')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Submit Buttons -->
                            <div class="d-flex justify-content-between align-items-center mt-4 pt-3" style="border-top: 2px solid #f0e68c;">
                                <a href="{{ route('seller.stores.index') }}" class="gold-btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Stores
                                </a>
                                
                                <button type="submit" class="gold-btn-primary">
                                    <i class="fas fa-save me-2"></i>Update Store
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Image preview functionality
    document.getElementById('logo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const currentLogo = document.querySelector('.current-logo, .logo-placeholder');
                if (currentLogo) {
                    if (currentLogo.classList.contains('logo-placeholder')) {
                        currentLogo.innerHTML = '';
                        currentLogo.style.backgroundImage = `url(${e.target.result})`;
                        currentLogo.style.backgroundSize = 'cover';
                        currentLogo.style.backgroundPosition = 'center';
                    } else {
                        currentLogo.src = e.target.result;
                    }
                }
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Form validation enhancement
    document.querySelector('form').addEventListener('submit', function(e) {
        const requiredFields = document.querySelectorAll('input[required], textarea[required]');
        let hasError = false;
        
        requiredFields.forEach(function(field) {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                hasError = true;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (hasError) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
</script>
@endsection