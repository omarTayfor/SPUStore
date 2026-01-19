@extends('layouts.app')

@section('title', 'الأسئلة الشائعة')

@section('meta_description', 'اعثر على إجابات للأسئلة الشائعة حول قطع غيار السيارات المستعملة، الشحن، الدفع، والمزيد')

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto text-center">
            <h1 class="display-5 fw-bold text-primary mb-3">الأسئلة الشائعة</h1>
            <p class="lead text-muted">
                نجيب على أكثر الأسئلة شيوعاً حول خدماتنا ومنتجاتنا
            </p>
        </div>
    </div>

    <!-- Search Box -->
    <div class="row mb-5">
        <div class="col-lg-6 mx-auto">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-lg" 
                               id="faq-search" placeholder="ابحث في الأسئلة الشائعة...">
                        <button class="btn btn-primary" type="button" id="search-btn">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <small class="text-muted mt-2 d-block">
                        <i class="fas fa-lightbulb"></i>
                        جرب البحث عن: "الشحن"، "الدفع"، "الضمان"، "الإرجاع"
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Results (Hidden by default) -->
    <div class="row mb-4" id="search-results" style="display: none;">
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-search"></i>
                نتائج البحث: <span id="search-count">0</span> نتيجة
                <button type="button" class="btn btn-sm btn-outline-primary float-end" id="clear-search">
                    <i class="fas fa-times"></i> مسح البحث
                </button>
            </div>
        </div>
    </div>

    <!-- FAQ Categories (Optional grouping) -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                <button class="btn btn-outline-primary btn-sm category-filter active" data-category="all">
                    <i class="fas fa-list"></i> جميع الأسئلة
                </button>
                <button class="btn btn-outline-primary btn-sm category-filter" data-category="shipping">
                    <i class="fas fa-shipping-fast"></i> الشحن والتوصيل
                </button>
                <button class="btn btn-outline-primary btn-sm category-filter" data-category="payment">
                    <i class="fas fa-credit-card"></i> الدفع
                </button>
                <button class="btn btn-outline-primary btn-sm category-filter" data-category="warranty">
                    <i class="fas fa-shield-alt"></i> الضمان
                </button>
                <button class="btn btn-outline-primary btn-sm category-filter" data-category="returns">
                    <i class="fas fa-undo"></i> الإرجاع والاستبدال
                </button>
            </div>
        </div>
    </div>

    <!-- FAQ Accordion -->
    <div class="row">
        <div class="col-lg-10 mx-auto">
            @if($faqs->count() > 0)
                <div class="accordion" id="faqAccordion">
                    @foreach($faqs as $index => $faq)
                        <div class="accordion-item faq-item" 
                             data-category="{{ $this->getFAQCategory($faq->question) }}"
                             data-question="{{ strtolower($faq->question) }}"
                             data-answer="{{ strtolower(strip_tags($faq->answer)) }}">
                            <h2 class="accordion-header" id="heading{{ $faq->id }}">
                                <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" 
                                        type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#collapse{{ $faq->id }}" 
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" 
                                        aria-controls="collapse{{ $faq->id }}">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="me-3">
                                            <span class="badge bg-primary rounded-pill">{{ $faq->sort_order }}</span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <strong>{{ $faq->question }}</strong>
                                        </div>
                                        <div class="ms-2">
                                            <i class="fas fa-chevron-down accordion-icon"></i>
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse{{ $faq->id }}" 
                                 class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
                                 aria-labelledby="heading{{ $faq->id }}" 
                                 data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <div class="faq-answer">
                                        {!! nl2br(e($faq->answer)) !!}
                                    </div>
                                    <div class="mt-3 pt-3 border-top">
                                        <small class="text-muted">
                                            <i class="fas fa-question-circle"></i>
                                            هل كانت هذه الإجابة مفيدة؟
                                        </small>
                                        <div class="d-inline-block ms-2">
                                            <button class="btn btn-sm btn-outline-success me-1 helpful-btn" 
                                                    data-faq-id="{{ $faq->id }}" data-helpful="yes">
                                                <i class="fas fa-thumbs-up"></i> نعم
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger helpful-btn" 
                                                    data-faq-id="{{ $faq->id }}" data-helpful="no">
                                                <i class="fas fa-thumbs-down"></i> لا
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-question-circle fa-4x text-muted mb-4"></i>
                    <h3 class="text-muted">لا توجد أسئلة شائعة متاحة حالياً</h3>
                    <p class="text-muted">نعمل على إضافة المزيد من الأسئلة والأجوبة قريباً</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Contact Section -->
    <div class="row mt-5">
        <div class="col-lg-8 mx-auto">
            <div class="card bg-light">
                <div class="card-body text-center py-4">
                    <h4 class="card-title">لم تجد إجابة لسؤالك؟</h4>
                    <p class="card-text text-muted">
                        لا تتردد في التواصل معنا، فريق خدمة العملاء جاهز لمساعدتك
                    </p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('contact') }}" class="btn btn-primary">
                            <i class="fas fa-envelope"></i> اتصل بنا
                        </a>
                        <a href="tel:+966123456789" class="btn btn-outline-primary">
                            <i class="fas fa-phone"></i> 966123456789+
                        </a>
                        <a href="https://wa.me/966123456789" class="btn btn-success" target="_blank">
                            <i class="fab fa-whatsapp"></i> واتساب
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Spinner -->
<div class="d-none" id="loading-spinner">
    <div class="text-center py-3">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">جاري التحميل...</span>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.accordion-button {
    font-size: 1.1rem;
    padding: 1.25rem;
    border: none;
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.accordion-button:not(.collapsed) {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    box-shadow: 0 4px 8px rgba(0, 123, 255, 0.2);
}

