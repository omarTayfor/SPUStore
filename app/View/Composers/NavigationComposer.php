<?php

namespace App\View\Composers;

use App\Models\Page;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;

class NavigationComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        // Cache navigation pages for 1 hour
        $navigationPages = Cache::remember('navigation_pages', 3600, function () {
            return Page::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('title')
                ->select('id', 'title', 'slug', 'sort_order')
                ->get();
        });

        $view->with('navigationPages', $navigationPages);
    }
}