<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{HomeController, ShopController, CartController, CheckoutController, WishlistController};
use App\Http\Controllers\Admin\{DashboardController, ProductController as AdminProduct, OrderController as AdminOrder, CategoryController as AdminCategory, CustomerController, CouponController};

// ─── Public Routes ─────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

// Shop
Route::prefix('shop')->name('shop.')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('index');
    Route::get('/{slug}', [ShopController::class, 'show'])->name('show');
});

// Cart
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::patch('/{key}', [CartController::class, 'update'])->name('update');
    Route::delete('/{key}', [CartController::class, 'remove'])->name('remove');
});

// ─── Auth Routes ────────────────────────────────────
require __DIR__ . '/auth.php';

// ─── Authenticated Customer Routes ──────────────────
Route::middleware('auth')->group(function () {
    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('index');
        Route::post('/', [CheckoutController::class, 'store'])->name('store');
    });

    Route::resource('orders', \App\Http\Controllers\OrderController::class)->only(['index', 'show']);
    Route::resource('wishlist', WishlistController::class)->only(['index', 'store', 'destroy']);
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
});

// ─── Admin Routes ────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', AdminProduct::class);
    Route::resource('categories', AdminCategory::class);
    Route::resource('orders', AdminOrder::class)->only(['index', 'show']);
    Route::patch('orders/{order}/status', [AdminOrder::class, 'updateStatus'])->name('orders.status');
    Route::resource('customers', CustomerController::class)->only(['index', 'show', 'destroy']);
    Route::resource('coupons', CouponController::class);
});