.accordion-button:focus {
    box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
}

.accordion-item {
    border: 1px solid #dee2e6;
    border-radius: 0.5rem !important;
    margin-bottom: 1rem;
    overflow: hidden;
    transition: all 0.3s ease;
}

.accordion-item:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.accordion-body {
    padding: 1.5rem;
    background: white;
}

.faq-answer {
    line-height: 1.8;
    color: #495057;
    font-size: 1rem;
}

.accordion-icon {
    transition: transform 0.3s ease;
}

.accordion-button:not(.collapsed) .accordion-icon {
    transform: rotate(180deg);
}

.category-filter {
    transition: all 0.3s ease;
}

.category-filter.active {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}

.helpful-btn {
    transition: all 0.3s ease;
}

.helpful-btn:hover {
    transform: scale(1.05);
}

.faq-item.highlight {
    animation: highlight 2s ease-in-out;
}

@keyframes highlight {
    0% { background-color: #fff3cd; }
    100% { background-color: transparent; }
}

.search-highlight {
    background-color: #ffeb3b;
    padding: 2px 4px;
    border-radius: 3px;
    font-weight: bold;
}

@media (max-width: 768px) {
    .accordion-button {
        font-size: 1rem;
        padding: 1rem;
    }
    
    .display-5 {
        font-size: 2rem;
    }
    
    .category-filter {
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('faq-search');
    const searchBtn = document.getElementById('search-btn');
    const searchResults = document.getElementById('search-results');
    const searchCount = document.getElementById('search-count');
    const clearSearchBtn = document.getElementById('clear-search');
    const categoryFilters = document.querySelectorAll('.category-filter');
    const faqItems = document.querySelectorAll('.faq-item');
    const accordion = document.getElementById('faqAccordion');
    
    let searchTimeout;
    let currentCategory = 'all';

    // Search functionality
    function performSearch(query) {
        if (!query.trim()) {
            showAllFAQs();
            return;
        }

        const lowerQuery = query.toLowerCase();
        let visibleCount = 0;

        faqItems.forEach(item => {
            const question = item.dataset.question;
            const answer = item.dataset.answer;
            const category = item.dataset.category;
            
            const matchesSearch = question.includes(lowerQuery) || answer.includes(lowerQuery);
            const matchesCategory = currentCategory === 'all' || category === currentCategory;
            
            if (matchesSearch && matchesCategory) {
                item.style.display = 'block';
                highlightSearchTerms(item, query);
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        // Show search results info
        searchResults.style.display = 'block';
        searchCount.textContent = visibleCount;
        
        // Open first result if any
        if (visibleCount > 0) {
            const firstVisible = document.querySelector('.faq-item[style="display: block;"]');
            if (firstVisible) {
                const collapseElement = firstVisible.querySelector('.accordion-collapse');
                if (collapseElement && !collapseElement.classList.contains('show')) {
                    const button = firstVisible.querySelector('.accordion-button');
                    button.click();
                }
            }
        }
    }

    function highlightSearchTerms(item, query) {
        const questionElement = item.querySelector('.accordion-button strong');
        const answerElement = item.querySelector('.faq-answer');
        
        if (questionElement && answerElement) {
            const originalQuestion = questionElement.textContent;
            const originalAnswer = answerElement.innerHTML;
            
            // Remove previous highlights
            questionElement.innerHTML = originalQuestion;
            answerElement.innerHTML = originalAnswer.replace(/<mark class="search-highlight">(.*?)<\/mark>/gi, '$1');
            
            // Add new highlights
            const regex = new RegExp(`(${query})`, 'gi');
            questionElement.innerHTML = originalQuestion.replace(regex, '<mark class="search-highlight">$1</mark>');
            answerElement.innerHTML = answerElement.innerHTML.replace(regex, '<mark class="search-highlight">$1</mark>');
        }
    }

    function showAllFAQs() {
        faqItems.forEach(item => {
            const category = item.dataset.category;
            const matchesCategory = currentCategory === 'all' || category === currentCategory;
            
            item.style.display = matchesCategory ? 'block' : 'none';
            
            // Remove highlights
            const questionElement = item.querySelector('.accordion-button strong');
            const answerElement = item.querySelector('.faq-answer');
            
            if (questionElement) {
                questionElement.innerHTML = questionElement.textContent;
            }
            if (answerElement) {
                answerElement.innerHTML = answerElement.innerHTML.replace(/<mark class="search-highlight">(.*?)<\/mark>/gi, '$1');
            }
        });
        
        searchResults.style.display = 'none';
    }

    // Search event listeners
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            performSearch(this.value);
        }, 300);
    });

    searchBtn.addEventListener('click', function() {
        performSearch(searchInput.value);
    });

    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            performSearch(this.value);
        }
    });

    clearSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        showAllFAQs();
    });

    // Category filter functionality
    categoryFilters.forEach(filter => {
        filter.addEventListener('click', function() {
            // Update active state
            categoryFilters.forEach(f => f.classList.remove('active'));
            this.classList.add('active');
            
            currentCategory = this.dataset.category;
            
            // Apply filter
            if (searchInput.value.trim()) {
                performSearch(searchInput.value);
            } else {
                showAllFAQs();
            }
        });
    });

    // Helpful buttons functionality
    document.querySelectorAll('.helpful-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const faqId = this.dataset.faqId;
            const helpful = this.dataset.helpful;
            
            // Disable buttons to prevent multiple clicks
            const allBtns = document.querySelectorAll(`[data-faq-id="${faqId}"]`);
            allBtns.forEach(b => b.disabled = true);
            
            // Visual feedback
            if (helpful === 'yes') {
                this.classList.remove('btn-outline-success');
                this.classList.add('btn-success');
                this.innerHTML = '<i class="fas fa-thumbs-up"></i> شكراً لك!';
            } else {
                this.classList.remove('btn-outline-danger');
                this.classList.add('btn-danger');
                this.innerHTML = '<i class="fas fa-thumbs-down"></i> شكراً للملاحظة';
            }
            
            // Here you could send an AJAX request to track feedback
            // trackFAQFeedback(faqId, helpful);
            
            setTimeout(() => {
                allBtns.forEach(b => b.disabled = false);
                if (helpful === 'yes') {
                    this.classList.remove('btn-success');
                    this.classList.add('btn-outline-success');
                    this.innerHTML = '<i class="fas fa-thumbs-up"></i> نعم';
                } else {
                    this.classList.remove('btn-danger');
                    this.classList.add('btn-outline-danger');
                    this.innerHTML = '<i class="fas fa-thumbs-down"></i> لا';
                }
            }, 2000);
        });
    });

    // Smooth scrolling for accordion
    accordion.addEventListener('shown.bs.collapse', function(e) {
        const target = e.target;
        const offset = 100;
        const elementPosition = target.offsetTop;
        const offsetPosition = elementPosition - offset;

        window.scrollTo({
            top: offsetPosition,
            behavior: 'smooth'
        });
    });
});

