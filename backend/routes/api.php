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
use App\Http\Controllers\ReportController;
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

        Route::get('showAll', [ProfileController::class, 'index'])->middleware('role:admin,main_admin');;

        Route::get('checkRole', [ProfileController::class, 'checkRole'])->middleware('role:admin,main_admin');;
    });




    //AUTHORS
    Route::prefix('author')->middleware('role:admin,main_admin,user')->group(function () {
        Route::get('get', [AuthorController::class, 'show']);
        Route::post('create', [AuthorController::class, 'store']);
        Route::delete('delete', [AuthorController::class, 'destroy']);
        Route::put('update', [AuthorController::class, 'update']);
        Route::get('showAll', [AuthorController::class, 'index']);
    });



    //BOOKS
    Route::prefix('book')->group(function () {
        Route::get('get/{book}', [BookController::class, 'show'])->middleware('role:admin,main_admin,user');
        Route::post('create', [BookController::class, 'store'])->middleware('role:admin,main_admin');
        Route::delete('delete/{book}', [BookController::class, 'destroy'])->middleware('role:admin,main_admin');
        Route::patch('update/{book}', [BookController::class, 'update'])->middleware('role:admin,main_admin');
        Route::get('showAll', [BookController::class, 'index'])->middleware('role:admin,main_admin,user');
    });

    //Category
    Route::post('create_category', [CategoryController::class, 'store'])->middleware('role:admin,main_admin');
    Route::get('show_all_categories', [CategoryController::class, 'index'])->middleware('role:admin,main_admin,user');
    Route::delete('delete_category', [CategoryController::class, 'destroy'])->middleware('role:admin,main_admin');
    Route::post('books_by_category', [CategoryController::class, 'books_by_category'])->middleware('role:admin,main_admin,user');



    //SEARCHING FUNCTION (BOOK NAME / AUTHOR NAME / CATEGORY)
    Route::get('search', [BookController::class, 'search'])->middleware('role:admin,main_admin,user');


    //Oreders
    Route::post('order', [OrderController::class, 'store'])->middleware('role:user'); //Making Oreder
    Route::get('orders', [OrderController::class, 'index'])->middleware('role:admin,main_admin');  // Show All Oreders In Dashborad
    Route::patch('orders/{order}/shipment_status', [OrderController::class, 'updateShipmentStatus'])->middleware('role:admin,main_admin'); //To Update Status's Order
    Route::patch('orders/{order}/payment_status', [OrderController::class, 'updatePaymentStatus'])->middleware('role:admin,main_admin'); // To Change Payment Status's Order


    Route::get('record', [UserController::class, 'showOrderDetails'])->middleware('role:user');
    // Favorite
    Route::post('books/{book}/favorite', [BookController::class, 'toggleFavorite'])->middleware('role:user');
    Route::get('favorites', [BookController::class, 'getFavorites'])->middleware('role:user');


    //WALLET

    //user
    Route::get('wallet_cash', [UserController::class, 'get_wallet_cash'])->middleware('role:user');
    Route::post('wallet/transfer_request', [BalanceTransferController::class, 'store'])->middleware('role:user');
    Route::post('wallet/my_transfers', [BalanceTransferController::class, 'my_transfers'])->middleware('role:user');
    //admin
    Route::get('admin/transfers', [BalanceTransferController::class, 'index'])->middleware('role:admin,main_admin');
    Route::patch('admin/transfers/{transfer_id}', [BalanceTransferController::class, 'updateStatus'])->middleware('role:admin,main_admin');

    //creatAdmin
    Route::post('admin/create',[RegisterController::class, 'createAdmin'])->middleware('role:main_admin');  // create admin from The main admin

    //Reports
    Route::get('reports/orders', [ReportController::class, 'ordersReport'])->middleware('role:admin,main_admin');
    Route::get('reports/books', [ReportController::class, 'borrowedBooksReport'])->middleware('role:admin,main_admin');
});





//TODO   the rest of CRUD
//TODO   OTP
//TODO   make admins ==> Doneeeeeeee

//!      capitial and small letters in books , authors .....
//!      trim
//!      lock for update for the whole app

//?      return date : put a date limit (a month for example)
//?      returning logic ????
//?      notifications
//
