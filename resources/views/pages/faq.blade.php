@extends('layouts.app')

@section('title', __('app.faq'))

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center">
                <h1 class="display-4 mb-3">{{ __('app.faq') }}</h1>
                <p class="lead text-muted">{{ __('app.faq_subtitle') }}</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            
            <!-- Search FAQ -->
            <div class="card border-0 shadow-sm mb-5">
                <div class="card-body p-4">
                    <div class="input-group">
                        <input type="text" class="form-control" id="faq-search" 
                               placeholder="{{ __('app.search_faq') }}">
                        <button class="btn btn-outline-primary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- FAQ Accordion -->
            <div class="accordion" id="faqAccordion">
                @foreach($faqs as $index => $faq)
                <div class="accordion-item mb-3 border-0 shadow-sm faq-item">
                    <h2 class="accordion-header" id="heading{{ $index }}">
                        <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }}" 
                                type="button" 
                                data-bs-toggle="collapse" 
                                data-bs-target="#collapse{{ $index }}" 
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" 
                                aria-controls="collapse{{ $index }}">
                            <i class="fas fa-question-circle text-primary me-3"></i>
                            <span class="faq-question">{{ $faq['question'] }}</span>
                        </button>
                    </h2>
                    <div id="collapse{{ $index }}" 
                         class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
                         aria-labelledby="heading{{ $index }}" 
                         data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <div class="faq-answer">{{ $faq['answer'] }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Contact CTA -->
            <div class="card border-0 shadow-sm mt-5">
                <div class="card-body p-4 text-center">
                    <h3 class="h5 mb-3">{{ __('app.still_have_questions') }}</h3>
                    <p class="text-muted mb-4">{{ __('app.contact_support_text') }}</p>
                    <a href="{{ route('contact') }}" class="btn btn-primary">
                        <i class="fas fa-envelope me-2"></i>
                        {{ __('app.contact_us') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('faq-search');
    const faqItems = document.querySelectorAll('.faq-item');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        faqItems.forEach(function(item) {
            const question = item.querySelector('.faq-question').textContent.toLowerCase();
            const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
            
            if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
        
        // If search is empty, show all items
        if (searchTerm === '') {
            faqItems.forEach(function(item) {
                item.style.display = 'block';
            });
        }
    });
});
</script>
@endpush
@endsection