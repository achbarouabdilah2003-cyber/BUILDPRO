<?php

use Illuminate\Support\Facades\Route;
use App\Models\Category;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;

// --- 1. واجهة الزبون (Frontend) ---
Route::get('/', function () {
    $categories = Category::all();
    return view('welcome', compact('categories'));
})->name('home');

Route::get('/shop', [ProductController::class, 'index'])->name('shop.index');
Route::get('/category/{id}', [ProductController::class, 'show'])->name('category.show');

// السلة والدفع
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', function () { return view('checkout'); })->name('checkout');
Route::post('/checkout', [CartController::class, 'placeOrder'])->name('checkout.store');

Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/contact', function () { return view('contact'); })->name('contact');

// الحسابات
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::get('/register', function () { return view('auth.register'); })->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', function () { auth()->logout(); return redirect('/'); })->name('logout');


// --- 2. لوحة التحكم (Admin Panel) ---
Route::prefix('admin')->group(function () {
    // الداشبورد
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // المنتجات
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::post('/products/store', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/products/edit/{id}', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::delete('/products/delete/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    
    // الطلبات
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
});
