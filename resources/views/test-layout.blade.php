@extends('layouts.app')

@section('title', 'Navbar Test')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3>Navbar Functionality Test</h3>
                </div>
                <div class="card-body">
                    <p><strong>Current Language:</strong> {{ app()->getLocale() }}</p>
                    <p><strong>Direction:</strong> {{ app()->getLocale() == 'ar' ? 'RTL' : 'LTR' }}</p>
                    <p><strong>Cart Count:</strong> <span id="current-cart-count">{{ $cartCount ?? 0 }}</span></p>
                    
                    <hr>
                    
                    <h4>{{ __('app.car_brands') }} ({{ isset($navbarBrands) ? $navbarBrands->count() : 0 }})</h4>
                    @if(isset($navbarBrands) && $navbarBrands->count() > 0)
                        <ul>
                            @foreach($navbarBrands as $brand)
                                <li>
                                    <strong>{{ $brand->name }}</strong> ({{ $brand->models->count() }} models)
                                    @if($brand->models->count() > 0)
                                        <ul>
                                            @foreach($brand->models as $model)
                                                <li>{{ $model->name }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No brands found. Please run the seeder.</p>
                    @endif
                    
                    <hr>
                    
                    <h4>Test Dynamic Model Loading</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <label for="test-brand-select" class="form-label">Select Brand:</label>
                            <select class="form-select" id="test-brand-select" data-load-models="#test-model-select">
                                <option value="">{{ __('app.select_brand') }}</option>
                                @if(isset($navbarBrands))
                                    @foreach($navbarBrands as $brand)
                                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="test-model-select" class="form-label">Select Model:</label>
                            <select class="form-select" id="test-model-select">
                                <option value="">{{ __('app.select_model') }}</option>
                            </select>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h4>Test Cart Functions</h4>
                    <div class="d-flex gap-2">
                        <button class="btn btn-success" onclick="testAddToCart()">
                            Add Item to Cart
                        </button>
                        <button class="btn btn-warning" onclick="testRemoveFromCart()">
                            Remove Item from Cart
                        </button>
                        <button class="btn btn-info" onclick="testUpdateCartCount()">
                            Update Cart Count
                        </button>
                    </div>
                    
                    <hr>
                    
                    <div class="mt-4">
                        <a href="{{ route('locale.switch', app()->getLocale() == 'ar' ? 'en' : 'ar') }}" 
                           class="btn btn-primary">
                            {{ __('app.language') }}: 
                            {{ app()->getLocale() == 'ar' ? 'English' : 'العربية' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let testCartCount = {{ $cartCount ?? 0 }};

function testAddToCart() {
    testCartCount++;
    updateCartCount(testCartCount);
    document.getElementById('current-cart-count').textContent = testCartCount;
    
    // Show success message
    showMessage('Item added to cart!', 'success');
}

function testRemoveFromCart() {
    if (testCartCount > 0) {
        testCartCount--;
        updateCartCount(testCartCount);
        document.getElementById('current-cart-count').textContent = testCartCount;
        showMessage('Item removed from cart!', 'warning');
    } else {
        showMessage('Cart is already empty!', 'info');
    }
}

function testUpdateCartCount() {
    const randomCount = Math.floor(Math.random() * 10) + 1;
    testCartCount = randomCount;
    updateCartCount(testCartCount);
    document.getElementById('current-cart-count').textContent = testCartCount;
    showMessage(`Cart count updated to ${randomCount}!`, 'info');
}

function showMessage(message, type) {
    // Create alert element
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alert.style.top = '100px';
    alert.style.right = '20px';
    alert.style.zIndex = '9999';
    alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alert);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if (alert.parentNode) {
            alert.parentNode.removeChild(alert);
        }
    }, 3000);
}

// Test search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.querySelector('.search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const query = this.querySelector('input[name="q"]').value;
            showMessage(`Search submitted: "${query}"`, 'info');
        });
    }
});
</script>
@endpush