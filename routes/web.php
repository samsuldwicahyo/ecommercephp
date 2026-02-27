<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{LoginController, RegisterController};
use App\Http\Controllers\Admin\{DashboardController, ProductController, OrderController, UserController, ReviewController, FlashSaleController, ContactAdminController, CouponController};
use App\Http\Controllers\Shop\{ProductDetailController, ShopController, ShopSearchController, CartController, CheckoutController};
use App\Http\Controllers\User\{ProfileController, ContactController, OrderController as UserOrderController};
use App\Http\Controllers\{PaymentController, HomeController};

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/search', [ShopSearchController::class, 'search'])->name('shop.search');
Route::get('/product/{slug}', [ProductDetailController::class, 'show'])->name('product.detail');

// Keranjang & Kupon
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('add.to.cart');
Route::delete('/cart/remove/{itemKey}', [CartController::class, 'removeCart'])->name('cart.remove');
Route::post('/cart/update-quantity', [CartController::class, 'updateQuantity'])->name('cart.update-quantity');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Autentikasi
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Halaman Statis
Route::get('/contact-us', [ContactController::class, 'index'])->name('contact.us');
Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');
Route::view('/about-us', 'abouts.about-us')->name('about.us');
Route::view('/blog', 'blog.blog')->name('blog.index');
Route::get('/blog/{slug}', function ($slug) {
    return view('blog.blog-detail', compact('slug'));
})->name('blog.detail');

// Midtrans Callback (Harus di luar Auth agar server Midtrans bisa kirim data)
Route::post('/midtrans/callback', [PaymentController::class, 'callback'])->name('midtrans.callback');

/*
|--------------------------------------------------------------------------
| Protected Routes (Harus Login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    
    // Checkout & Pembayaran
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/store', [CheckoutController::class, 'store'])->name('checkout.store');
    
    // PERBAIKAN: Gunakan rute pembayaran yang konsisten dengan parameter
    Route::get('/payment/pay/{order_id}', [PaymentController::class, 'pay'])->name('payment.pay');

    // Profil & Akun User
    Route::get('/my-account/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/my-account/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    Route::prefix('my-account')->name('account.')->group(function (){
        Route::get('/', function () { return view('partials.account.my-account'); })->name('index');
        Route::get('/orders', [UserOrderController::class, 'index'])->name('orders');
        Route::get('/orders/{id}/invoice', [UserOrderController::class, 'invoice'])->name('orders.invoice');
        Route::view('/address', 'partials.account.my-account-address')->name('address');
        Route::view('/payment-method', 'partials.account.my-account-payment-method')->name('payment');
        Route::view('/password-manager', 'partials.account.my-account-password-manager')->name('password');
        Route::get('/logout-confirm', function () { return view('partials.account.my-account-logout-confirm'); })->name('logout.confirm');
    });

    // Fitur Toko Lainnya
    Route::post('/apply-coupon', [CouponController::class, 'apply'])->name('coupon.apply');
    Route::post('/coupon/remove', [CouponController::class, 'removeCoupon'])->name('coupon.remove');
    Route::post('/product/{slug}/review', [ProductDetailController::class, 'storeReview'])->name('review.store');

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('products', ProductController::class);
        Route::resource('orders', OrderController::class);
        Route::resource('reviews', ReviewController::class);
        Route::put('reviews/{review}/status', [ReviewController::class, 'updateStatus'])->name('reviews.update_status');
        Route::resource('users', UserController::class)->except(['create', 'store']);
        Route::get('/flash-sale', [FlashSaleController::class, 'edit'])->name('flash-sale.edit');
        Route::put('/flash-sale', [FlashSaleController::class, 'update'])->name('flash-sale.update');
        Route::get('/contacts', [ContactAdminController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/{id}', [ContactAdminController::class, 'show'])->name('contacts.show');
        Route::delete('/contacts/{id}', [ContactAdminController::class, 'destroy'])->name('contacts.destroy');
        Route::get('/coupons/edit', [CouponController::class, 'edit'])->name('coupons.edit');
        Route::put('/coupons/update', [CouponController::class, 'update'])->name('coupons.update');
    });
});