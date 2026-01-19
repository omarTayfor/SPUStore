<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\View\Composers\NavbarComposer;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register view composers
        View::composer('partials.navbar', NavbarComposer::class);
        View::composer(['partials.navbar', 'layouts.app'], \App\View\Composers\NavigationComposer::class);
        View::composer('partials.footer', \App\View\Composers\FooterComposer::class);
    }
}