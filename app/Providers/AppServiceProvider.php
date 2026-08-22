<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Services\CartService;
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

        $this->app->singleton(WishlistService::class, function ($app) {
            return new WishlistService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share cart count with all views
        View::composer('*', function ($view) {
            if (auth()->check()) {
                $cartService = app(CartService::class);
                $wishlistService = app(WishlistService::class);

                $view->with('cartCount', $cartService->getCartCount());
                $view->with('wishlistCount', $wishlistService->getWishlistCount(auth()->id()));
            } else {
                $cartService = app(CartService::class);
                $view->with('cartCount', $cartService->getCartCount());
                $view->with('wishlistCount', 0);
            }
        });

        // Add custom validation rules if needed
        // Validator::extend('valid_coupon', function ($attribute, $value, $parameters, $validator) {
        //     $coupon = Coupon::where('code', $value)->first();
        //     return $coupon && $coupon->isValid();
        // });
    }
}
