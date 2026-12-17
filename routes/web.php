<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\OrderController;
use App\Models\Food;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/menu', function () {
    $categories = [
        'south-indian' => Food::where('cuisine', 'south-indian')->where('available', true)->get(),
        'non-veg' => Food::where('cuisine', 'non-veg')->where('available', true)->get(),
        'rice-meals' => Food::where('cuisine', 'rice-meals')->where('available', true)->get(),
    ];

    return view('menu', compact('categories'));
})->name('menu');

Route::get('/cart', function () {
    return view('cart');
})->name('cart');

Route::get('/customer-login', [CustomerAuthController::class, 'showAuth'])->name('login');
Route::post('/auth/check-user', [CustomerAuthController::class, 'checkUser'])->name('customer.check');
Route::post('/customer-login', [CustomerAuthController::class, 'login'])->name('customer.login.post');
Route::get('/customer-register', fn () => redirect()->route('login', ['mode' => 'register']))->name('customer.register');
Route::post('/customer-register', [CustomerAuthController::class, 'register'])->name('customer.register.post');
Route::post('/customer-logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', fn () => redirect()->route('cart'))->name('checkout');
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');
    Route::get('/my-orders', function () {
        $orders = Order::with('items')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('orders.history', compact('orders'));
    })->name('orders.history');
});

Route::get('/success/{id?}', [OrderController::class, 'success'])->name('success');

Route::get('/admin', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/admin/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
Route::post('/admin/foods', [AdminController::class, 'storeFood'])->name('admin.foods.store');
Route::put('/admin/foods/{id}', [AdminController::class, 'updateFood'])->name('admin.foods.update');
Route::delete('/admin/foods/{id}', [AdminController::class, 'destroyFood'])->name('admin.foods.destroy');

Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
