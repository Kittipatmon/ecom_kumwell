<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Backend\ProductController as BackendProductController;

// ── Public Pages ─────────────────────────────────────────────────────────────
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/certifications', function () {
    return view('certifications_clean');
})->name('certifications.index');

// ── Order / Checkout Routes ──────────────────────────────────────────────────
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

// ── Admin Routes ─────────────────────────────────────────────────────────────
Route::post('/admin/products', [BackendProductController::class, 'store'])->name('admin.products.store');

// ── Auth Pages ────────────────────────────────────────────────────────────────
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.login', ['tab' => 'register']);
})->name('register');

// Placeholder POST handlers (connect to controller when ready)
Route::post('/login', function () {
    // TODO: connect to AuthController@login
    return back()->withErrors(['email' => 'ระบบ login ยังไม่เปิดใช้งาน']);
})->name('login.post');

Route::post('/register', function () {
    // TODO: connect to AuthController@register
    return back()->withErrors(['email' => 'ระบบสมัครสมาชิกยังไม่เปิดใช้งาน']);
})->name('register.post');

Route::get('/password/reset', function () {
    return redirect()->route('login');
})->name('password.request');
