<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthApiController;
use App\Http\Controllers\API\AdminAuthApiController;
use App\Http\Controllers\ApiUserProduct\ProductApiController;
use App\Http\Controllers\ApiAdminProduct\AdminProductApiController;
use App\Http\Controllers\ApiAdminProduct\AdminOrderApiController;
use App\Http\Controllers\ApiUserProduct\UserProfileController;
use App\Http\Controllers\ApiUserProduct\CartApiController;
use App\Http\Controllers\ApiUserProduct\UserCheckoutApiController;
use App\Http\Controllers\ApiUserProduct\PaymentApiController;
use App\Http\Controllers\ApiUserProduct\UserOrderApiController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\Api\UploadApiController;




Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/userlogin', [AuthApiController::class, 'userlogin']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthApiController::class, 'user']);
    Route::post('/logout', [AuthApiController::class, 'logout']);
});


Route::middleware('auth:sanctum')->post('/logout', [AuthApiController::class, 'logout']);

Route::post('/verify-otp', [AuthApiController::class, 'verifyOtp']);


Route::post('/adminlogin', [AdminAuthApiController::class, 'adminlogin']);
Route::middleware(['auth:sanctum'])->group(function () {

    Route::get('/admin/products', [AdminProductApiController::class, 'index']);
    Route::post('/admin/products', [AdminProductApiController::class, 'store']);
    Route::get('/admin/view-products', [AdminProductApiController::class, 'viewProducts']);
    Route::get('/admin/view-orders', [AdminOrderApiController::class, 'viewOrders']);
    Route::post('/admin/update-product/{id}', [AdminProductApiController::class, 'updateProduct']);
    Route::post('/admin/update-stock', [AdminProductApiController::class, 'updateStockApi']);
    Route::post('/admin/delete-product', [AdminProductApiController::class, 'deleteProductApi']);

});





// user product api
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/product/{id}', [ProductApiController::class, 'view']);
    Route::get('/products', [ProductApiController::class, 'index']);
    Route::get('/user/profile', [UserProfileController::class, 'show']);
    Route::put('/user/profile', [UserProfileController::class, 'update']);


    Route::get('/cart', [CartApiController::class, 'index']);
    Route::post('/cart/add', [CartApiController::class, 'addToCart']);
    Route::post('/cart/update', [CartApiController::class, 'update']);
    Route::get('/checkout', [UserCheckoutApiController::class, 'index']);
    Route::post('/checkout/cart-update', [UserCheckoutApiController::class, 'updateCart']);
    Route::post('/checkout/place-order', [UserCheckoutApiController::class, 'placeOrder']);
    Route::post('/payment/success', [PaymentApiController::class, 'paymentSuccess']);
    Route::get('/orders', [UserOrderApiController::class, 'index']);

});


// Seeder
Route::get('/products', [ProductController::class, 'index']);



Route::prefix('admin')->group(function () {
    Route::get('/uploads', [UploadApiController::class, 'index']);
    Route::post('/uploads', [UploadApiController::class, 'store']);
    Route::get('/uploads/{id}', [UploadApiController::class, 'show']);
    Route::post('/uploads/{id}', [UploadApiController::class, 'update']);
    Route::delete('/uploads/{id}', [UploadApiController::class, 'destroy']);
    Route::post('/uploads/delete-multiple', [UploadApiController::class, 'destroyMultiple']);
});