@extends('layouts.seller.app')



@section('content')
<style>
    .modern-container {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }

    .about-form-card {
        background: linear-gradient(145deg, #ffffff 0%, #fefefe 100%);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(212, 175, 55, 0.1);
        border: 1px solid rgba(212, 175, 55, 0.1);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .card-header-modern {
        background: linear-gradient(135deg, #d4af37 0%, #f4e197 100%);
        color: white;
        padding: 2rem;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .card-header-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .card-header-modern:hover::before {
        left: 100%;
    }

    .card-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .btn-gold {
        background: linear-gradient(135deg, #d4af37 0%, #f4e197 100%);
        color: white;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
        color: white;
        text-decoration: none;
    }

    .form-section {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(212, 175, 55, 0.1);
        transition: all 0.3s ease;
    }

    .form-section:hover {
        box-shadow: 0 8px 30px rgba(212, 175, 55, 0.1);
        transform: translateY(-2px);
    }

    .section-title {
        color: #d4af37;
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid rgba(212, 175, 55, 0.2);
    }

    .form-label {
        color: #333;
        font-weight: 600;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
    }

    .form-control {
        border: 2px solid rgba(212, 175, 55, 0.2);
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #fafafa;
    }

    .form-control:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        background: white;
        transform: translateY(-1px);
    }

    .form-control.is-invalid {
        border-color: #dc3545;
        background: #fff5f5;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .invalid-feedback::before {
        content: '⚠️';
    }

    .alert-modern {
        border-radius: 15px;
        border: none;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
        border-left: 5px solid #28a745;
    }

    .alert-danger {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
        border-left: 5px solid #dc3545;
    }

    .current-image {
        position: relative;
        display: inline-block;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(212, 175, 55, 0.2);
        transition: all 0.3s ease;
    }

    .current-image:hover {
        transform: scale(1.02);
        box-shadow: 0 15px 40px rgba(212, 175, 55, 0.3);
    }

    .current-image img {
        border-radius: 15px;
        max-height: 200px;
        width: auto;
    }

    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(212, 175, 55, 0.8), rgba(244, 225, 151, 0.8));
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        color: white;
        font-weight: 600;
    }

    .current-image:hover .image-overlay {
        opacity: 1;
    }

    .file-upload-area {
        border: 2px dashed rgba(212, 175, 55, 0.3);
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
        background: linear-gradient(135deg, #fafafa 0%, #f8f9fa 100%);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .file-upload-area:hover {
        border-color: #d4af37;
        background: linear-gradient(135deg, #fff 0%, #fefefe 100%);
        transform: translateY(-2px);
    }

    .file-upload-icon {
        font-size: 2rem;
        color: #d4af37;
        margin-bottom: 1rem;
    }

    .social-media-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    .social-input-group {
        position: relative;
    }

    .social-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #d4af37;
        font-size: 1.2rem;
        z-index: 2;
    }

    .social-input {
        padding-left: 3rem !important;
    }

    .form-text {
        color: #6c757d;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .form-text::before {
        content: '💡';
    }

    .submit-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
    }

    .btn-submit {
        background: linear-gradient(135deg, #d4af37 0%, #f4e197 100%);
        color: white;
        border: none;
        padding: 1rem 3rem;
        border-radius: 50px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(212, 175, 55, 0.4);
        color: white;
    }

    @media (max-width: 768px) {
        .card-header-modern {
            padding: 1.5rem;
            flex-direction: column;
            gap: 1rem;
        }
        
        .card-title {
            font-size: 1.5rem;
            text-align: center;
        }
        
        .social-media-grid {
            grid-template-columns: 1fr;
        }
        
        .form-section {
            padding: 1.5rem;
        }
    }
</style>

<div class="modern-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="about-form-card">
                    <div class="card-header-modern d-flex justify-content-between align-items-center flex-wrap">
                        <h1 class="card-title">
                            <i class="fas fa-info-circle me-2"></i>Manage Store About Page
                        </h1>
                        <a href="{{ route('seller.stores.about.preview') }}" class="btn-gold">
                            <i class="fas fa-eye"></i>Preview
                        </a>
                    </div>

                    <div class="card-body p-4">
                        @if (session('success'))
                            <div class="alert alert-success alert-modern" role="alert">
                                <i class="fas fa-check-circle"></i>{{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-modern" role="alert">
                                <i class="fas fa-exclamation-circle"></i>{{ session('error') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('seller.stores.about.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Banner Image Section -->
                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="fas fa-image"></i>Banner Image
                                </h3>
                                
                                @if(isset($store) && $store && $store->about_banner_img)
                                    <div class="mb-4">
                                        <div class="current-image">
                                            <img src="{{ $store->about_banner_img }}" alt="About Banner" class="img-fluid">
                                            <div class="image-overlay">
                                                <span>Current Banner</span>
                                            </div>
                                        </div>
                                        <p class="text-muted mt-2 mb-0">
                                            <i class="fas fa-info-circle me-1"></i>Current banner image
                                        </p>
                                    </div>
                                @endif
                                
                                <div class="file-upload-area">
                                    <div class="file-upload-icon">📸</div>
                                    <label for="about_banner_img" class="form-label mb-3">
                                        <i class="fas fa-upload me-2"></i>Upload New Banner Image
                                    </label>
                                    <input type="file" class="form-control @error('about_banner_img') is-invalid @enderror" id="about_banner_img" name="about_banner_img" accept="image/*">
                                    
                                    @error('about_banner_img')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <small class="form-text">Recommended size: 1200 x 400 pixels. Max size: 2MB.</small>
                                </div>
                            </div>

                            <!-- Content Section -->
                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="fas fa-file-alt"></i>Store Content
                                </h3>
                                
                                <div class="mb-4">
                                    <label for="about_content" class="form-label">
                                        <i class="fas fa-align-left me-2"></i>About Content
                                    </label>
                                    <textarea class="form-control @error('about_content') is-invalid @enderror" id="about_content" name="about_content" rows="6" placeholder="Tell your customers about your store, its history, values, and what makes it special...">{{ old('about_content', isset($store) && $store ? $store->about_content : '') }}</textarea>
                                    
                                    @error('about_content')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="mb-0">
                                    <label for="mission_statement" class="form-label">
                                        <i class="fas fa-bullseye me-2"></i>Mission Statement
                                    </label>
                                    <textarea class="form-control @error('mission_statement') is-invalid @enderror" id="mission_statement" name="mission_statement" rows="3" placeholder="What is your store's mission and vision?">{{ old('mission_statement', isset($store) && $store ? $store->mission_statement : '') }}</textarea>
                                    
                                    @error('mission_statement')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="fas fa-address-book"></i>Contact Information
                                </h3>
                                
                                <div class="social-media-grid">
                                    <div class="social-input-group">
                                        <label for="phone" class="form-label">
                                            <i class="fas fa-phone me-2"></i>Phone Number
                                        </label>
                                        <div class="position-relative">
                                            <i class="fas fa-phone social-icon"></i>
                                            <input type="text" class="form-control social-input @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', isset($store) && $store ? $store->phone : '') }}" placeholder="07XXXXXXXX">
                                        </div>
                                        @error('phone')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="social-input-group">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope me-2"></i>Email Address
                                        </label>
                                        <div class="position-relative">
                                            <i class="fas fa-envelope social-icon"></i>
                                            <input type="email" class="form-control social-input @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', isset($store) && $store ? $store->email : '') }}" placeholder="store@email.com">
                                        </div>
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Social Media Links -->
                            <div class="form-section">
                                <h3 class="section-title">
                                    <i class="fas fa-share-alt"></i>Social Media Links
                                </h3>
                                
                                <div class="social-media-grid">
                                    <div class="social-input-group">
                                        <label for="facebook" class="form-label">
                                            <i class="fab fa-facebook me-2"></i>Facebook URL
                                        </label>
                                        <div class="position-relative">
                                            <i class="fab fa-facebook social-icon"></i>
                                            <input type="url" class="form-control social-input @error('facebook') is-invalid @enderror" id="facebook" name="facebook" value="{{ old('facebook', isset($store) && $store ? $store->facebook : '') }}" placeholder="https://facebook.com/your-page">
                                        </div>
                                        @error('facebook')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="social-input-group">
                                        <label for="instagram" class="form-label">
                                            <i class="fab fa-instagram me-2"></i>Instagram URL
                                        </label>
                                        <div class="position-relative">
                                            <i class="fab fa-instagram social-icon"></i>
                                            <input type="url" class="form-control social-input @error('instagram') is-invalid @enderror" id="instagram" name="instagram" value="{{ old('instagram', isset($store) && $store ? $store->instagram : '') }}" placeholder="https://instagram.com/your-account">
                                        </div>
                                        @error('instagram')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="social-input-group">
                                        <label for="whatsapp" class="form-label">
                                            <i class="fab fa-whatsapp me-2"></i>WhatsApp Number
                                        </label>
                                        <div class="position-relative">
                                            <i class="fab fa-whatsapp social-icon"></i>
                                            <input type="text" class="form-control social-input @error('whatsapp') is-invalid @enderror" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', isset($store) && $store ? $store->whatsapp : '') }}" placeholder="e.g. +1234567890">
                                        </div>
                                        @error('whatsapp')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <small class="form-text">Enter your full WhatsApp number including country code (e.g., +1234567890)</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Section -->
                            <div class="submit-section">
                                <button type="submit" class="btn-submit">
                                    <i class="fas fa-save me-2"></i>Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection