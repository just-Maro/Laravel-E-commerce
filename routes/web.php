<?php

use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\HomeController as AdminHomeController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\customer\Error404Controller;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\WishlistsController;
use App\Http\Controllers\OtpController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

// ------------------------------- OTP Routes ----------------------------------------
Route::get('/verify-otp', function () {
    return view('livewire.auth.verify-otp');
})->name('verify.otp');
Route::post('/verify-otp', [OtpController::class, 'verify'])->name('verify.otp.submit');


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('home', 'home')
    ->middleware(['auth', 'verified'])
    ->name('home');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    // ----------------------------- admin ------------------------------------------
    Route::get('/home', [AdminHomeController::class,'index'])->name('admin.home');

    // // -------------------------------- Home ----------------------------------
    // Route::get('/dashboard', [AdminHomeController::class, 'index'])->name('dashboard');

    // --------------------------------category----------------------------------
    Route::controller(CategoryController::class)->group(function () {
        Route::get('category', 'index')->name('category');
        Route::get('category-create', 'create')->name('create-category');
        Route::post('category-store', 'store')->name('store-category');
        Route::get('editCategory/{id}', 'edit')->name('edit-category');
        Route::post('updateCategory/{id}', 'update')->name('update-category');
        Route::get('deleteCategory/{id}', 'delete')->name('delete-category');
    });
    // --------------------------------products------------------------------------
    Route::controller(ProductController::class)->group(function () {
        Route::get('product', 'index')->name('product');
        Route::get('product-create', 'create')->name('create-product');
        Route::post('product-store', 'store')->name('store-product');
        Route::get('editProduct/{id}', 'edit')->name('edit-product');
        Route::get('/showProduct/{product}', 'show')->name('showProduct');
        Route::post('updateProduct/{id}', 'update')->name('update-product');
        Route::get('deleteProduct/{id}', 'delete')->name('delete-product');
    });

    // --------------------------------users------------------------------------
    Route::controller(UserController::class)->group(function () {
        Route::get('user', 'index')->name('user');
        Route::get('user-create', 'create')->name('create-user');
        Route::post('user-store', 'store')->name('store-user');
        Route::get('editUser/{id}', 'edit')->name('edit-user');
        Route::post('updateUser/{id}', 'update')->name('update-user');
        Route::get('deleteUser/{id}', 'delete')->name('delete-user');
    });

    // ------------------------------------ customer -----------------------------------
    Route::controller(CartController::class)->group(function () {
        Route::get('cart', 'index')->name('cart');
        Route::post('addToCart/{id}', 'addToCart')->name('addCart');
        Route::get('deleteCart/{id}', 'delete')->name('delete-cart');
    });

    // ------------------------------------ order -----------------------------------
    Route::controller(OrderController::class)->group(function () {
        Route::get('orders', 'index')->name('orders');
        Route::post('createOrder', 'createOrder')->name('createOrders');
        Route::delete('deleteOrder/{id}', 'delete')->name('delete-orders');
    });

    // ------------------------------------ checkout -----------------------------------
    Route::controller(CheckoutController::class)->group(function () {
        Route::get('checkout', 'index')->name('checkout');
    });

    // ------------------------------------ wishlist -----------------------------------
    Route::controller(WishlistsController::class)->group(function () {
        Route::get('wishlist', 'index')->name('wishlist');
        Route::post('addWishlist', 'store')->name('addWishlist');
        Route::delete('deletewishlist/{id}', 'delete')->name('deleteWishlist');
        Route::post('wishlist/toggle', 'toggle')->name('wishlistToggle');
    });


    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

Route::get('/userHome', [HomeController::class, 'index'])->name('userHome');
Route::view('/contact', 'customer.contact')->name('contact');

Route::get('/404', [Error404Controller::class, 'index'])->name('404');

require __DIR__ . '/auth.php';
