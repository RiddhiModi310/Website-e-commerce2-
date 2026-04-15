<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\ProductdetailController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController; 
use App\Http\Controllers\vendor\VendorOrderController; 
use App\Http\Controllers\AdminRootController;
use App\Http\Controllers\admin\AdminCategoryController;
use App\Http\Controllers\admin\AdminBannerController;
use App\Http\Controllers\vendor\ProductController;
use App\Http\Controllers\AuthController;



use App\Http\Middleware\VendorMiddleware;

Route::get('/',[HomeController::class,'index']);

Route::get('Category/{category}', [CategoryController::class, 'detail'])->name('category');

Route::get('Sub-Category/{category}/{sub_category}', [SubcategoryController::class, 'detail'])->name('category.sub_category');

Route::get('Sub-Category/{category}/{sub_category}/{product_detail}', [ProductdetailController::class, 'detail'])->name('product_detail');

Route::get('/cart-list/{slug}', [CartController::class, 'list']);

Route::get('/checkout/{slug}', [CheckoutController::class, 'checkout']);

Route::get('register', [UserController::class, 'register']);

Route::get('register1', [UserController::class, 'register1']);

Route::get('login', [UserController::class, 'login']);

Route::get('login1', [UserController::class, 'login1']);


//User Dashboard Routes Start Here:
//Route::get('user/', [UserController::class, 'index']);

Route::get('/user', [UserController::class, 'index'])->name('user.dashboard');

Route::get('user/order-history/{slug}', [UserController::class, 'history']);

Route::get('user/detail/{order_id}', [UserController::class, 'detail'])->name('user.detail');

Route::get('user/settings/{slug}', [UserController::class, 'settings']);
Route::post('user/settings/update', [UserController::class, 'updateSettings'])->name('user.settings.update');


//Vendor Dashboard Route Start

Route::get('vendor/signup', [VendorController::class, 'signup']);
Route::post('vendor/signup', [VendorController::class, 'register']);

Route::prefix('vendor')->middleware([VendorMiddleware::class])->group(function () {
  Route::get('/orders', [VendorOrderController::class, 'index'])
        ->name('vendor.orders');
});





Route::get('vendor/login', [VendorController::class, 'login']);
Route::post('vendor/login', [VendorController::class, 'login_create']);

Route::get('vendor/logout', [VendorController::class, 'logout']);

Route::get('vendor/forget', [VendorController::class, 'forget']);

Route::get('vendor/', [VendorController::class, 'index'])->middleware(VendorMiddleware::class);

Route::get('vendor/add-product', [ProductController::class, 'addproduct']);
Route::post('vendor/add-product', [ProductController::class, 'createproduct']);

Route::get('vendor/view-product', [ProductController::class, 'viewproduct']);

Route::get('vendor/edit-product/{p_id}', [ProductController::class, 'editproduct']);
Route::put('vendor/edit-product/{p_id}', [ProductController::class, 'updateproduct']);

Route::delete('vendor/delete-product/{p_id}', [ProductController::class, 'deleteproduct']);

//Route::get('vendor/orders', [VendorController::class, 'orders']);

Route::get('vendor/order-detail/{id}', [VendorController::class, 'orderdetail']);

Route::get('vendor/users', [VendorController::class, 'users']);

Route::get('vendor/profile', [VendorController::class, 'profile']);
Route::put('vendor/profile', [VendorController::class, 'updateprofile']);

Route::get('vendor/order/{id}/processing',[VendorController::class,'processing'])->name('order.processing');

Route::get('vendor/order/{id}/ontheway',[VendorController::class,'ontheway'])->name('order.ontheway');

Route::get('vendor/order/{id}/delivered',[VendorController::class,'delivered'])->name('order.delivered');

// Admin Dashboard Start Here

Route::get('admin/login', [AdminRootController::class, 'login']);

Route::get('admin/', [AdminRootController::class, 'index']);

Route::get('admin/order-detail/{slug}', [AdminRootController::class, 'orderdetail'])->name('admin.order.detail');

Route::get('admin/add-category', [AdminCategoryController::class, 'addcategory']);
Route::post('admin/add-category', [AdminCategoryController::class, 'createcategory']);

Route::get('admin/view-category', [AdminCategoryController::class, 'viewcategory']);


Route::get('admin/edit-category/{c_id}', [AdminCategoryController::class, 'editcategory']);
Route::put('admin/edit-category/{c_id}', [AdminCategoryController::class, 'updatecategory']);

Route::delete('admin/delete-category/{c_id}', [AdminCategoryController::class, 'deletecategory']);

Route::get('admin/users', [AdminRootController::class, 'users']);

Route::get('admin/vendors', [AdminRootController::class, 'vendors']);
Route::get('admin/vendors/{id}/verified', [VendorController::class, 'verify'])->name('vendor.verify');
Route::get('admin/vendors/{id}/unverified', [VendorController::class, 'unverify'])->name('vendor.unverify');

Route::get('admin/orders', [AdminRootController::class, 'orders']);

Route::get('admin/add-banner', [AdminBannerController::class, 'addbanner']);
Route::post('admin/add-banner', [AdminBannerController::class, 'createbanner']);

Route::get('admin/view-banner', [AdminBannerController::class, 'viewbanner']);

Route::delete('admin/delete-banner/{b_id}', [AdminBannerController::class, 'deletebanner']);
//<!--Route::get('admin/products', [AdminController::class, 'products']);-->

//For otp generation

Route::post('/submit-phone-billing', [UserController::class, 'submitPhoneAndBilling'])->name('submit.phone.billing');

Route::post('/verify-otp',  [UserController::class, 'verifyOtp'])->name('verify.otp');

Route::post('/place-order',  [CheckoutController::class, 'placeOrder'])->name('place.order');

Route::post('/checkout',  [CheckoutController::class, 'checkout'])->name('checkout');

Route::post('/verify-login-otp', [UserController::class, 'AuthenticationVerifyOtp'])
    ->name('authentication.verify.otp');
    
Route::post('/check-phone', [UserController::class, 'checkPhone'])->name('check.phone');