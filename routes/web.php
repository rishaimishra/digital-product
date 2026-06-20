<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/clear-cache', function() {
    $exitCode = Artisan::call('config:clear');
    $exitCode = Artisan::call('cache:clear');
    echo "clear-cache".$exitCode;
    // return what you want
});
Route::get('/',[App\Http\Controllers\FrontEnd\FrontController::class,'index'])->name('home.page');
Route::get('/product/{slug}', [App\Http\Controllers\FrontEnd\FrontController::class, 'productDetails'])->name('product.details');

// Cart Routes
Route::get('/cart', [App\Http\Controllers\FrontEnd\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [App\Http\Controllers\FrontEnd\CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove', [App\Http\Controllers\FrontEnd\CartController::class, 'removeFromCart'])->name('cart.remove');

// Checkout Routes
Route::get('/checkout', [App\Http\Controllers\FrontEnd\CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/pay', [App\Http\Controllers\FrontEnd\CheckoutController::class, 'processPayment'])->name('checkout.process');
Route::post('/checkout/callback', [App\Http\Controllers\FrontEnd\CheckoutController::class, 'paymentCallback'])->name('checkout.callback');
Route::get('/checkout/success', [App\Http\Controllers\FrontEnd\CheckoutController::class, 'success'])->name('checkout.success');






Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('/custom-login',[LoginController::class,'customLogin'])->name('custom.login');
Route::get('logout',[LoginController::class, 'logout'])->name('logout.user');

Route::group(['middleware' => 'auth'], function () {
// Route::get('dashboard',[DashboardController::class,'index'])->name('dashboard');
// Product Management Routes
Route::get('/manage-product', [App\Http\Controllers\ProductController::class, 'index'])->name('manage.product');
Route::get('/manage-product/add', [App\Http\Controllers\ProductController::class, 'add'])->name('manage.product.add');
Route::post('/manage-product/insert', [App\Http\Controllers\ProductController::class, 'insert'])->name('manage.product.insert');
Route::get('/manage-product/edit/{id}', [App\Http\Controllers\ProductController::class, 'edit'])->name('manage.product.edit');
Route::post('/manage-product/update/{id}', [App\Http\Controllers\ProductController::class, 'update'])->name('manage.product.update');
Route::get('/manage-product/delete/{id}', [App\Http\Controllers\ProductController::class, 'delete'])->name('manage.product.delete');
Route::get('/manage-product/change-status/{id}', [App\Http\Controllers\ProductController::class, 'changeStatus'])->name('manage.product.change.status');

// Add these routes to your web.php
Route::prefix('manage-operations')->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('manage.operations.order.list');
    Route::get('/orders/view/{id}', [OrderController::class, 'view'])->name('manage.operations.order.view');
    Route::get('/orders/delete/{id}', [OrderController::class, 'delete'])->name('manage.operations.order.delete');
    Route::get('/orders/status/{id}/{status}', [OrderController::class, 'statusUpdate'])->name('manage.operations.order.status');
});

});


