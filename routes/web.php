<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $products = Product::with(['category', 'brand'])
        ->where('status', 'active')
        ->when($request->search, function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->search . '%');
        })
        ->latest()
        ->get();

    return view('welcome', compact('products'));
})->name('home');

Route::get('/product/{product}', function (Product $product) {
    return view('detail', compact('product'));
})->name('product.detail');

Route::get('/buy/{product}', function (Product $product) {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return redirect()->route('product.detail', $product);
})->name('product.buy');

Route::middleware(['auth'])->group(function () {

    Route::get('/user/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::patch('/keranjang/update/{cartItem}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/keranjang/hapus/{cartItem}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::patch('/orders/{order}/complete', [OrderController::class, 'complete'])
        ->name('orders.complete');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware(['auth', 'role:seller'])->group(function () {

    Route::get('/seller/dashboard', function () {
        $myProducts = \App\Models\Product::where('seller_id', auth()->id())
            ->latest()
            ->get();

        $totalProducts = $myProducts->count();

        $sellerOrderCount = \App\Models\Order::whereHas('orderItems.product', function ($query) {
            $query->where('seller_id', auth()->id());
        })->count();

        return view('seller.dashboard', compact(
            'myProducts',
            'totalProducts',
            'sellerOrderCount'
        ));
    })->name('seller.dashboard');

    Route::get('/seller/products/create', [SellerProductController::class, 'create'])
        ->name('seller.products.create');

    Route::post('/seller/products', [SellerProductController::class, 'store'])
        ->name('seller.products.store');

    Route::get('/seller/products/{product}/edit', [SellerProductController::class, 'edit'])
        ->name('seller.products.edit');

    Route::put('/seller/products/{product}', [SellerProductController::class, 'update'])
        ->name('seller.products.update');

    Route::delete('/seller/products/{product}', [SellerProductController::class, 'destroy'])
        ->name('seller.products.destroy');

    Route::get('/seller/orders', [SellerOrderController::class, 'index'])
        ->name('seller.orders.index');

    Route::patch('/seller/orders/{order}/status', [SellerOrderController::class, 'updateStatus'])
        ->name('seller.orders.updateStatus');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

require __DIR__ . '/auth.php';