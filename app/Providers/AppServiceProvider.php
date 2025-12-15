<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use App\Models\Promotion;
use App\Observers\PromotionObserver;
use Illuminate\Support\Facades\View;
use Combindma\FacebookPixel\Facades\MetaPixel;
use Illuminate\Support\Facades\Schema;




class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadViewComponentsAs('admin', [
            \App\View\Components\AdminLayout::class,
        ]);

        // if ($this->app->environment('production')) {
        //     // Enable Livewire asset caching for production
        //     Livewire::asset('/livewire/livewire.js', [
        //         'cache' => true,
        //     ]);
        // }
        // app/Providers/AppServiceProvider.php
        
        View::share('userIdAsString', true);
    View::share('metaPixel', MetaPixel::getFacadeRoot());
    
    Schema::defaultStringLength(191);

            Promotion::observe(PromotionObserver::class);

    View::addNamespace('components', resource_path('views/components'));

    }
}
