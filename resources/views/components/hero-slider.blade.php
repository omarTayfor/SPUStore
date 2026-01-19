@props(['slides' => []])

<div id="heroCarousel" class="carousel slide hero-slider" data-bs-ride="carousel" data-bs-interval="5000">
    <!-- Indicators -->
    <div class="carousel-indicators">
        @foreach($slides as $index => $slide)
            <button type="button" 
                    data-bs-target="#heroCarousel" 
                    data-bs-slide-to="{{ $index }}" 
                    class="{{ $index === 0 ? 'active' : '' }}"
                    aria-current="{{ $index === 0 ? 'true' : 'false' }}" 
                    aria-label="Slide {{ $index + 1 }}"></button>
        @endforeach
    </div>

    <!-- Slides -->
    <div class="carousel-inner">
        @forelse($slides as $index => $slide)
            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                <div class="hero-slide" style="background-image: url('{{ $slide['image'] ?? asset('images/hero-bg.jpg') }}');">
                    <div class="hero-overlay"></div>
                    <div class="container">
                        <div class="row align-items-center min-vh-50">
                            <div class="col-lg-6 col-md-8">
                                <div class="hero-content text-white">
                                    <h1 class="hero-title display-4 fw-bold mb-3">
                                        {{ $slide['title'] ?? __('app.welcome') }}
                                    </h1>
                                    <p class="hero-subtitle lead mb-4">
                                        {{ $slide['subtitle'] ?? __('app.hero_subtitle') }}
                                    </p>
                                    @if(isset($slide['button_text']) && isset($slide['button_link']))
                                        <a href="{{ $slide['button_link'] }}" 
                                           class="btn btn-primary btn-lg me-3">
                                            {{ $slide['button_text'] }}
                                        </a>
                                    @endif
                                    @if(isset($slide['secondary_button_text']) && isset($slide['secondary_button_link']))
                                        <a href="{{ $slide['secondary_button_link'] }}" 
                                           class="btn btn-outline-light btn-lg">
                                            {{ $slide['secondary_button_text'] }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <!-- Default slide if no slides provided -->
            <div class="carousel-item active">
                <div class="hero-slide" style="background-image: url('{{ asset('images/hero-bg.jpg') }}');">
                    <div class="hero-overlay"></div>
                    <div class="container">
                        <div class="row align-items-center min-vh-50">
                            <div class="col-lg-6 col-md-8">
                                <div class="hero-content text-white">
                                    <h1 class="hero-title display-4 fw-bold mb-3">
                                        @if(app()->getLocale() == 'ar')
                                            أفضل قطع غيار السيارات المستعملة
                                        @else
                                            Best Used Auto Parts Store
                                        @endif
                                    </h1>
                                    <p class="hero-subtitle lead mb-4">
                                        @if(app()->getLocale() == 'ar')
                                            جودة عالية وأسعار منافسة مع ضمان شامل على جميع القطع
                                        @else
                                            High quality and competitive prices with comprehensive warranty on all parts
                                        @endif
                                    </p>
                                    <a href="{{ route('products.index') }}" 
                                       class="btn btn-primary btn-lg me-3">
                                        <i class="fas fa-shopping-bag me-2"></i>
                                        {{ __('app.shop_now') }}
                                    </a>
                                    <a href="#advanced-search" 
                                       class="btn btn-outline-light btn-lg">
                                        <i class="fas fa-search me-2"></i>
                                        {{ __('app.advanced_search') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">{{ __('app.previous') }}</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">{{ __('app.next') }}</span>
    </button>
</div>

<style>
.hero-slider {
    position: relative;
    height: 60vh;
    min-height: 500px;
    overflow: hidden;
}

.hero-slide {
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    position: relative;
    display: flex;
    align-items: center;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(0, 123, 255, 0.8), rgba(0, 86, 179, 0.6));
    z-index: 1;
}

.hero-content {
    position: relative;
    z-index: 2;
    animation: fadeInUp 1s ease-out;
}

.hero-title {
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    line-height: 1.2;
}

.hero-subtitle {
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
    opacity: 0.95;
}

.min-vh-50 {
    min-height: 50vh;
}

/* Carousel Controls */
.carousel-control-prev,
.carousel-control-next {
    width: 5%;
    opacity: 0.7;
    transition: opacity 0.3s ease;
}

.carousel-control-prev:hover,
.carousel-control-next:hover {
    opacity: 1;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    width: 2rem;
    height: 2rem;
    background-size: 100%, 100%;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
}

/* Indicators */
.carousel-indicators {
    bottom: 20px;
}

.carousel-indicators [data-bs-target] {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin: 0 5px;
    background-color: rgba(255, 255, 255, 0.5);
    border: 2px solid rgba(255, 255, 255, 0.8);
    transition: all 0.3s ease;
}

.carousel-indicators .active {
    background-color: white;
    transform: scale(1.2);
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* RTL Support */
[dir="rtl"] .hero-content {
    text-align: right;
}

[dir="rtl"] .carousel-control-prev {
    right: 0;
    left: auto;
}

[dir="rtl"] .carousel-control-next {
    left: 0;
    right: auto;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .hero-slider {
        height: 50vh;
        min-height: 400px;
    }
    
    .hero-title {
        font-size: 2rem !important;
    }
    
    .hero-subtitle {
        font-size: 1rem;
    }
    
    .btn-lg {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
    }
    
    .hero-content .btn {
        display: block;
        width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .hero-content .btn:last-child {
        margin-bottom: 0;
    }
}

@media (max-width: 576px) {
    .hero-slider {
        height: 45vh;
        min-height: 350px;
    }
    
    .hero-title {
        font-size: 1.5rem !important;
    }
    
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        width: 1.5rem;
        height: 1.5rem;
    }
}
</style>