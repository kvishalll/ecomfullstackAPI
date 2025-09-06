<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\User\UserAuthController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\UserCheckoutController;
use App\Http\Controllers\User\UserOrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\User\MusicController;
use App\Http\Controllers\User\PlaylistController;


Route::get('/', function () {
    return redirect(app()->getLocale() . '/');
});

Route::group([
    'prefix' => '{locale}',
    'where' => ['locale' => 'en|de|es|ru|hi'],
], function () {
    Route::get('/', fn () => view('welcome'))->name('home');

    Route::get('/about', fn () => view('about'))->name('about');

    Route::get('/contact', [ContactController::class, 'show'])->name('contact');
    Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'userLogin']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});




Route::get('/userlogin', [AuthController::class, 'showLogin'])->name('userlogin');
Route::post('/userlogin', [AuthController::class, 'userLogin']);
Route::get('/user.products', function () {
    return view('user.products');
})->middleware('auth');


Route::get('/adminlogin', [AuthController::class, 'showadmin'])->name('adminlogin');
Route::post('/adminlogin', [AuthController::class, 'adminlogin'])->name('adminlogin'); 
Route::get('/admin/dashboard', [AuthController::class, 'admindashboard'])
    ->middleware('auth')
    ->name('admin.dashboard');



Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


Route::get('/dashboard', function () {
    return 'Welcome to Dashboard';
})->middleware('auth');


Route::get('/verify-otp', [AuthController::class, 'showOtpForm'])->name('verify.otp');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);


Route::get('/user.products', [ProductController::class, 'index'])->middleware('auth');


Route::get('/admin/add-to-product', [ProductController::class, 'showAddForm'])->name('admin.add-to-product')->middleware('auth');
Route::post('/admin/add-to-product', [ProductController::class, 'store'])->middleware('auth');
Route::get('/admin/view-product', [ProductController::class, 'adminViewProduct'])->middleware('auth');
Route::get('/admin/view-orders', [ProductController::class, 'adminViewOrders'])->name('admin.view-orders');
Route::get('/admin/update-product', [ProductController::class, 'edit']);
Route::post('/admin/update-product', [ProductController::class, 'update'])->name('admin.update-product');
Route::post('/admin/update-stock', [ProductController::class, 'updateStock'])->name('admin.update-stock');
Route::get('/admin/add-to-product', [ProductController::class, 'showAddForm'])->name('admin.add-to-product');
Route::post('/admin/add-to-product', [ProductController::class, 'store']);
Route::get('/admin/view-product', [ProductController::class, 'adminViewProduct'])->name('admin.view-products');
Route::get('/admin/update-product', [ProductController::class, 'edit'])->name('admin.edit-product');
Route::post('/admin/update-product', [ProductController::class, 'update'])->name('admin.update-product');
Route::get('/admin/delete-product', [ProductController::class, 'deleteProduct'])->name('admin.delete-product');
Route::post('/admin/update-stock', [ProductController::class, 'updateStock'])->name('admin.update-stock');
Route::get('/admin/view-orders', [ProductController::class, 'adminViewOrders'])->name('admin.view-orders');


Route::get('/user/products', [ProductController::class, 'index'])->name('user.products');
Route::get('/logout', [UserAuthController::class, 'logout'])->name('user.logout');
Route::middleware('auth')->group(function () {
    Route::get('/user/profile', [ProfileController::class, 'edit'])->name('user.profile');
    Route::post('/user/profile', [ProfileController::class, 'update'])->name('user.profile.update');
});
Route::get('/cart', [CartController::class, 'index'])->name('user.cart');
Route::middleware(['web', 'auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::get('/add-to-cart', [CartController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart/update', [CartController::class, 'update'])->name('cart.update');
});
Route::get('/add-to-cart', [CartController::class, 'addToCart'])->name('user.cart.add'); 
Route::get('/product/{id}', [\App\Http\Controllers\User\ProductController::class, 'view'])->name('user.product.view');
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/checkout', [UserCheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/place', [UserCheckoutController::class, 'placeOrder'])->name('checkout.place');
});

Route::get('/checkout/{action}/{id}', [UserCheckoutController::class, 'updateCart'])->name('user.cart.action');
Route::middleware(['auth'])->group(function () {
    Route::get('/my-orders', [UserOrderController::class, 'index'])->name('user.orders');
});
Route::get('/payment/success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
Route::post('/razorpay/store-session', [UserCheckoutController::class, 'storeSessionData'])->name('razorpay.store.session');


Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword'])->name('password.update');


// music upload routes
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::resource('uploads', UploadController::class);
    Route::delete('uploads-multiple-delete', [UploadController::class, 'destroyMultiple'])->name('uploads.destroyMultiple');
});


Route::middleware(['web', 'auth'])->prefix('user')->group(function () {
    Route::get('/music', [MusicController::class, 'index'])->name('user.music.index');
    Route::get('/music/saved', [MusicController::class, 'saved'])->name('user.music.saved');
    Route::get('/playlist', [MusicController::class, 'showPlaylist'])->name('user.music.playlist');
    Route::post('playlists/remove-song', [MusicController::class, 'remove'])->name('playlist.remove');
    Route::post('/music/toggle-like', [MusicController::class, 'toggleLike'])->name('music.toggleLike');
    Route::get('/music/liked', [MusicController::class, 'getLikedSongs'])->name('music.liked');
    Route::get('/music/saved/json', [MusicController::class, 'savedJson'])->name('user.music.saved.json');


    Route::get('/playlists', [PlaylistController::class, 'index']);
    Route::post('/playlists', [PlaylistController::class, 'store']);
    Route::delete('/playlists/{playlist}', [PlaylistController::class, 'destroy']);
    Route::post('/playlists/add-song', [PlaylistController::class, 'addSong']);
    Route::resource('playlists', PlaylistController::class);
});


Route::get('user.midwelcomepage', function () {
    return view('user.midwelcomepage');
})->middleware('auth');
