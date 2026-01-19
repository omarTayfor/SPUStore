@extends('layouts.app')

@section('title', $product->name . ' - ' . __('auto_parts_store'))

@push('styles')
<style>
    :root {
        --product-primary: #00095b;
        --product-secondary: #E9ECEF;
        --product-success: #28a745;
        --product-danger: #dc3545;
        --product-warning: #FFC107;
        --product-info: #17a2b8;
        --product-light: #F8F9FA;
        --product-dark: #212529;
        --product-border: #dee2e6;
        --product-shadow: rgba(0, 0, 0, 0.1);
        --product-shadow-hover: rgba(0, 0, 0, 0.15);
        --gradient-primary: linear-gradient(135deg, #00095b 0%, #1e3d6f 100%);
        --gradient-accent: linear-gradient(135deg, #FFC107 0%, #ffd54f 100%);
    }

    [dir="rtl"] {
        direction: rtl;
        text-align: right;
    }

    [dir="ltr"] {
        direction: ltr;
        text-align: left;
    }

    /* Hero Section with Product */
    .product-hero-section {
        background: var(--gradient-primary);
        color: white;
        padding: 1.5rem 0;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
    }

    .product-hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
        opacity: 0.3;
    }

    .product-hero-content {
        position: relative;
        z-index: 2;
    }

    /* Breadcrumb Modern Style */
    .product-breadcrumb {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 0.5rem 1rem;
        border-radius: 50px;
        margin-bottom: 0;
        display: inline-block;
        font-size: 0.85rem;
    }

    .product-breadcrumb .breadcrumb {
        margin: 0;
        background: transparent;
    }

    .product-breadcrumb .breadcrumb-item {
        color: rgba(255, 255, 255, 0.9);
    }

    .product-breadcrumb .breadcrumb-item a {
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        transition: all 0.3s;
    }

    .product-breadcrumb .breadcrumb-item a:hover {
        color: var(--product-warning);
        transform: translateX(3px);
    }

    [dir="rtl"] .product-breadcrumb .breadcrumb-item a:hover {
        transform: translateX(-3px);
    }

    .product-breadcrumb .breadcrumb-item.active {
        color: var(--product-warning);
        font-weight: 600;
    }

    /* Main Product Container - Card Style */
    .product-main-card {
        background: white;
        border-radius: 25px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin-bottom: 3rem;
        position: relative;
    }

    .product-main-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--gradient-accent);
    }

    /* Image Gallery - Modern Sticky */
    .product-image-section {
        position: sticky;
        top: 80px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 1rem;
        min-height: 450px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .product-main-image-wrapper {
        position: relative;
        background: white;
        border-radius: 15px;
        padding: 1rem;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .product-main-image-wrapper::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(0, 9, 91, 0.05) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .product-main-image {
        width: 100%;
        height: 350px;
        object-fit: contain;
        position: relative;
        z-index: 2;
        border-radius: 10px;
        cursor: zoom-in;
        transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .product-main-image:hover {
        transform: scale(1.05);
    }

    /* Image Badges */
    .image-badges {
        position: absolute;
        top: 1rem;
        left: 1rem;
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .image-badge {
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.75rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(10px);
    }

    .image-badge.featured {
        background: var(--gradient-accent);
        color: #000;
    }

    .image-badge.new {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
    }

    /* Thumbnails - Horizontal Scroll */
    .product-thumbnails-container {
        margin-top: 1rem;
        position: relative;
    }

    .product-thumbnails {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        padding: 1rem;
        scrollbar-width: thin;
        scrollbar-color: var(--product-primary) transparent;
    }

    .product-thumbnails::-webkit-scrollbar {
        height: 6px;
    }

    .product-thumbnails::-webkit-scrollbar-track {
        background: transparent;
    }

    .product-thumbnails::-webkit-scrollbar-thumb {
        background: var(--product-primary);
        border-radius: 3px;
    }

    .product-thumbnail {
        min-width: 80px;
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px solid transparent;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: white;
        padding: 0.25rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .product-thumbnail:hover {
        border-color: var(--product-primary);
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 8px 25px rgba(0, 9, 91, 0.3);
    }

    .product-thumbnail.active {
        border-color: var(--product-warning);
        box-shadow: 0 0 0 3px var(--product-warning), 0 8px 25px rgba(255, 193, 7, 0.4);
        transform: translateY(-5px);
    }

    /* Product Info Section */
    .product-info-section {
        padding: 1.5rem;
        background: white;
    }

    .product-title-section {
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--product-light);
    }

    .product-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--product-dark);
        margin-bottom: 0.5rem;
        line-height: 1.3;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .product-subtitle {
        color: #6c757d;
        font-size: 0.9rem;
        margin: 0;
    }

    /* Price Section - Modern Card */
    .product-price-card {
        background: var(--gradient-primary);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 15px;
        margin-bottom: 1rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 9, 91, 0.3);
    }

    .product-price-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }

    .price-label {
        font-size: 0.75rem;
        opacity: 0.9;
        margin-bottom: 0.25rem;
        font-weight: 600;
    }

    .price-wrapper {
        display: flex;
        align-items: baseline;
        gap: 0.25rem;
    }

    .product-price-currency {
        font-size: 1rem;
        font-weight: 700;
        opacity: 0.9;
    }

    .product-price {
        font-size: 2rem;
        font-weight: 900;
        margin: 0;
        line-height: 1;
        position: relative;
        z-index: 2;
    }

    .product-stock-status {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
        margin-bottom: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    .product-stock-status::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .product-stock-status:hover::before {
        left: 100%;
    }

    .product-stock-status.in-stock {
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.1), rgba(40, 167, 69, 0.05));
        color: var(--product-success);
        border: 2px solid var(--product-success);
    }

    .product-stock-status.out-of-stock {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.1), rgba(220, 53, 69, 0.05));
        color: var(--product-danger);
        border: 2px solid var(--product-danger);
    }

    .stock-icon {
        font-size: 1rem;
    }

    /* Specifications - Modern Grid */
    .product-specifications {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 15px;
        padding: 1rem;
        margin-bottom: 1rem;
        border: 2px solid var(--product-light);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .specs-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--product-primary);
    }

    .specs-header h5 {
        color: var(--product-primary);
        font-weight: 800;
        font-size: 1rem;
        margin: 0;
    }

    .specs-header i {
        font-size: 1rem;
        color: var(--product-warning);
    }

    .specs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.5rem;
    }

    .spec-item {
        background: white;
        padding: 0.75rem;
        border-radius: 10px;
        border-left: 3px solid var(--product-primary);
        transition: all 0.3s;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    [dir="rtl"] .spec-item {
        border-left: none;
        border-right: 3px solid var(--product-primary);
    }

    .spec-item:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 20px rgba(0, 9, 91, 0.15);
    }

    [dir="rtl"] .spec-item:hover {
        transform: translateX(-5px);
    }

    .spec-label {
        font-weight: 700;
        color: var(--product-dark);
        font-size: 0.75rem;
        margin-bottom: 0.25rem;
        display: block;
    }

    .spec-value {
        color: #6c757d;
        font-size: 0.85rem;
        font-weight: 600;
    }

    /* Description - Modern Card */
    .product-description {
        background: white;
        border: 2px solid var(--product-light);
        border-radius: 15px;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .description-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--product-primary);
    }

    .description-header h5 {
        color: var(--product-primary);
        font-weight: 800;
        font-size: 1rem;
        margin: 0;
    }

    .description-header i {
        font-size: 1rem;
        color: var(--product-warning);
    }

    .product-description p {
        color: #495057;
        line-height: 1.6;
        margin: 0;
        font-size: 0.85rem;
    }

    /* Action Buttons - Modern Style */
    .product-actions {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 15px;
        padding: 1rem;
        border: 2px solid var(--product-light);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
        padding: 0.75rem;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .quantity-selector label {
        font-weight: 700;
        color: var(--product-dark);
        margin: 0;
        font-size: 0.9rem;
    }

    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--product-light);
        border-radius: 10px;
        padding: 0.25rem;
    }

    .quantity-btn {
        width: 32px;
        height: 32px;
        border: none;
        background: var(--product-primary);
        color: white;
        border-radius: 8px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .quantity-btn:hover {
        background: var(--product-info);
        transform: scale(1.1);
    }

    .quantity-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .quantity-input {
        width: 60px;
        padding: 0.5rem;
        border: 2px solid var(--product-border);
        border-radius: 8px;
        text-align: center;
        font-weight: 700;
        font-size: 0.9rem;
        background: white;
    }

    .quantity-input:focus {
        outline: none;
        border-color: var(--product-primary);
        box-shadow: 0 0 0 3px rgba(0, 9, 91, 0.1);
    }

    .action-buttons-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 0.5rem;
    }

    .btn-action {
        padding: 0.75rem 1rem;
        font-weight: 700;
        font-size: 0.85rem;
        border-radius: 10px;
        border: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .btn-action::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-action:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-action span {
        position: relative;
        z-index: 2;
    }

    .btn-action i {
        position: relative;
        z-index: 2;
        font-size: 1rem;
    }

    .btn-add-cart {
        background: var(--gradient-primary);
        color: white;
        box-shadow: 0 6px 25px rgba(0, 9, 91, 0.4);
    }

    .btn-add-cart:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 35px rgba(0, 9, 91, 0.5);
    }

    .btn-add-cart:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .btn-wishlist {
        background: white;
        color: var(--product-danger);
        border: 2px solid var(--product-danger);
    }

    .btn-wishlist:hover {
        background: var(--product-danger);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 6px 25px rgba(220, 53, 69, 0.4);
    }

    .btn-share {
        background: white;
        color: var(--product-info);
        border: 2px solid var(--product-info);
    }

    .btn-share:hover {
        background: var(--product-info);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 6px 25px rgba(23, 162, 184, 0.4);
    }

    /* Related Products - Modern Section */
    .related-products-section {
        margin-top: 2rem;
        padding: 1.5rem 0;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-radius: 20px;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--product-dark);
        margin-bottom: 1.5rem;
        text-align: center;
        position: relative;
        padding-bottom: 0.75rem;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 3px;
        background: var(--gradient-accent);
        border-radius: 3px;
    }

    [dir="rtl"] .section-title::after {
        left: auto;
        right: 50%;
        transform: translateX(50%);
    }

    .related-product-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: inherit;
        position: relative;
        overflow: hidden;
    }

    .related-product-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-accent);
        transform: scaleX(0);
        transition: transform 0.4s;
    }

    .related-product-card:hover::before {
        transform: scaleX(1);
    }

    .related-product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
        text-decoration: none;
        color: inherit;
    }

    .related-product-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: var(--product-light);
        transition: transform 0.4s;
    }

    .related-product-card:hover .related-product-image {
        transform: scale(1.1);
    }

    .related-product-info {
        padding: 1rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .related-product-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--product-dark);
        margin-bottom: 0.5rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .related-product-price {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--product-primary);
        margin-top: auto;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .product-image-section {
            position: static;
            min-height: auto;
        }

        .product-main-image {
            height: 300px;
        }

        .product-info-section {
            padding: 1rem;
        }

        .product-title {
            font-size: 1.25rem;
        }

        .product-price {
            font-size: 1.75rem;
        }

        .action-buttons-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .product-hero-section {
            padding: 1rem 0;
        }

        .product-main-image {
            height: 250px;
        }

        .product-thumbnail {
            min-width: 70px;
            width: 70px;
            height: 70px;
        }

        .product-title {
            font-size: 1.1rem;
        }

        .product-price {
            font-size: 1.5rem;
        }

        .specs-grid {
            grid-template-columns: 1fr;
        }

        .quantity-selector {
            flex-direction: column;
            align-items: stretch;
        }

        .quantity-controls {
            justify-content: center;
        }
    }

    /* Image Modal */
    .image-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.95);
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(10px);
    }

    .image-modal.active {
        display: flex;
    }

    .image-modal-content {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
        border-radius: 15px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    }

    .image-modal-close {
        position: absolute;
        top: 30px;
        right: 30px;
        color: white;
        font-size: 50px;
        font-weight: bold;
        cursor: pointer;
        z-index: 10000;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transition: all 0.3s;
    }

    [dir="rtl"] .image-modal-close {
        right: auto;
        left: 30px;
    }

    .image-modal-close:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: rotate(90deg);
    }

    /* Loading States */
    .btn-loading {
        position: relative;
        color: transparent !important;
    }

    .btn-loading::after {
        content: '';
        position: absolute;
        width: 24px;
        height: 24px;
        top: 50%;
        left: 50%;
        margin-left: -12px;
        margin-top: -12px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Notification Styles */
    .product-notification {
        position: fixed;
        top: 30px;
        right: 30px;
        z-index: 10000;
        min-width: 350px;
        padding: 1.5rem 2rem;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        animation: slideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        backdrop-filter: blur(10px);
    }

    [dir="rtl"] .product-notification {
        right: auto;
        left: 30px;
    }

    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    [dir="rtl"] @keyframes slideIn {
        from {
            transform: translateX(-100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<div class="product-hero-section">
    <div class="container">
        <div class="product-hero-content">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="product-breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.index') }}">{{ __('products') }}</a></li>
                    @if($product->category)
                        <li class="breadcrumb-item"><a href="{{ route('products.category', $product->category->slug) }}">{{ $product->category->name }}</a></li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($product->name, 50) }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container mb-5">
    <!-- Main Product Card -->
    <div class="product-main-card">
        <div class="row g-0">
            <!-- Product Images Section -->
            <div class="col-lg-6">
                <div class="product-image-section">
                    @if($product->images && $product->images->count() > 0)
                        <div class="product-main-image-wrapper">
                            <!-- Image Badges -->
                            <div class="image-badges">
                                @if($product->is_featured)
                                    <span class="image-badge featured">
                                        <i class="fas fa-star me-1"></i> مميز
                                    </span>
                                @endif
                                @if($product->is_new_arrival)
                                    <span class="image-badge new">
                                        <i class="fas fa-sparkles me-1"></i> جديد
                                    </span>
                                @endif
                            </div>

                            <!-- Main Image -->
                            <img id="mainProductImage" 
                                 src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                 alt="{{ $product->name }}" 
                                 class="product-main-image"
                                 onclick="openImageModal(this.src)">
                        </div>
                        
                        <!-- Thumbnails -->
                        @if($product->images->count() > 1)
                            <div class="product-thumbnails-container">
                                <div class="product-thumbnails">
                                    @foreach($product->images as $index => $image)
                                        <img src="{{ asset('storage/' . $image->image_path) }}" 
                                             alt="{{ $product->name }} - {{ $index + 1 }}"
                                             class="product-thumbnail {{ $index === 0 ? 'active' : '' }}"
                                             onclick="changeMainImage('{{ asset('storage/' . $image->image_path) }}', this)">
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @else
                        <!-- No Image Placeholder -->
                        <div class="product-main-image-wrapper">
                            <img src="{{ asset('images/no-image.png') }}" 
                                 alt="{{ __('no_image_available') }}" 
                                 class="product-main-image">
                        </div>
                    @endif
                </div>
            </div>

            <!-- Product Information Section -->
            <div class="col-lg-6">
                <div class="product-info-section">
                    <!-- Title Section -->
                    <div class="product-title-section">
                        <h1 class="product-title">{{ $product->name }}</h1>
                        @if($product->sku)
                            <p class="product-subtitle">
                                <i class="fas fa-barcode me-2"></i>
                                {{ __('product_code') }}: <strong>{{ $product->sku }}</strong>
                            </p>
                        @endif
                    </div>

                    <!-- Price Card -->
                    <div class="product-price-card">
                        <div class="price-label">{{ __('price') }}</div>
                        <div class="price-wrapper">
                            <span class="product-price-currency">$</span>
                            <h2 class="product-price">{{ number_format($product->price, 2) }}</h2>
                        </div>
                    </div>

                    <!-- Stock Status -->
                    @if($product->stock_quantity > 0)
                        <div class="product-stock-status in-stock">
                            <i class="fas fa-check-circle stock-icon"></i>
                            <span>{{ __('available_in_stock', ['quantity' => $product->stock_quantity]) }}</span>
                        </div>
                    @else
                        <div class="product-stock-status out-of-stock">
                            <i class="fas fa-times-circle stock-icon"></i>
                            <span>{{ __('currently_unavailable') }}</span>
                        </div>
                    @endif

                    <!-- Product Specifications -->
                    <div class="product-specifications">
                        <div class="specs-header">
                            <i class="fas fa-list-check"></i>
                            <h5>{{ __('specifications') }}</h5>
                        </div>
                        <div class="specs-grid">
                            @if($product->brand)
                                <div class="spec-item">
                                    <span class="spec-label">{{ __('brand_name') }}</span>
                                    <span class="spec-value">{{ $product->brand->name }}</span>
                                </div>
                            @endif
                            @if($product->model)
                                <div class="spec-item">
                                    <span class="spec-label">{{ __('model_name') }}</span>
                                    <span class="spec-value">{{ $product->model->name }}</span>
                                </div>
                            @endif
                            @if($product->generation)
                                <div class="spec-item">
                                    <span class="spec-label">{{ __('generation') }}</span>
                                    <span class="spec-value">{{ $product->generation->generation_display }}</span>
                                </div>
                            @endif
                            @if($product->category)
                                <div class="spec-item">
                                    <span class="spec-label">{{ __('category_name') }}</span>
                                    <span class="spec-value">{{ $product->category->name }}</span>
                                </div>
                            @endif
                            @if($product->production_years)
                                <div class="spec-item">
                                    <span class="spec-label">{{ __('production_years') }}</span>
                                    <span class="spec-value">{{ $product->production_years }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Product Description -->
                    @if($product->description)
                        <div class="product-description">
                            <div class="description-header">
                                <i class="fas fa-file-alt"></i>
                                <h5>{{ __('product_description') }}</h5>
                            </div>
                            <p>{{ $product->description }}</p>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="product-actions">
                        @if($product->stock_quantity > 0)
                            <div class="quantity-selector">
                                <label for="productQuantity">{{ __('quantity') }}:</label>
                                <div class="quantity-controls">
                                    <button type="button" class="quantity-btn" onclick="decreaseQuantity()">-</button>
                                    <input type="number" 
                                           id="productQuantity" 
                                           class="quantity-input" 
                                           value="1" 
                                           min="1" 
                                           max="{{ $product->stock_quantity }}"
                                           onchange="validateQuantity()">
                                    <button type="button" class="quantity-btn" onclick="increaseQuantity()">+</button>
                                </div>
                            </div>
                        @endif

                        <div class="action-buttons-grid">
                            @if($product->stock_quantity > 0)
                                <button type="button" 
                                        class="btn-action btn-add-cart" 
                                        id="addToCartBtn"
                                        onclick="addToCart({{ $product->id }})">
                                    <i class="fas fa-shopping-cart"></i>
                                    <span>{{ __('add_to_cart_button') }}</span>
                                </button>
                            @endif

                            <button type="button" 
                                    class="btn-action btn-wishlist" 
                                    onclick="toggleWishlist({{ $product->id }})">
                                <i class="far fa-heart"></i>
                                <span>{{ __('add_to_wishlist_button') }}</span>
                            </button>

                            <button type="button" 
                                    class="btn-action btn-share" 
                                    onclick="shareProduct()">
                                <i class="fas fa-share-alt"></i>
                                <span>{{ __('share_button') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products Section -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="related-products-section">
            <div class="container">
                <h2 class="section-title">{{ __('related_products_title') }}</h2>
                <div class="row g-4">
                    @foreach($relatedProducts as $relatedProduct)
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <a href="{{ route('products.show', $relatedProduct->sku) }}" class="related-product-card">
                                <img src="{{ $relatedProduct->primaryImage ? asset('storage/' . $relatedProduct->primaryImage->image_path) : asset('images/no-image.png') }}" 
                                     alt="{{ $relatedProduct->name }}" 
                                     class="related-product-image">
                                <div class="related-product-info">
                                    <h6 class="related-product-title">{{ $relatedProduct->name }}</h6>
                                    <div class="related-product-price">${{ number_format($relatedProduct->price, 2) }}</div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Image Modal -->
<div id="imageModal" class="image-modal" onclick="closeImageModal(event)">
    <span class="image-modal-close" onclick="closeImageModal(event)">&times;</span>
    <img id="modalImage" class="image-modal-content" src="" alt="Product Image">
</div>
@endsection

@push('scripts')
<script>
    // Change main image when thumbnail is clicked
    function changeMainImage(imageSrc, thumbnail) {
        document.getElementById('mainProductImage').src = imageSrc;
        
        // Update active thumbnail
        document.querySelectorAll('.product-thumbnail').forEach(thumb => {
            thumb.classList.remove('active');
        });
        thumbnail.classList.add('active');
    }

    // Quantity controls
    function increaseQuantity() {
        const input = document.getElementById('productQuantity');
        const max = parseInt(input.max) || 999;
        const current = parseInt(input.value) || 1;
        if (current < max) {
            input.value = current + 1;
        }
    }

    function decreaseQuantity() {
        const input = document.getElementById('productQuantity');
        const current = parseInt(input.value) || 1;
        if (current > 1) {
            input.value = current - 1;
        }
    }

    function validateQuantity() {
        const input = document.getElementById('productQuantity');
        const max = parseInt(input.max) || 999;
        const min = parseInt(input.min) || 1;
        let value = parseInt(input.value) || 1;
        
        if (value > max) {
            value = max;
            showNotification('{{ __("الكمية المتاحة: :quantity", ["quantity" => $product->stock_quantity]) }}', 'error');
        } else if (value < min) {
            value = min;
        }
        
        input.value = value;
    }

    // Open image modal
    function openImageModal(imageSrc) {
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImage');
        modalImg.src = imageSrc;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // Close image modal
    function closeImageModal(event) {
        if (event && event.target && event.target.closest('.image-modal-content')) {
            return;
        }
        const modal = document.getElementById('imageModal');
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageModal();
        }
    });

    // Add to cart functionality
    function addToCart(productId) {
        const quantityInput = document.getElementById('productQuantity');
        const quantity = parseInt(quantityInput.value) || 1;
        const maxQuantity = parseInt(quantityInput.max) || 1;
        
        if (quantity > maxQuantity) {
            showNotification('{{ __("الكمية المتاحة: :quantity", ["quantity" => $product->stock_quantity]) }}', 'error');
            quantityInput.value = maxQuantity;
            return;
        }
        
        const button = document.getElementById('addToCartBtn');
        const originalHTML = button.innerHTML;
        button.disabled = true;
        button.classList.add('btn-loading');

        $.ajax({
            url: '{{ route("cart.add") }}',
            method: 'POST',
            data: {
                product_id: productId,
                quantity: quantity,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                button.classList.remove('btn-loading');
                if (response.success) {
                    showNotification('{{ __("تم إضافة المنتج إلى العربة بنجاح!") }}', 'success');
                    updateCartCount();
                    
                    button.innerHTML = '<i class="fas fa-check"></i><span>{{ __("تمت الإضافة!") }}</span>';
                    button.style.background = 'linear-gradient(135deg, #28a745, #20c997)';
                    
                    setTimeout(() => {
                        button.innerHTML = originalHTML;
                        button.style.background = '';
                        button.disabled = false;
                    }, 2000);
                } else {
                    showNotification(response.message || '{{ __("حدث خطأ أثناء إضافة المنتج إلى العربة") }}', 'error');
                    button.disabled = false;
                }
            },
            error: function(xhr) {
                button.classList.remove('btn-loading');
                console.error('Error:', xhr);
                let errorMessage = '{{ __("حدث خطأ أثناء إضافة المنتج إلى العربة") }}';
                
                if (xhr.status === 429) {
                    errorMessage = '{{ __("طلبات كثيرة جداً. يرجى المحاولة لاحقاً.") }}';
                } else if (xhr.status === 422) {
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        errorMessage = Object.values(errors).flat().join(', ');
                    }
                } else if (xhr.responseJSON?.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                
                showNotification(errorMessage, 'error');
                button.disabled = false;
            }
        });
    }

    // Toggle wishlist
    function toggleWishlist(productId) {
        @guest
            window.location.href = '{{ route("login") }}';
            return;
        @endguest

        const button = event.target.closest('.btn-wishlist');
        const originalHTML = button.innerHTML;
        button.disabled = true;

        fetch('{{ route("wishlist.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: productId
            })
        })
        .then(response => {
            if (response.status === 401) {
                window.location.href = '{{ route("login") }}';
                return;
            }
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data && data.success) {
                showNotification('{{ __("تم إضافة المنتج إلى المفضلة!") }}', 'success');
                button.innerHTML = '<i class="fas fa-heart"></i><span>{{ __("في المفضلة") }}</span>';
                button.style.background = 'var(--product-danger)';
                button.style.color = 'white';
                button.style.borderColor = 'var(--product-danger)';
            } else if (data) {
                showNotification(data.message || '{{ __("حدث خطأ أثناء إضافة المنتج إلى المفضلة") }}', 'error');
            }
            button.disabled = false;
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('{{ __("حدث خطأ أثناء إضافة المنتج إلى المفضلة") }}', 'error');
            button.disabled = false;
        });
    }

    // Share product
    function shareProduct() {
        if (navigator.share) {
            navigator.share({
                title: '{{ $product->name }}',
                text: '{{ __('watch_this_amazing_product') }}',
                url: window.location.href
            }).then(() => {
                showNotification('{{ __('تم مشاركة المنتج بنجاح!') }}', 'success');
            }).catch(() => {
                // User cancelled or error occurred
            });
        } else {
            navigator.clipboard.writeText(window.location.href).then(() => {
                showNotification('{{ __('تم نسخ رابط المنتج!') }}', 'success');
            }).catch(() => {
                showNotification('{{ __('حدث خطأ أثناء مشاركة المنتج') }}', 'error');
            });
        }
    }

    // Show notification
    function showNotification(message, type) {
        // Remove existing notifications
        document.querySelectorAll('.product-notification').forEach(notif => notif.remove());

        const notification = document.createElement('div');
        notification.className = `product-notification alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
        notification.innerHTML = `
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} fs-4"></i>
                <span>${message}</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.animation = 'slideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1) reverse';
                setTimeout(() => notification.remove(), 400);
            }
        }, 3000);
    }

    // Update cart count
    function updateCartCount() {
        fetch('{{ route("api.cart.count") }}')
            .then(response => response.json())
            .then(data => {
                const cartCountElement = document.getElementById('cart-count');
                if (cartCountElement) {
                    cartCountElement.textContent = data.count;
                    cartCountElement.classList.remove('d-none');
                }
            })
            .catch(error => console.error('Error updating cart count:', error));
    }
</script>
@endpush
