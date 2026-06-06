<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

// ============================================================
//  AUTH ROUTES
// ============================================================
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ============================================================
//  STORE FRONT — Publik (tidak perlu login)
// ============================================================
Route::get('/',              [StoreController::class, 'index'])->name('catalog');
Route::get('/product/{id}',  [StoreController::class, 'show'])->name('product.show');
Route::get('/cart',          [StoreController::class, 'cart'])->name('cart');

// ============================================================
//  STORE FRONT — Butuh login (customer atau admin)
// ============================================================
Route::middleware('customer')->group(function () {
    Route::post('/cart/add/{id}',      [StoreController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/remove/{key}',  [StoreController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/checkout',           [StoreController::class, 'checkout'])->name('checkout');
    Route::get('/tracking/{id}',       [StoreController::class, 'tracking'])->name('tracking');
    Route::post('/tracking/{id}/send', [StoreController::class, 'sendMessage'])->name('chat.send');
    Route::post('/tracking/{id}/payment', [StoreController::class, 'uploadPaymentProof'])->name('chat.payment');
    Route::get('/customer/chats',      [StoreController::class, 'customerChats'])->name('customer.chats');
    Route::get('/tracking/{id}/messages', [StoreController::class, 'getMessages'])->name('chat.messages');
});

// ============================================================
//  ADMIN PANEL — Khusus penjual (role: admin)
// ============================================================
Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/',                [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/order/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.order.updateStatus');
    Route::post('/order/{id}/verify', [AdminController::class, 'verifyOrder'])->name('admin.order.verify');
    Route::post('/order/{id}/confirm-payment', [AdminController::class, 'confirmPayment'])->name('admin.order.confirmPayment');

    // Chat admin
    Route::get('/chats/{selectedOrderId?}', [AdminController::class, 'chats'])->name('admin.chats');
    Route::post('/order/{id}/reply',        [AdminController::class, 'replyMessage'])->name('admin.reply');
    Route::post('/order/{id}/chat',         [AdminController::class, 'replyMessage'])->name('admin.chat.send');

    // Manajemen Produk (hanya penjual)
    Route::get('/products',           [AdminController::class, 'products'])->name('admin.products');
    Route::post('/products/create',   [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::post('/products/delete/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    // Alias route lama yang mungkin masih dipakai di view
    Route::post('/products/store',    [AdminController::class, 'createProduct'])->name('admin.products.store');
    Route::delete('/products/{id}',   [AdminController::class, 'deleteProduct'])->name('admin.products.destroy');
    Route::post('/products/{id}/update', [AdminController::class, 'updateProduct'])->name('admin.products.update');
});
