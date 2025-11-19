<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\categoryController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\StoreFrontController;
use App\Http\Controllers\StoreAboutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SubscriptionTypeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Auth::routes();

// Add logout route
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Store front routes (for customers)
Route::get('/store/{id}', [StoreFrontController::class, 'show'])->name('store.show');
Route::get('/store/{id}/about', [StoreFrontController::class, 'about'])->name('store.about');

// Email verification routes
Route::get('/email/verify', [App\Http\Controllers\Auth\VerificationController::class, 'show'])->name('verification.notice');
Route::post('/email/verification-notification', [App\Http\Controllers\Auth\VerificationController::class, 'resend'])->name('verification.resend');
Route::post('/email/verify-code', [App\Http\Controllers\Auth\VerificationController::class, 'verifyCode'])->name('verification.code');

// Cart routes
Route::post('/cart/add/{productId}', [StoreFrontController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [StoreFrontController::class, 'viewCart'])->name('cart.view');
Route::post('/cart/update', 'App\Http\Controllers\StoreFrontController@updateCart')->name('cart.update');
Route::delete('/cart/{productId}/remove', [StoreFrontController::class, 'removeFromCart'])->name('cart.remove');
Route::match(['get', 'post'], '/cart/checkout', [StoreFrontController::class, 'checkout'])->name('cart.checkout')->middleware('auth');

// Order routes (for customers)
Route::middleware(['auth'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// Admin routes
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');

// Seller routes group
Route::prefix('seller')->name('seller.')->middleware(['auth:seller'])->group(function () {
    Route::get('/', [SellerController::class, 'index'])->name('dashboard');
    
    // Products routes
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    
    // Stores routes
    Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');
    Route::get('/stores/create', [StoreController::class, 'create'])->name('stores.create');
    Route::post('/stores', [StoreController::class, 'store'])->name('stores.store');
    Route::get('/stores/{store}', [StoreController::class, 'show'])->name('stores.show');
    Route::get('/stores/{store}/edit', [StoreController::class, 'edit'])->name('stores.edit');
    Route::put('/stores/{store}', [StoreController::class, 'update'])->name('stores.update');
    Route::delete('/stores/{store}', [StoreController::class, 'destroy'])->name('stores.destroy');
    
    // About Page Management Routes
    Route::get('/store/about', [StoreAboutController::class, 'edit'])->name('stores.about.edit');
    Route::put('/store/about', [StoreAboutController::class, 'update'])->name('stores.about.update');
    Route::get('/store/about/preview', [StoreAboutController::class, 'preview'])->name('stores.about.preview');

    // Orders routes (CORRECTED)
    Route::get('/orders', [OrderController::class, 'sellerOrders'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'sellerShowOrder'])->name('orders.show');
    Route::patch('/orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::patch('/orders/bulk-update-status', [OrderController::class, 'bulkUpdateStatus'])->name('orders.bulk-update-status');
});

// Add these routes to your existing admin routes group in web.php

Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    
    // Seller management routes
    Route::get('/sellers', [AdminController::class, 'sellers'])->name('sellers.index');
    Route::get('/sellers/create', [AdminController::class, 'createSeller'])->name('sellers.create');
    Route::post('/sellers', [AdminController::class, 'storeSeller'])->name('sellers.store');
    Route::get('/sellers/{seller}', [AdminController::class, 'showSeller'])->name('sellers.show');
    Route::get('/sellers/{seller}/edit', [AdminController::class, 'editSeller'])->name('sellers.edit');
    Route::put('/sellers/{seller}', [AdminController::class, 'updateSeller'])->name('sellers.update');
    Route::delete('/sellers/{seller}', [AdminController::class, 'destroySeller'])->name('sellers.destroy');
    Route::patch('/sellers/{seller}/toggle-status', [AdminController::class, 'toggleSellerStatus'])->name('sellers.toggle-status');
    Route::patch('/sellers/bulk-action', [AdminController::class, 'bulkSellerAction'])->name('sellers.bulk-action');

    
    Route::patch('/sellers/{seller}/toggle-status', [AdminController::class, 'toggleSellerStatus'])->name('sellers.toggle-status');
    Route::patch('/sellers/bulk-action', [AdminController::class, 'bulkSellerAction'])->name('sellers.bulk-action');

    
    // Store management routes
    Route::get('/stores', [AdminController::class, 'stores'])->name('stores.index');
    Route::get('/stores/{store}', [AdminController::class, 'showStore'])->name('stores.show');
    
    
    // categories routes
    Route::get('/categories', [categoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [categoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [categoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}', [categoryController::class, 'show'])->name('categories.show');
    Route::get('/categories/{category}/edit', [categoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [categoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [categoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/subscription-types', [SubscriptionTypeController::class, 'index'])->name('subscription-types.index');
    Route::get('/subscription-types/create', [SubscriptionTypeController::class, 'create'])->name('subscription-types.create');
    Route::post('/subscription-types', [SubscriptionTypeController::class, 'store'])->name('subscription-types.store');
    Route::get('/subscription-types/{subscriptionType}', [SubscriptionTypeController::class, 'show'])->name('subscription-types.show');
    Route::get('/subscription-types/{subscriptionType}/edit', [SubscriptionTypeController::class, 'edit'])->name('subscription-types.edit');
    Route::put('/subscription-types/{subscriptionType}', [SubscriptionTypeController::class, 'update'])->name('subscription-types.update');
    Route::delete('/subscription-types/{subscriptionType}', [SubscriptionTypeController::class, 'destroy'])->name('subscription-types.destroy');


    // User management routes
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

// Payment routes
Route::middleware(['auth'])->group(function () {
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
});