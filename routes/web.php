<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AttackLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SecurityController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'home'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'secureLogin'])->name('login.submit');
Route::post('/login/vulnerable', [AuthController::class, 'vulnerableLogin'])->name('login.vulnerable');
Route::post('/login/secure', [AuthController::class, 'secureLogin'])->name('login.secure');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/products/search', [ProductController::class, 'secureSearch'])->name('products.search');
Route::get('/products/search/vulnerable', [ProductController::class, 'vulnerableSearch'])->name('products.search.vulnerable');
Route::get('/products/search/secure', [ProductController::class, 'secureSearch'])->name('products.search.secure');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('product.detail');

Route::middleware('admin')->group(function (): void {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/system-status', [AdminController::class, 'showFlag'])->name('admin.flag');
    Route::get('/admin/users', [AdminController::class, 'secureUsers'])->name('admin.users');
    Route::get('/admin/users/secure', [AdminController::class, 'secureUsers'])->name('admin.users.secure');
    Route::get('/admin/users/vulnerable', [AdminController::class, 'vulnerableUsers'])->name('admin.users.vulnerable');
    Route::get('/admin/attack-logs', [AttackLogController::class, 'index'])->name('attack.logs');
});

Route::post('/attack-logs', [AttackLogController::class, 'store'])->name('attack.logs.store');
Route::post('/security/detect', [SecurityController::class, 'detectSqlInjection'])->name('security.detect');
