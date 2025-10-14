<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\IndexController;
use App\Http\Controllers\Frontend\StripeController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\AllUserController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\WishlistsController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('frontend.index');
// });

// frontend
Route::get('/', [IndexController::class, 'Index'])->name('index');

// Login with Google
Route::get('/auth/google', [GoogleController::class, 'googlepage']);;
Route::get('auth/google/callback', [GoogleController::class, 'googlecallback']);;

Route::middleware('auth')->group(function () {
   Route::get('/dashboard', [UserController::class, 'userDashboard'])->name('dashboard');
   Route::post('/user/profile/store', [UserController::class, 'userProfile'])->name('user.profile.store');
   Route::post('/user/password/update', [UserController::class, 'userPasswordUpdate'])->name('user.password.update');
});
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });


// product detail
// category wise product
// subategory wise product
Route::get('product/details/{id}/{slug}', [IndexController::class, 'ProductController']);
Route::get('product/category/{id}/{slug}', [IndexController::class, 'CatWiseProduct']);
Route::get('product/subcategory/{id}/{slug}', [IndexController::class, 'SubCatWiseProduct']);

// shop page
Route::get('/shop', [IndexController::class, 'shopPage'])->name('shop');
// Route::post('/shop/filter',[IndexController::class,'shopFilter'])->name('shop.filter');


// Product View Modal With Ajax

Route::get('/product/view/modal/{id}', [IndexController::class, 'ProductViewAjax'])->name('load-product-modal');
// Add to cart
Route::post('/add/to/cart/{id}', [CartController::class, 'AddToCart'])->name('add-to-cart');

// Get Data from mini Cart
Route::get('/product/mini/cart', [CartController::class, 'AddMiniCart'])->name('get-mini-cart');
Route::get('/minicart/product/remove/{rowId}', [CartController::class, 'RemoveMiniCart'])->name('remove.mini.cart');
/// Add to cart store data For Product Details Page
Route::post('/dcart/data/store/{id}', [CartController::class, 'AddToCartDetails'])->name('pdetail-add-to-cart');

/// Add to Wishlist
Route::post('/add-to-wishlist/{product_id}', [WishlistsController::class, 'AddToWishList'])->name('add-wishlist');


// Cart All Route
Route::controller(CartController::class)->group(function () {
   Route::get('/mycart', 'MyCart')->name('mycart');
   Route::get('/get-cart-product', 'GetCartProduct')->name('get-cart');
   Route::get('/cart-remove/{rowId}', 'CartRemove')->name('cart-remove');

   Route::get('/cart-increment/{rowId}', 'CartIncrement')->name('cart-increment');
   Route::get('/cart-decrement/{rowId}', 'CartDecrement')->name('cart-decrement');
});


/// User All Route
Route::middleware(['auth', 'role:user'])->group(function () {

   // Wishlist All Route
   Route::controller(WishlistsController::class)->group(function () {
      Route::get('/wishlist', 'AllWishlist')->name('wishlist');
      Route::get('/get-wishlist-product', 'GetWishlistProduct')->name('get-wishlist');
      Route::get('/wishlist-remove/{id}', 'WishlistRemove')->name('remove.wishlist');
   });


   /// Frontend Coupon Option
   Route::post('/coupon-apply', [CartController::class, 'CouponApply'])->name('apply-coupon');
   Route::get('/coupon-calculation', [CartController::class, 'CouponCalculation'])->name('coupon-calculation');
   Route::get('/coupon-remove', [CartController::class, 'CouponRemove'])->name('coupon-remove');

   // Checkout Page Route
   Route::get('/checkout', [CheckoutController::class, 'CheckoutCreate'])->name('checkout');
   Route::post('/checkout/store', [CheckoutController::class, 'CheckoutStore'])->name('checkout.store');


   // Stripe All Route
   Route::controller(StripeController::class)->group(function () {
      Route::post('/stripe/order', 'StripeOrder')->name('stripe.order');

      // User Dashboard All Route
      Route::controller(AllUserController::class)->group(function () {
         Route::get('/user/account/page', 'UserAccount')->name('user.account.page');
         Route::get('/user/change/password', 'UserChangePassword')->name('user.change.password');
         Route::get('/user/order/page', 'UserOrderPage')->name('user.order.page');
         Route::get('/user/order_details/{order_id}', 'UserOrderDetails');
         Route::get('/user/invoice_download/{order_id}', 'UserOrderInvoice');

         Route::post('/return/order/{order_id}', 'ReturnOrder')->name('return.order');
         Route::get('/return/order/page', 'ReturnOrderPage')->name('return.order.page');
         // Order Tracking
         Route::get('/user/track/order', 'UserTrackOrder')->name('user.track.order');
         Route::post('/order/tracking', 'OrderTracking')->name('order.tracking');
      });

      // Frontend Blog Post All Route
      Route::controller(ReviewController::class)->group(function () {

         Route::post('/store/review', 'StoreReview')->name('store.review');
      });
   });
}); // end group middleware
// Search All Route
Route::controller(IndexController::class)->group(function () {

   Route::post('/search', 'ProductSearch')->name('product.search');
   Route::post('/search-product', 'SearchProduct');
   Route::post('/search-product-mob', 'SearchProductMob');
});
require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
