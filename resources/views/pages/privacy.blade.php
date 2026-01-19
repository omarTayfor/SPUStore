@extends('layouts.app')

@section('title', __('app.privacy_policy'))

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center">
                <h1 class="display-4 mb-3">{{ __('app.privacy_policy') }}</h1>
                <p class="lead text-muted">{{ __('app.privacy_subtitle') }}</p>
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
                        <h2 class="h4 mb-3">{{ __('app.privacy_introduction') }}</h2>
                        <p>{{ __('app.privacy_intro_text') }}</p>
                    </section>

                    <!-- Information We Collect -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.info_we_collect') }}</h2>
                        <p>{{ __('app.info_collect_text') }}</p>
                        
                        <h5 class="h6 mb-3">{{ __('app.personal_info') }}</h5>
                        <ul class="list-unstyled ps-3">
                            <li class="mb-2"><i class="fas fa-circle text-primary me-2" style="font-size: 0.5rem;"></i>{{ __('app.personal_info_1') }}</li>
                            <li class="mb-2"><i class="fas fa-circle text-primary me-2" style="font-size: 0.5rem;"></i>{{ __('app.personal_info_2') }}</li>
                            <li class="mb-2"><i class="fas fa-circle text-primary me-2" style="font-size: 0.5rem;"></i>{{ __('app.personal_info_3') }}</li>
                            <li class="mb-2"><i class="fas fa-circle text-primary me-2" style="font-size: 0.5rem;"></i>{{ __('app.personal_info_4') }}</li>
                        </ul>

                        <h5 class="h6 mb-3">{{ __('app.usage_info') }}</h5>
                        <ul class="list-unstyled ps-3">
                            <li class="mb-2"><i class="fas fa-circle text-primary me-2" style="font-size: 0.5rem;"></i>{{ __('app.usage_info_1') }}</li>
                            <li class="mb-2"><i class="fas fa-circle text-primary me-2" style="font-size: 0.5rem;"></i>{{ __('app.usage_info_2') }}</li>
                            <li class="mb-2"><i class="fas fa-circle text-primary me-2" style="font-size: 0.5rem;"></i>{{ __('app.usage_info_3') }}</li>
                        </ul>
                    </section>

                    <!-- How We Use Information -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.how_we_use_info') }}</h2>
                        <p>{{ __('app.use_info_text') }}</p>
                        <ul class="list-unstyled ps-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>{{ __('app.use_info_1') }}</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>{{ __('app.use_info_2') }}</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>{{ __('app.use_info_3') }}</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>{{ __('app.use_info_4') }}</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>{{ __('app.use_info_5') }}</li>
                        </ul>
                    </section>

                    <!-- Information Sharing -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.info_sharing') }}</h2>
                        <p>{{ __('app.info_sharing_text') }}</p>
                    </section>

                    <!-- Data Security -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.data_security') }}</h2>
                        <p>{{ __('app.data_security_text') }}</p>
                    </section>

                    <!-- Cookies -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.cookies') }}</h2>
                        <p>{{ __('app.cookies_text') }}</p>
                    </section>

                    <!-- Your Rights -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.your_rights') }}</h2>
                        <p>{{ __('app.your_rights_text') }}</p>
                        <ul class="list-unstyled ps-3">
                            <li class="mb-2"><i class="fas fa-user-shield text-primary me-2"></i>{{ __('app.right_1') }}</li>
                            <li class="mb-2"><i class="fas fa-edit text-primary me-2"></i>{{ __('app.right_2') }}</li>
                            <li class="mb-2"><i class="fas fa-trash text-primary me-2"></i>{{ __('app.right_3') }}</li>
                            <li class="mb-2"><i class="fas fa-download text-primary me-2"></i>{{ __('app.right_4') }}</li>
                        </ul>
                    </section>

                    <!-- Third-Party Links -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.third_party_links') }}</h2>
                        <p>{{ __('app.third_party_text') }}</p>
                    </section>

                    <!-- Children's Privacy -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.children_privacy') }}</h2>
                        <p>{{ __('app.children_privacy_text') }}</p>
                    </section>

                    <!-- Changes to Privacy Policy -->
                    <section class="mb-5">
                        <h2 class="h4 mb-3">{{ __('app.changes_to_privacy') }}</h2>
                        <p>{{ __('app.changes_privacy_text') }}</p>
                    </section>

                    <!-- Contact Information -->
                    <section class="mb-0">
                        <h2 class="h4 mb-3">{{ __('app.contact_info') }}</h2>
                        <p>{{ __('app.privacy_contact_text') }} 
                           <a href="{{ route('contact') }}" class="text-decoration-none">{{ __('app.contact_us') }}</a>.
                        </p>
                    </section>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection