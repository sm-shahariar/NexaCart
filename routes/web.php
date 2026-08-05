<?php

use App\Http\Controllers\admin\AttributeController;
use App\Http\Controllers\admin\AttributeValueController;
use App\Http\Controllers\admin\CartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\OrderItemController;
use App\Http\Controllers\admin\PaymentController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\ProductVariantController;
use App\Http\Controllers\admin\SubCategoryController;
use App\Http\Controllers\admin\VariantAttributeValueController;

Route::get('/', function () {
    return view('admins.dashboard');
});

Route::resource('categories', CategoryController::class);
Route::resource('sub-categories', SubCategoryController::class);
Route::resource('products', ProductController::class);
Route::resource('attributes', AttributeController::class);
Route::resource('attribute-values', AttributeValueController::class);
Route::resource('product-variants', ProductVariantController::class);
Route::resource('variant-values', VariantAttributeValueController::class);
Route::resource('carts', CartController::class);
Route::resource('orders', OrderController::class);
Route::resource('order-items', OrderItemController::class);

// Payment Callback Routes
Route::match(['GET', 'POST'], 'payment/cancel', [PaymentController::class])->name('payment.cancel');
Route::match(['GET', 'POST'], 'payment/failed', [PaymentController::class])->name('payment.failed');
Route::match(['GET', 'POST'], 'payment/success', [PaymentController::class])->name('payment.success');
Route::match(['GET', 'POST'], 'payment/ipn', [PaymentController::class])->name('payment.ipn');

// Payment Route
Route::post('/payment/pay', [PaymentController::class, 'pay']);
