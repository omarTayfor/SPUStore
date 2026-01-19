<?php

namespace App\View\Composers;

use App\Models\Brand;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;

class FooterComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        // Cache popular brands for 2 hours
        $popularBrands = Cache::remember('footer_popular_brands', 7200, function () {
            return Brand::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->limit(6)
                ->get(['id', 'name', 'slug']);
        });

        $view->with('popularBrands', $popularBrands);
    }
}

