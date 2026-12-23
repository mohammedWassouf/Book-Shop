<?php

use App\Http\Controllers\authentication\LoginController;
use App\Http\Controllers\authentication\LogoutController;
use App\Http\Controllers\authentication\RegisterController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BalanceTransferController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//




//AUTHENTICATION
Route::prefix('auth')->group(function () {
    Route::post('register', [RegisterController::class, 'register'])->middleware('throttle:5,1');;
    Route::post('login', [LoginController::class, 'login'])->middleware('throttle:5,1');;
    Route::post('logout', [LogoutController::class, 'logout'])->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->group(function () {

    //PROFILE
    Route::prefix('profile')->group(function () {

        Route::get('get', [ProfileController::class, 'show']);
        Route::post('create', [ProfileController::class, 'store']);
        Route::delete('delete', [ProfileController::class, 'destroy']);
        Route::put('update', [ProfileController::class, 'update']);

        Route::get('showAll', [ProfileController::class, 'index']);

        Route::get('checkRole', [ProfileController::class, 'checkRole']);
    });




    //AUTHORS
    Route::prefix('author')->group(function () {
        Route::get('get', [AuthorController::class, 'show']);
        Route::post('create', [AuthorController::class, 'store']);
        Route::delete('delete', [AuthorController::class, 'destroy']);
        Route::put('update', [AuthorController::class, 'update']);
        Route::get('showAll', [AuthorController::class, 'index']);
    });



    //BOOKS
    Route::prefix('book')->group(function () {
        Route::get('get/{book}', [BookController::class, 'show']);
        Route::post('create', [BookController::class, 'store']);
        Route::delete('delete', [BookController::class, 'destroy']);
        Route::put('update', [BookController::class, 'update']);
        Route::get('showAll', [BookController::class, 'index']);
    });

    //Category
    Route::post('create_category', [CategoryController::class, 'store']);
    Route::get('show_all_categories', [CategoryController::class, 'index']);
    Route::delete('delete_category', [CategoryController::class, 'destroy']);
    Route::post('books_by_category', [CategoryController::class, 'books_by_category']);



    //SEARCHING FUNCTION (BOOK NAME / AUTHOR NAME / CATEGORY)
    Route::get('search', [BookController::class, 'search']);


    //Oreders
    Route::post('order', [OrderController::class, 'store']); //Making Oreder
    Route::get('orders', [OrderController::class, 'index']);  // Show All Oreders In Dashborad
    Route::patch('orders/{order}/shipment_status', [OrderController::class, 'updateShipmentStatus']); //To Update Status's Order
    Route::patch('orders/{order}/payment_status', [OrderController::class, 'updatePaymentStatus']); // To Change Payment Status's Order


    Route::get('record', [UserController::class, 'showOrderDetails']);
    // Favorite
    Route::post('books/{book}/favorite', [BookController::class, 'toggleFavorite']);
    Route::get('favorites', [BookController::class, 'getFavorites']);


    //WALLET

    //user
    Route::get('wallet_cash', [UserController::class, 'get_wallet_cash']);
    Route::post('wallet/transfer_request', [BalanceTransferController::class, 'store']);
    Route::post('wallet/my_transfers', [BalanceTransferController::class, 'my_transfers']);
    //admin
    Route::get('admin/transfers', [BalanceTransferController::class, 'index']);
    Route::patch('admin/transfers/{transfer_id}', [BalanceTransferController::class, 'updateStatus']);
});







//TODO   payment
//TODO   accessability (admin and user access)
//TODO   recieved =! returned
//TODO   the rest of CRUD
//!      profile avatar
//?      return date : for the order all ,,,,
//?      return date : put a date limit (a month for example)
//?      returning logic ????
//?      notifications
//
