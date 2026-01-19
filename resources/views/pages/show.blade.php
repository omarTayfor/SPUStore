@extends('layouts.app')

@section('title', $page->title)

@if($page->meta_description)
@section('meta_description', $page->meta_description)
@endif

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}" class="text-decoration-none">
                            <i class="fas fa-home"></i> الرئيسية
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
                </ol>
            </nav>

            <!-- Page Content -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <!-- Page Header -->
                    <div class="page-header mb-4">
                        <h1 class="page-title mb-3">{{ $page->title }}</h1>
                        
                        @if($page->meta_description)
                        <p class="page-description text-muted lead">{{ $page->meta_description }}</p>
                        @endif
                        
                        <hr class="my-4">
                    </div>

                    <!-- Page Content -->
                    <div class="page-content">
                        {!! $page->content !!}
                    </div>

                    <!-- Page Footer -->
                    <div class="page-footer mt-5 pt-4 border-top">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    <i class="fas fa-calendar-alt"></i>
                                    آخر تحديث: {{ $page->updated_at->format('Y-m-d') }}
                                </small>
                            </div>
                            <div class="col-md-6 text-end">
                                <div class="page-actions">
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.print()">
                                        <i class="fas fa-print"></i> طباعة
                                    </button>
                                    <button type="button" class="btn btn-outline-info btn-sm" onclick="sharePage()">
                                        <i class="fas fa-share-alt"></i> مشاركة
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Pages or Back to Home -->
            <div class="mt-4 text-center">
                <a href="{{ route('home') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-right"></i> العودة للرئيسية
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Page Styles */
.page-title {
    color: #2c3e50;
    font-weight: 700;
    line-height: 1.2;
}

.page-description {
    font-size: 1.1rem;
    line-height: 1.6;
}

.page-content {
    line-height: 1.8;
    font-size: 1rem;
    color: #333;
}

.page-content h1, .page-content h2, .page-content h3, 
.page-content h4, .page-content h5, .page-content h6 {
    color: #2c3e50;
    margin-top: 2rem;
    margin-bottom: 1rem;
    font-weight: 600;
}

.page-content h1 {
    font-size: 2rem;
    border-bottom: 2px solid #3498db;
    padding-bottom: 0.5rem;
}

.page-content h2 {
    font-size: 1.75rem;
    color: #34495e;
}

.page-content h3 {
    font-size: 1.5rem;
    color: #34495e;
}

.page-content p {
    margin-bottom: 1.5rem;
    text-align: justify;
}

.page-content ul, .page-content ol {
    margin-bottom: 1.5rem;
    padding-right: 2rem;
}

.page-content li {
    margin-bottom: 0.5rem;
}

.page-content blockquote {
    background-color: #f8f9fa;
    border-right: 4px solid #3498db;
    padding: 1rem 1.5rem;
    margin: 1.5rem 0;
    font-style: italic;
}

.page-content img {
    max-width: 100%;
    height: auto;
    border-radius: 0.5rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin: 1rem 0;
}

.page-content table {
    width: 100%;
    margin: 1.5rem 0;
    border-collapse: collapse;
}

.page-content table th,
.page-content table td {
    padding: 0.75rem;
    border: 1px solid #dee2e6;
    text-align: right;
}

.page-content table th {
    background-color: #f8f9fa;
    font-weight: 600;
}

.page-content a {
    color: #3498db;
    text-decoration: none;
}

.page-content a:hover {
    color: #2980b9;
    text-decoration: underline;
}

.page-footer {
    background-color: #f8f9fa;
    border-radius: 0.5rem;
    padding: 1rem;
}

.breadcrumb {
    background-color: #f8f9fa;
    border-radius: 0.5rem;
    padding: 0.75rem 1rem;
}

.breadcrumb-item a {
    color: #6c757d;
}

.breadcrumb-item.active {
    color: #495057;
}

.card {
    border: none;
    border-radius: 0.75rem;
}

.card-body {
    padding: 2rem;
}

/* Print Styles */
@media print {
    .breadcrumb,
    .page-footer,
    .btn {
        display: none !important;
    }
    
    .page-content {
        font-size: 12pt;
        line-height: 1.6;
    }
    
    .page-title {
        font-size: 18pt;
        margin-bottom: 1rem;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .card-body {
        padding: 1rem;
    }
    
    .page-title {
        font-size: 1.75rem;
    }
    
    .page-content {
        font-size: 0.95rem;
    }
    
    .page-content h1 {
        font-size: 1.5rem;
    }
    
    .page-content h2 {
        font-size: 1.35rem;
    }
    
    .page-content h3 {
        font-size: 1.2rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
function sharePage() {
    if (navigator.share) {
        navigator.share({
            title: '{{ $page->title }}',
            text: '{{ $page->meta_description ?? $page->title }}',
            url: window.location.href
        }).catch(console.error);
    } else {
        // Fallback for browsers that don't support Web Share API
        const url = window.location.href;
        const title = '{{ $page->title }}';
        
        // Copy to clipboard
        if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(() => {
                alert('تم نسخ رابط الصفحة إلى الحافظة');
            });
        } else {
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = url;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            alert('تم نسخ رابط الصفحة إلى الحافظة');
        }
    }
}

// Smooth scrolling for anchor links
document.addEventListener('DOMContentLoaded', function() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>
@endpush