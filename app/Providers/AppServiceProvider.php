<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Services\CartService;
use App\Services\FestiveService;
use App\Services\WishlistService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register services as singletons
        $this->app->singleton(CartService::class, function ($app) {
            return new CartService();
        });

        // Une seule lecture des réglages festifs par requête (mise en page + en-tête)
        $this->app->scoped(FestiveService::class);

        $this->app->singleton(WishlistService::class, function ($app) {
            return new WishlistService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share the cart and wishlist counters with the views that display them.
        // Never '*': that fired a query for every single view rendered — each
        // partial, each product card, and even mails and the invoice PDF.
        View::composer(['layouts.*', 'livewire.components.header'], function ($view) {
            $view->with('cartCount', app(CartService::class)->getCartCount());

            $view->with(
                'wishlistCount',
                auth()->check() ? app(WishlistService::class)->getWishlistCount(auth()->id()) : 0
            );
        });

        // Add custom validation rules if needed
        // Validator::extend('valid_coupon', function ($attribute, $value, $parameters, $validator) {
        //     $coupon = Coupon::where('code', $value)->first();
        //     return $coupon && $coupon->isValid();
        // });
    }
}
