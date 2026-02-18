<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;

/* ===========================================================
   ROUTES PUBLIQUES (visiteurs)
===========================================================*/

// Home
Route::get('/', [ProductController::class, 'index'])->name('index');

// Produits
Route::get('/products', [ProductController::class, 'display'])->name('products.display');
Route::get('/products/filter', [ProductController::class, 'filter'])->name('products.filter');
Route::get('/products/{id}-{slug}', [ProductController::class, 'show'])->name('products.show');

// Produits similaires
Route::get('/similar-products', [ProductController::class,'similar'])->name('products.similar');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

/* ===========================================================
   ROUTES AUTH (guest uniquement)
===========================================================*/

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthController::class,'login'])->name('login.submit');

    // Register
    Route::get('/register', [RegisterController::class,'showRegister'])->name('register');
    Route::post('/register', [RegisterController::class,'register'])->name('register.submit');
});

/* ===========================================================
   ROUTES UTILISATEUR CONNECTÉ (auth)
===========================================================*/

Route::middleware('auth')->group(function () {

    /* ===== CONTACT ===== */
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

    /* ===== PROFIL ===== */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    /* ===== COMMANDES ===== */
    Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class,'store'])->name('checkout.store');
    Route::get('/checkout/success', [OrderController::class,'success'])->name('checkout.success');
    Route::post('/cart/check-stock', [OrderController::class, 'checkStock'])->name('cart.checkStock');

    /* ===== PANIER ===== */
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'updateQuantity'])->name('cart.updateQuantity');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/toggle/{id}', [CartController::class, 'toggle'])
    ->name('cart.toggle');
    Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
    Route::get('/cart/total', [CartController::class, 'total'])->name('cart.total');

    /* ===== FAVORIS ===== */
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');

    // toggle (ajouter / retirer)
    Route::post('/favorites/toggle/{id}', [FavoriteController::class, 'toggle'])
        ->name('favorites.toggle');

    Route::get('/favorites/count', [FavoriteController::class, 'count'])->name('favorites.count');

    
    Route::get('/categories/{category}/subcategories', [ProductController::class, 'getSubcategories']);
    // Afficher les produits d'une catégorie
    Route::get('/products/{categorySlug?}', [ProductController::class, 'display'])
        ->name('products.display');



    /* ===== LOGOUT ===== */
    Route::post('/logout', function () {
        Auth::logout();
        return redirect()->route('index');
    })->name('logout');
});
