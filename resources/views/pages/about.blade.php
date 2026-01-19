@extends('layouts.app')

@section('title', __('app.about_us'))

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center">
                <h1 class="display-4 mb-3">{{ __('app.about_us') }}</h1>
                <p class="lead text-muted">{{ __('app.about_subtitle') }}</p>
            </div>
        </div>
    </div>

    <!-- Company Story -->
    <div class="row mb-5">
        <div class="col-lg-6 mb-4">
            <h2 class="h3 mb-4">{{ __('app.our_story') }}</h2>
            <p class="mb-3">
                {{ __('app.about_story_p1') }}
            </p>
            <p class="mb-3">
                {{ __('app.about_story_p2') }}
            </p>
            <p>
                {{ __('app.about_story_p3') }}
            </p>
        </div>
        <div class="col-lg-6">
            <img src="{{ asset('images/about-us.jpg') }}" alt="{{ __('app.about_us') }}" 
                 class="img-fluid rounded shadow" 
                 onerror="this.src='{{ asset('images/placeholder-about.jpg') }}'">
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="row mb-5">
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-bullseye fa-3x text-primary"></i>
                    </div>
                    <h3 class="h4 mb-3">{{ __('app.our_mission') }}</h3>
                    <p class="text-muted">
                        {{ __('app.mission_text') }}
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-eye fa-3x text-primary"></i>
                    </div>
                    <h3 class="h4 mb-3">{{ __('app.our_vision') }}</h3>
                    <p class="text-muted">
                        {{ __('app.vision_text') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Why Choose Us -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="h3 text-center mb-5">{{ __('app.why_choose_us') }}</h2>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="text-center">
                <div class="mb-3">
                    <i class="fas fa-shield-alt fa-2x text-primary"></i>
                </div>
                <h4 class="h5 mb-3">{{ __('app.quality_guarantee') }}</h4>
                <p class="text-muted small">{{ __('app.quality_guarantee_text') }}</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="text-center">
                <div class="mb-3">
                    <i class="fas fa-shipping-fast fa-2x text-primary"></i>
                </div>
                <h4 class="h5 mb-3">{{ __('app.fast_delivery') }}</h4>
                <p class="text-muted small">{{ __('app.fast_delivery_text') }}</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="text-center">
                <div class="mb-3">
                    <i class="fas fa-dollar-sign fa-2x text-primary"></i>
                </div>
                <h4 class="h5 mb-3">{{ __('app.competitive_prices') }}</h4>
                <p class="text-muted small">{{ __('app.competitive_prices_text') }}</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="text-center">
                <div class="mb-3">
                    <i class="fas fa-headset fa-2x text-primary"></i>
                </div>
                <h4 class="h5 mb-3">{{ __('app.customer_support') }}</h4>
                <p class="text-muted small">{{ __('app.customer_support_text') }}</p>
            </div>
        </div>
    </div>

    <!-- Contact CTA -->
    <div class="row">
        <div class="col-12">
            <div class="bg-primary text-white rounded p-5 text-center">
                <h3 class="mb-3">{{ __('app.ready_to_start') }}</h3>
                <p class="mb-4">{{ __('app.contact_us_today') }}</p>
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg">
                    {{ __('app.contact_us') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection