<footer class="modern-footer">
    <!-- Main Footer Content -->
    <div class="footer-main">
        <div class="container">
            <div class="row">
                <!-- Company Info Section -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-brand">
                        <div class="footer-logo-container">
                            @if(has_logo())
                                <img src="{{ site_logo() }}" alt="{{ site_name() }}" class="footer-logo" 
                                     onerror="this.style.display='none'; this.parentElement.style.display='none';">
                            @endif
                        </div>
                        <h4 class="footer-title">{{ site_name() }}</h4>
                        @if(site_description())
                            <p class="footer-description">{{ site_description() }}</p>
                        @endif
                        
                        <!-- Contact Info -->
                        @php $contactInfo = contact_info(); @endphp
                        <div class="contact-info">
                            @if($contactInfo['address'])
                                <div class="contact-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $contactInfo['address'] }}</span>
                                </div>
                            @endif
                            
                            @if($contactInfo['phone'])
                                <div class="contact-item">
                                    <i class="fas fa-phone"></i>
                                    <a href="tel:{{ $contactInfo['phone'] }}">{{ $contactInfo['phone'] }}</a>
                                </div>
                            @endif
                            
                            @if($contactInfo['email'])
                                <div class="contact-item">
                                    <i class="fas fa-envelope"></i>
                                    <a href="mailto:{{ $contactInfo['email'] }}">{{ $contactInfo['email'] }}</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Links Section -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-section">
                        <h5 class="footer-heading">
                            <i class="fas fa-link me-2"></i>{{ __('app.quick_links') }}
                        </h5>
                        <ul class="footer-links">
                            <li><a href="{{ route('home') }}"><i class="fas fa-home me-1"></i>{{ __('app.home') }}</a></li>
                            <li><a href="{{ route('products.index') }}"><i class="fas fa-box me-1"></i>{{ __('app.products') }}</a></li>
                            <li><a href="{{ route('categories.index') }}"><i class="fas fa-th-large me-1"></i>{{ __('app.categories') }}</a></li>
                            <li><a href="{{ route('products.index') }}"><i class="fas fa-tags me-1"></i>{{ __('app.brands') }}</a></li>
                            <li><a href="{{ route('about') }}"><i class="fas fa-info-circle me-1"></i>{{ __('app.about_us') }}</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Customer Service Section -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-section">
                        <h5 class="footer-heading">
                            <i class="fas fa-headset me-2"></i>{{ __('app.customer_service') }}
                        </h5>
                        <ul class="footer-links">
                            <li><a href="{{ route('faq') }}"><i class="fas fa-question-circle me-1"></i>{{ __('app.faq') }}</a></li>
                            <li><a href="{{ route('contact') }}"><i class="fas fa-envelope me-1"></i>{{ __('app.contact_us') }}</a></li>
                            <li><a href="{{ route('terms') }}"><i class="fas fa-file-contract me-1"></i>{{ __('app.terms_conditions') }}</a></li>
                            <li><a href="{{ route('privacy') }}"><i class="fas fa-shield-alt me-1"></i>{{ __('app.privacy_policy') }}</a></li>
                            <li><a href="#" onclick="openSupportChat()"><i class="fas fa-comments me-1"></i>{{ __('app.live_support') }}</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Popular Brands Section -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-section">
                        <h5 class="footer-heading">
                            <i class="fas fa-car me-2"></i>{{ __('app.popular_brands') }}
                        </h5>
                        <ul class="footer-links">
                            @forelse($popularBrands ?? collect() as $brand)
                                <li><a href="{{ route('products.brand', $brand->slug) }}">{{ $brand->name }}</a></li>
                            @empty
                                <li><a href="#">Toyota</a></li>
                                <li><a href="#">Ford</a></li>
                                <li><a href="#">Honda</a></li>
                                <li><a href="#">Nissan</a></li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <!-- Social Media & Newsletter Section -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-section">
                        <h5 class="footer-heading">
                            <i class="fas fa-share-alt me-2"></i>{{ __('app.follow_us') }}
                        </h5>
                        
                        <!-- Social Media Links -->
                        @if(has_social_links())
                            <div class="social-links mb-3">
                                @php $socialLinks = social_links(); @endphp
                                
                                @if($socialLinks['facebook'])
                                    <a href="{{ $socialLinks['facebook'] }}" class="social-link facebook" target="_blank" data-bs-toggle="tooltip" title="Facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                @endif
                                
                                @if($socialLinks['twitter'])
                                    <a href="{{ $socialLinks['twitter'] }}" class="social-link twitter" target="_blank" data-bs-toggle="tooltip" title="Twitter">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                @endif
                                
                                @if($socialLinks['instagram'])
                                    <a href="{{ $socialLinks['instagram'] }}" class="social-link instagram" target="_blank" data-bs-toggle="tooltip" title="Instagram">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                @endif
                                
                                @if($socialLinks['youtube'])
                                    <a href="{{ $socialLinks['youtube'] }}" class="social-link youtube" target="_blank" data-bs-toggle="tooltip" title="YouTube">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                @endif
                            </div>
                        @endif

                        <!-- Newsletter Subscription - Compact Design -->
                        <div class="newsletter-section">
                            <h6 class="newsletter-title mb-2">{{ __('app.newsletter_subscription') }}</h6>
                            <form class="newsletter-form" id="newsletterForm">
                                @csrf
                                <div class="input-group input-group-sm">
                                    <input type="email" class="form-control form-control-sm" placeholder="{{ __('app.email_placeholder') }}" required>
                                    <button class="btn btn-primary btn-sm" type="submit" title="{{ __('app.newsletter_subscription') }}">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </div>
                                <small class="newsletter-note d-block mt-1">{{ __('app.newsletter_note') }}</small>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="copyright">
                        <p class="mb-0">
                            &copy; {{ date('Y') }} {{ site_name() }}. {{ __('app.all_rights_reserved') }}
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="footer-bottom-links">
                        <div class="language-selector">
                            <span class="me-2">{{ __('app.language_label') }}</span>
                            <div class="btn-group" role="group">
                                <a href="{{ route('locale.switch', 'ar') }}" class="btn btn-sm {{ app()->getLocale() == 'ar' ? 'btn-primary' : 'btn-outline-primary' }}">
                                    العربية
                                </a>
                                <a href="{{ route('locale.switch', 'en') }}" class="btn btn-sm {{ app()->getLocale() == 'en' ? 'btn-primary' : 'btn-outline-primary' }}">
                                    English
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop" title="{{ __('app.back_to_top') }}">
        <i class="fas fa-chevron-up"></i>
    </button>
</footer>

<!-- Modern Footer CSS -->
<link rel="stylesheet" href="{{ asset('css/modern-footer.css') }}">

<!-- Modern Footer JavaScript -->
<script src="{{ asset('js/modern-footer.js') }}"></script>