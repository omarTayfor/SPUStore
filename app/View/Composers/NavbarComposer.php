<?php

namespace App\View\Composers;

use App\Models\Brand;
use App\Models\Cart;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class NavbarComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        // Get brands with their models (cached for 1 hour)
        $brands = Cache::remember('navbar_brands', 3600, function () {
            return Brand::with('models')
                ->orderBy('name')
                ->get();
        });

        // Get cart count for authenticated users
        $cartCount = 0;
        if (Auth::check()) {
            $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');
        } else {
            // For guest users, get cart count from session
            $sessionId = session()->getId();
            $cartCount = Cart::where('session_id', $sessionId)->sum('quantity');
        }

        $view->with([
            'navbarBrands' => $brands,
            'cartCount' => $cartCount,
        ]);
    }
}