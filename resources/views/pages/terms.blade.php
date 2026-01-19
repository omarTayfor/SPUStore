@extends('layouts.app')

@section('title', __('app.terms_conditions'))

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center">
                <h1 class="display-4 mb-3">{{ __('app.terms_conditions') }}</h1>
                <p class="lead text-muted">{{ __('app.terms_subtitle') }}</p>
                <p class="text-muted">{{ __('app.last_updated') }}: {{ date('F d, Y') }}</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    
                    <!-- Introduction -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.terms_introduction') }}</h2>
                        <p>{{ __('app.terms_intro_text') }}</p>
                    </section>

                    <!-- Acceptance of Terms -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.acceptance_of_terms') }}</h2>
                        <p>{{ __('app.acceptance_text') }}</p>
                    </section>

                    <!-- Use of Website -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.use_of_website') }}</h2>
                        <p>{{ __('app.use_website_text') }}</p>
                        <ul class="list-unstyled ps-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>{{ __('app.use_rule_1') }}</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>{{ __('app.use_rule_2') }}</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>{{ __('app.use_rule_3') }}</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>{{ __('app.use_rule_4') }}</li>
                        </ul>
                    </section>

                    <!-- Products and Services -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.products_services') }}</h2>
                        <p>{{ __('app.products_services_text') }}</p>
                    </section>

                    <!-- Pricing and Payment -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.pricing_payment') }}</h2>
                        <p>{{ __('app.pricing_payment_text') }}</p>
                    </section>

                    <!-- Shipping and Returns -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.shipping_returns') }}</h2>
                        <p>{{ __('app.shipping_returns_text') }}</p>
                    </section>

                    <!-- Warranty -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.warranty') }}</h2>
                        <p>{{ __('app.warranty_text') }}</p>
                    </section>

                    <!-- Limitation of Liability -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.limitation_liability') }}</h2>
                        <p>{{ __('app.limitation_liability_text') }}</p>
                    </section>

                    <!-- Privacy -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.privacy') }}</h2>
                        <p>{{ __('app.privacy_terms_text') }} 
                           <a href="{{ route('privacy') }}" class="text-decoration-none">{{ __('app.privacy_policy') }}</a>.
                        </p>
                    </section>

                    <!-- Changes to Terms -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.changes_to_terms') }}</h2>
                        <p>{{ __('app.changes_terms_text') }}</p>
                    </section>

                    <!-- Contact Information -->
                    <section class="mb-0">
                        <h2 class="h4 mb-3">{{ __('app.contact_info') }}</h2>
                        <p>{{ __('app.terms_contact_text') }} 
                           <a href="{{ route('contact') }}" class="text-decoration-none">{{ __('app.contact_us') }}</a>.
                        </p>
                    </section>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection