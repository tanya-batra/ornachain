<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductsController;
use App\Http\Controllers\Api\WishlistController;
use Illuminate\Support\Facades\Route;

// API ROUTES
Route::post('/login', [ApiController::class, 'login']);
Route::post('/register', [ApiController::class, 'register']);
Route::post('/user_data', [ApiController::class, 'user_data']);
Route::post('/update', [ApiController::class, 'update']);

Route::get('/get_banner', [ProductsController::class, 'get_banner']);
Route::get('/get_product', [ProductsController::class, 'get_product']);
Route::post('/get_product_details', [ProductsController::class, 'get_product_details']);

Route::post('/wishlistfetch', [WishlistController::class, 'wishlistfetch']);
Route::post('/addwishlist', [WishlistController::class, 'addwishlist']);
Route::post('/removewishlist', [WishlistController::class, 'removewishlist']);

Route::post('addcart', [CartController::class, 'addcart']);
Route::post('removecart', [CartController::class, 'removecart']);
Route::post('updatecartqty', [CartController::class, 'updatecartqty']);
Route::post('cartlist', [CartController::class, 'cartlist']);


Route::post('create-order', [OrderController::class, 'createOrder']);
Route::post('verify-payment', [OrderController::class, 'verifyPayment']);
Route::post('user-orders', [OrderController::class, 'userOrders']);
Route::post('/user-order-count', [OrderController::class, 'userOrderCount']);
Route::post('order-details', [OrderController::class, 'orderDetails']);


Route::post('/user-addresses', [AddressController::class, 'getUserAddresses']);
Route::post('/saveUserAddress', [AddressController::class, 'saveUserAddress']);
Route::post('/deleteAddress', [AddressController::class, 'deleteAddress']);
