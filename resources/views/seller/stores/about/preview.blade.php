@extends('layouts.seller.app')



@section('content')
<style>
    .modern-container {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }

    .preview-card {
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

    .about-banner {
        position: relative;
        overflow: hidden;
        height: 400px;
        background: linear-gradient(135deg, #d4af37 0%, #f4e197 100%);
    }

    .about-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.3s ease;
    }

    .about-banner:hover img {
        transform: scale(1.05);
    }

    .banner-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.6));
        padding: 2rem;
        color: white;
    }

    .no-banner {
        height: 400px;
        background: linear-gradient(135deg, #d4af37 0%, #f4e197 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        font-weight: 600;
    }

    .about-content {
        padding: 3rem;
        background: white;
    }

    .store-title {
        color: #d4af37;
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 2rem;
        text-align: center;
        position: relative;
        padding-bottom: 1rem;
    }

    .store-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 3px;
        background: linear-gradient(135deg, #d4af37 0%, #f4e197 100%);
        border-radius: 2px;
    }

    .content-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
        text-align: justify;
        margin-bottom: 3rem;
        padding: 2rem;
        background: linear-gradient(135deg, #fafafa 0%, #ffffff 100%);
        border-radius: 15px;
        border-left: 5px solid #d4af37;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    }

    .mission-section {
        background: linear-gradient(135deg, #d4af37 0%, #f4e197 100%);
        color: white;
        padding: 3rem;
        border-radius: 20px;
        margin: 3rem 0;
        box-shadow: 0 15px 40px rgba(212, 175, 55, 0.3);
        position: relative;
        overflow: hidden;
    }

    .mission-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    }

    .mission-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        text-align: center;
        position: relative;
        z-index: 2;
    }

    .mission-text {
        font-size: 1.2rem;
        line-height: 1.8;
        text-align: center;
        position: relative;
        z-index: 2;
        font-style: italic;
    }

    .social-section {
        background: white;
        padding: 3rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(212, 175, 55, 0.1);
    }

    .social-title {
        color: #d4af37;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 2rem;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .social-links {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        justify-content: center;
    }

    .social-btn {
        padding: 1rem 2rem;
        border-radius: 50px;
        border: none;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        min-width: 150px;
        justify-content: center;
    }

    .social-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        text-decoration: none;
    }

    .btn-phone {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
    }

    .btn-email {
        background: linear-gradient(135deg, #007bff 0%, #6f42c1 100%);
        color: white;
    }

    .btn-facebook {
        background: linear-gradient(135deg, #1877f2 0%, #42a5f5 100%);
        color: white;
    }

    .btn-instagram {
        background: linear-gradient(135deg, #e4405f 0%, #fd79a8 100%);
        color: white;
    }

    .btn-whatsapp {
        background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
        color: white;
    }

    .alert-modern {
        border-radius: 15px;
        border: none;
        padding: 2rem;
        text-align: center;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .alert-warning {
        background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
        color: #856404;
        border-left: 5px solid #ffc107;
    }

    .alert-info {
        background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
        color: #0c5460;
        border-left: 5px solid #d4af37;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #6c757d;
    }

    .empty-state-icon {
        font-size: 4rem;
        color: #d4af37;
        margin-bottom: 1rem;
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
        
        .about-content {
            padding: 2rem;
        }
        
        .store-title {
            font-size: 2rem;
        }
        
        .social-links {
            flex-direction: column;
            align-items: center;
        }
        
        .social-btn {
            width: 100%;
            max-width: 300px;
        }
        
        .mission-section {
            padding: 2rem;
        }
    }
</style>

<div class="modern-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="preview-card">
                    <div class="card-header-modern d-flex justify-content-between align-items-center flex-wrap">
                        <h1 class="card-title">
                            <i class="fas fa-eye me-2"></i>About Page Preview
                        </h1>
                        <a href="{{ route('seller.stores.about.edit') }}" class="btn-gold">
                            <i class="fas fa-edit"></i>Edit Page
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <div class="about-page-preview">
                            @if(isset($store) && $store && $store->about_banner_img)
                                <div class="about-banner">
                                    <img src="{{ $store->about_banner_img }}" alt="{{ $store->name ?? 'Store Banner' }}">
                                    <div class="banner-overlay">
                                        <h2 class="mb-0">{{ $store->name ?? 'Your Store' }}</h2>
                                    </div>
                                </div>
                            @else
                                <div class="no-banner">
                                    <div class="text-center">
                                        <i class="fas fa-image fa-3x mb-3"></i>
                                        <h3>No Banner Image</h3>
                                        <p>Add a banner image to make your about page more attractive</p>
                                    </div>
                                </div>
                            @endif

                            <div class="about-content">
                                <h1 class="store-title">
                                    About {{ isset($store) && $store && $store->name ? $store->name : 'Your Store' }}
                                </h1>
                                
                                @if(isset($store) && $store && $store->about_content)
                                    <div class="content-text">
                                        {!! nl2br(e($store->about_content)) !!}
                                    </div>
                                @else
                                    <div class="alert alert-warning alert-modern">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        You haven't added any content to your about page yet. Share your store's story!
                                    </div>
                                @endif

                                @if(isset($store) && $store && $store->mission_statement)
                                    <div class="mission-section">
                                        <h3 class="mission-title">
                                            <i class="fas fa-bullseye me-2"></i>Our Mission
                                        </h3>
                                        <div class="mission-text">
                                            "{!! nl2br(e($store->mission_statement)) !!}"
                                        </div>
                                    </div>
                                @endif

                                <div class="social-section">
                                    <h3 class="social-title">
                                        <i class="fas fa-heart"></i>Connect With Us
                                    </h3>
                                    
                                    @php
                                        $hasContact = false;
                                        if(isset($store) && $store) {
                                            $hasContact = $store->phone || $store->email || $store->facebook || $store->instagram || $store->whatsapp;
                                        }
                                    @endphp

                                    @if($hasContact)
                                        <div class="social-links">
                                            @if(isset($store) && $store && $store->phone)
                                                <a href="tel:{{ $store->phone }}" class="social-btn btn-phone">
                                                    <i class="fas fa-phone"></i>{{ $store->phone }}
                                                </a>
                                            @endif

                                            @if(isset($store) && $store && $store->email)
                                                <a href="mailto:{{ $store->email }}" class="social-btn btn-email">
                                                    <i class="fas fa-envelope"></i>{{ $store->email }}
                                                </a>
                                            @endif

                                            @if(isset($store) && $store && $store->facebook)
                                                <a href="{{ $store->facebook }}" target="_blank" class="social-btn btn-facebook">
                                                    <i class="fab fa-facebook"></i>Facebook
                                                </a>
                                            @endif

                                            @if(isset($store) && $store && $store->instagram)
                                                <a href="{{ $store->instagram }}" target="_blank" class="social-btn btn-instagram">
                                                    <i class="fab fa-instagram"></i>Instagram
                                                </a>
                                            @endif

                                            @if(isset($store) && $store && $store->whatsapp)
                                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $store->whatsapp) }}" target="_blank" class="social-btn btn-whatsapp">
                                                    <i class="fab fa-whatsapp"></i>WhatsApp
                                                </a>
                                            @endif
                                        </div>
                                    @else
                                        <div class="alert alert-info alert-modern">
                                            <i class="fas fa-info-circle"></i>
                                            Add your contact information and social media links to help customers connect with you!
                                        </div>
                                    @endif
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