// Helper function to categorize FAQs (can be moved to PHP helper)
function getFAQCategory(question) {
    const lowerQuestion = question.toLowerCase();
    
    if (lowerQuestion.includes('شحن') || lowerQuestion.includes('توصيل') || lowerQuestion.includes('تسليم')) {
        return 'shipping';
    } else if (lowerQuestion.includes('دفع') || lowerQuestion.includes('سداد') || lowerQuestion.includes('فيزا') || lowerQuestion.includes('ماستر')) {
        return 'payment';
    } else if (lowerQuestion.includes('ضمان') || lowerQuestion.includes('كفالة')) {
        return 'warranty';
    } else if (lowerQuestion.includes('إرجاع') || lowerQuestion.includes('استبدال') || lowerQuestion.includes('رد')) {
        return 'returns';
    }
    
    return 'general';
}
</script>
@endpush

@php
// Helper function to categorize FAQs
function getFAQCategory($question) {
    $lowerQuestion = strtolower($question);
    
    if (strpos($lowerQuestion, 'شحن') !== false || 
        strpos($lowerQuestion, 'توصيل') !== false || 
        strpos($lowerQuestion, 'تسليم') !== false) {
        return 'shipping';
    } elseif (strpos($lowerQuestion, 'دفع') !== false || 
              strpos($lowerQuestion, 'سداد') !== false || 
              strpos($lowerQuestion, 'فيزا') !== false || 
              strpos($lowerQuestion, 'ماستر') !== false) {
        return 'payment';
    } elseif (strpos($lowerQuestion, 'ضمان') !== false || 
              strpos($lowerQuestion, 'كفالة') !== false) {
        return 'warranty';
    } elseif (strpos($lowerQuestion, 'إرجاع') !== false || 
              strpos($lowerQuestion, 'استبدال') !== false || 
              strpos($lowerQuestion, 'رد') !== false) {
        return 'returns';
    }
    
    return 'general';
}
@endphp