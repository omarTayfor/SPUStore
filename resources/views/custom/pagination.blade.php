@if ($paginator->hasPages())
    <div class="pagination-wrapper-modern">
        <!-- Pagination Info -->
        <div class="pagination-info text-center mb-4">
            <div class="pagination-stats">
                <span class="stats-text">
                    @if(app()->getLocale() == 'ar')
                        عرض <strong>{{ $paginator->firstItem() }}</strong> إلى <strong>{{ $paginator->lastItem() }}</strong> 
                        من أصل <strong>{{ $paginator->total() }}</strong> نتيجة
                    @else
                        Showing <strong>{{ $paginator->firstItem() }}</strong> to <strong>{{ $paginator->lastItem() }}</strong> 
                        of <strong>{{ $paginator->total() }}</strong> results
                    @endif
                </span>
            </div>
        </div>

        <!-- Pagination Links -->
        <nav aria-label="Pagination Navigation" class="pagination-nav">
            <div class="pagination-container">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <button class="pagination-btn pagination-btn-disabled" disabled>
                        <i class="fas fa-chevron-left"></i>
                        <span>@if(app()->getLocale() == 'ar') السابق @else Previous @endif</span>
                    </button>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="pagination-btn pagination-btn-prev" rel="prev">
                        <i class="fas fa-chevron-left"></i>
                        <span>@if(app()->getLocale() == 'ar') السابق @else Previous @endif</span>
                    </a>
                @endif

                {{-- Pagination Numbers --}}
                <div class="pagination-numbers">
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span class="pagination-dots">{{ $element }}</span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span class="pagination-number pagination-number-active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="pagination-number">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                </div>

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="pagination-btn pagination-btn-next" rel="next">
                        <span>@if(app()->getLocale() == 'ar') التالي @else Next @endif</span>
                        <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <button class="pagination-btn pagination-btn-disabled" disabled>
                        <span>@if(app()->getLocale() == 'ar') التالي @else Next @endif</span>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                @endif
            </div>
        </nav>

        <!-- Quick Jump -->
        @if ($paginator->lastPage() > 10)
            <div class="pagination-quick-jump text-center mt-4">
                <div class="quick-jump-container">
                    <span class="quick-jump-label">
                        @if(app()->getLocale() == 'ar') انتقل إلى صفحة: @else Go to page: @endif
                    </span>
                    <input type="number" 
                           class="quick-jump-input" 
                           min="1" 
                           max="{{ $paginator->lastPage() }}" 
                           value="{{ $paginator->currentPage() }}"
                           onchange="window.location.href = '{{ $paginator->url(1) }}'.replace('page=1', 'page=' + this.value)">
                    <span class="quick-jump-total">
                        @if(app()->getLocale() == 'ar') من @else of @endif {{ $paginator->lastPage() }}
                    </span>
                </div>
            </div>
        @endif
    </div>

    <style>
    /* Pagination Modern Styles */
    .pagination-wrapper-modern {
        margin: 2rem 0;
        padding: 1.5rem;
        background: var(--card-background);
        border-radius: 15px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .pagination-info {
        margin-bottom: 1.5rem;
    }

    .pagination-stats {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        background: var(--background-light);
        border-radius: 25px;
        border: 1px solid var(--border-color);
    }

    .stats-text {
        color: var(--text-color);
        font-size: 0.95rem;
        font-weight: 500;
    }

    .stats-text strong {
        color: var(--primary-color);
        font-weight: 700;
    }

    .pagination-nav {
        margin: 0;
    }

    .pagination-container {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .pagination-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        background: var(--card-background);
        color: var(--text-color);
        border: 2px solid var(--border-color);
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        cursor: pointer;
        min-width: 120px;
        justify-content: center;
    }

    .pagination-btn:hover {
        background: var(--primary-color);
        color: var(--text-white);
        border-color: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        text-decoration: none;
    }

    .pagination-btn-disabled {
        background: var(--background-light);
        color: var(--text-muted);
        border-color: var(--border-color);
        cursor: not-allowed;
        opacity: 0.6;
    }

    .pagination-btn-disabled:hover {
        background: var(--background-light);
        color: var(--text-muted);
        border-color: var(--border-color);
        transform: none;
        box-shadow: none;
    }

    .pagination-numbers {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        margin: 0 1rem;
    }

    .pagination-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        background: var(--card-background);
        color: var(--text-color);
        border: 2px solid var(--border-color);
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .pagination-number:hover {
        background: var(--accent-color);
        color: var(--text-white);
        border-color: var(--accent-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        text-decoration: none;
    }

    .pagination-number-active {
        background: var(--primary-color);
        color: var(--text-white);
        border-color: var(--primary-color);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .pagination-dots {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        color: var(--text-muted);
        font-weight: 600;
        font-size: 1rem;
    }

    .pagination-quick-jump {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border-color);
    }

    .quick-jump-container {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        background: var(--background-light);
        border-radius: 25px;
        border: 1px solid var(--border-color);
    }

    .quick-jump-label {
        color: var(--text-color);
        font-weight: 600;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    .quick-jump-input {
        width: 80px;
        padding: 0.5rem 0.75rem;
        background: var(--card-background);
        color: var(--text-color);
        border: 2px solid var(--border-color);
        border-radius: 8px;
        font-weight: 600;
        text-align: center;
        transition: all 0.3s ease;
    }

    .quick-jump-input:focus {
        outline: none;
        border-color: var(--accent-color);
        box-shadow: 0 0 0 3px rgba(0,0,0,0.1);
    }

    .quick-jump-total {
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .pagination-container {
            gap: 0.25rem;
        }

        .pagination-btn {
            min-width: 100px;
            padding: 0.6rem 1rem;
            font-size: 0.85rem;
        }

        .pagination-number {
            width: 40px;
            height: 40px;
            font-size: 0.85rem;
        }

        .pagination-numbers {
            margin: 0 0.5rem;
        }

        .quick-jump-container {
            flex-direction: column;
            gap: 0.5rem;
            padding: 1rem;
        }

        .quick-jump-input {
            width: 100px;
        }
    }

    @media (max-width: 576px) {
        .pagination-wrapper-modern {
            padding: 1rem;
        }

        .pagination-container {
            flex-direction: column;
            gap: 1rem;
        }

        .pagination-numbers {
            order: -1;
            margin: 0;
        }

        .pagination-btn {
            width: 100%;
            max-width: 200px;
        }
    }

    /* RTL Support */
    [dir="rtl"] .pagination-btn {
        flex-direction: row-reverse;
    }

    [dir="rtl"] .pagination-numbers {
        flex-direction: row-reverse;
    }

    [dir="rtl"] .quick-jump-container {
        flex-direction: row-reverse;
    }
    </style>
@endif