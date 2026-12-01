<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

/*
|--------------------------------------------------------------------------
| Public Routes (Frontend)
|--------------------------------------------------------------------------
*/

// Page d'accueil
Route::get('/', App\Livewire\Home::class)->name('home');

// Boutique et produits
Route::get('/boutique', App\Livewire\Shop\Index::class)->name('shop.index');
Route::get('/categorie/{slug}', App\Livewire\Shop\Index::class)->name('shop.category');
Route::get('/produit/{slug}', App\Livewire\Shop\ProductShow::class)->name('product.show');

// Recherche
Route::get('/recherche', App\Livewire\Search\Index::class)->name('search');

// Panier (accessible aux invités)
Route::get('/panier', App\Livewire\Cart\Index::class)->name('cart.index');

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Client)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard redirect (required by Breeze)
    Route::get('/dashboard', function () {
        if (auth()->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('home');
    })->name('dashboard');

    // Profile utilisateur
    Route::view('profile', 'profile')->name('profile');

    // Checkout (processus de commande)
    Route::get('/commander', App\Livewire\Checkout\Index::class)->name('checkout.index');
    Route::get('/commande/confirmation/{orderNumber}', App\Livewire\Checkout\Confirmation::class)->name('checkout.confirmation');

    // Mes commandes
    Route::get('/mes-commandes', App\Livewire\User\OrderHistory::class)->name('orders.index');
    Route::get('/mes-commandes/{order}', App\Livewire\User\OrderShow::class)->name('orders.show');
    Route::get('/mes-commandes/{order}/facture', [App\Http\Controllers\InvoiceController::class, 'download'])->name('orders.invoice');

    // Wishlist (liste de souhaits)
    Route::get('/favoris', App\Livewire\Wishlist\Index::class)->name('wishlist.index');

    // Mes avis
    Route::get('/mes-avis', App\Livewire\User\MyReviews::class)->name('user.reviews');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard admin
    Route::get('/dashboard', App\Livewire\Admin\Dashboard::class)->name('dashboard');

    // Gestion des produits
    Route::prefix('produits')->name('products.')->group(function () {
        Route::get('/', App\Livewire\Admin\Products\Index::class)->name('index');
        Route::get('/creer', App\Livewire\Admin\Products\Create::class)->name('create');
        Route::get('/{product}/modifier', App\Livewire\Admin\Products\Edit::class)->name('edit');
    });

    // Gestion des catégories
    Route::get('/categories', App\Livewire\Admin\Categories\Index::class)->name('categories.index');

    // Gestion des commandes
    Route::prefix('commandes')->name('orders.')->group(function () {
        Route::get('/', App\Livewire\Admin\Orders\Index::class)->name('index');
        Route::get('/{order}', App\Livewire\Admin\Orders\Show::class)->name('show');
        Route::get('/{order}/facture', [App\Http\Controllers\InvoiceController::class, 'download'])->name('invoice');
    });

    // Gestion des utilisateurs
    Route::get('/utilisateurs', App\Livewire\Admin\Users\Index::class)->name('users.index');

    // Modération des avis
    Route::get('/avis', App\Livewire\Admin\Reviews\Index::class)->name('reviews.index');

    // Gestion des coupons
    Route::prefix('coupons')->name('coupons.')->group(function () {
        Route::get('/', App\Livewire\Admin\Coupons\Index::class)->name('index');
        Route::get('/creer', App\Livewire\Admin\Coupons\Create::class)->name('create');
        Route::get('/{coupon}/modifier', App\Livewire\Admin\Coupons\Edit::class)->name('edit');
    });

    // Animations festives
    Route::get('/animations', App\Livewire\Admin\Festive\Index::class)->name('festive.index');

    // Paramètres
    Route::get('/parametres', App\Livewire\Admin\Settings\Index::class)->name('settings.index');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Laravel Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
