@if ($paginator->hasPages())
    <nav aria-label="Pagination Navigation" class="pagination-nav-simple">
        <div class="pagination-simple-container">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <button class="pagination-simple-btn pagination-simple-disabled" disabled>
                    <i class="fas fa-chevron-left"></i>
                    @if(app()->getLocale() == 'ar') السابق @else Previous @endif
                </button>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="pagination-simple-btn" rel="prev">
                    <i class="fas fa-chevron-left"></i>
                    @if(app()->getLocale() == 'ar') السابق @else Previous @endif
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="pagination-simple-dots">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="pagination-simple-number pagination-simple-active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="pagination-simple-number">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="pagination-simple-btn" rel="next">
                    @if(app()->getLocale() == 'ar') التالي @else Next @endif
                    <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <button class="pagination-simple-btn pagination-simple-disabled" disabled>
                    @if(app()->getLocale() == 'ar') التالي @else Next @endif
                    <i class="fas fa-chevron-right"></i>
                </button>
            @endif
        </div>
    </nav>

    <style>
    /* Simple Pagination Styles */
    .pagination-nav-simple {
        margin: 1.5rem 0;
    }

    .pagination-simple-container {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .pagination-simple-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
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

    .pagination-simple-btn:hover {
        background: var(--primary-color);
        color: var(--text-white);
        border-color: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        text-decoration: none;
    }

    .pagination-simple-disabled {
        background: var(--background-light);
        color: var(--text-muted);
        border-color: var(--border-color);
        cursor: not-allowed;
        opacity: 0.6;
    }

    .pagination-simple-disabled:hover {
        background: var(--background-light);
        color: var(--text-muted);
        border-color: var(--border-color);
        transform: none;
        box-shadow: none;
    }

    .pagination-simple-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: var(--card-background);
        color: var(--text-color);
        border: 2px solid var(--border-color);
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .pagination-simple-number:hover {
        background: var(--accent-color);
        color: var(--text-white);
        border-color: var(--accent-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        text-decoration: none;
    }

    .pagination-simple-active {
        background: var(--primary-color);
        color: var(--text-white);
        border-color: var(--primary-color);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .pagination-simple-dots {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        color: var(--text-muted);
        font-weight: 600;
        font-size: 1rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .pagination-simple-container {
            gap: 0.25rem;
        }

        .pagination-simple-btn {
            padding: 0.6rem 1rem;
            font-size: 0.85rem;
        }

        .pagination-simple-number {
            width: 35px;
            height: 35px;
            font-size: 0.85rem;
        }
    }

    @media (max-width: 576px) {
        .pagination-simple-container {
            flex-direction: column;
            gap: 1rem;
        }

        .pagination-simple-btn {
            width: 100%;
            max-width: 200px;
        }
    }

    /* RTL Support */
    [dir="rtl"] .pagination-simple-btn {
        flex-direction: row-reverse;
    }

    [dir="rtl"] .pagination-simple-container {
        flex-direction: row-reverse;
    }
    </style>
@endif