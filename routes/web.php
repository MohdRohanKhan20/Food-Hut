<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
Route::get('/', [UserController::class, 'index'])->name('admin.dashboard');
Route::post('/addtocart', [UserController::class, 'addToCart'])->middleware('auth')->name('addtocart');
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [UserController::class, 'home'])->name('dashboard');
    Route::post('/addtocart', [UserController::class, 'addToCart'])->name('addtocart');
    Route::get('/foodcart', [UserController::class, 'foodCart'])->name('food.cart');
    Route::get('/foodcart{id}', [UserController::class, 'removeCart'])->name('delete.cart');
    Route::post('/confirm_order}', [UserController::class, 'confirmOrderCart'])->name('cart.confirm');
    Route::get('/my-orders', [UserController::class, 'myOrders'])->name('customer.orders');


});
Route::get('/addfood',[AdminController::class,'addFood'])->middleware('auth','admin')->name('admin.addfood');
Route::post('/addfood',[AdminController::class,'postAddFood'])->middleware('auth','admin')->name('admin.postaddfood');
Route::get('/showfood',[AdminController::class,'showFood'])->middleware('auth','admin')->name('admin.showFood');
Route::get('/deletefood/{id}',[AdminController::class,'deleteFood'])->middleware('auth','admin')->name('admin.deletefood');
Route::get('/updatefood/{id}', [AdminController::class, 'updateFood'])->name('admin.updatefood');
Route::get('/vieworder', [AdminController::class, 'viewOrders'])->name('admin.vieworders');
Route::get('/order/deliver/{id}', [AdminController::class, 'deliverOrder'])->name('admin.order.deliver');
Route::get('/order/cancel/{id}', [AdminController::class, 'cancelOrder'])->name('admin.order.cancel');
Route::post('/book-table', [AdminController::class, 'bookTableStore'])->name('book.table');

Route::get('/view-bookings', [AdminController::class, 'viewBookings'])->name('admin.viewbookings');

Route::get('/cancel-booking/{id}', [AdminController::class, 'cancelBooking'])->name('admin.cancelbooking');
