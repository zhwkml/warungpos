<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BackupController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);
Route::get('/cashier', [CashierController::class, 'index']);
Route::post('/cart/add/{id}', [CashierController::class, 'addToCart']);
Route::get('/cart', [CashierController::class, 'cart']);
Route::post('/checkout', [CashierController::class, 'checkout']);
Route::resource('expenses', ExpenseController::class);
Route::get('/', [DashboardController::class, 'index']);
Route::get('/cart/remove/{id}',
    [CashierController::class, 'removeCart']);
Route::get('/cart/increase/{id}',
    [CashierController::class, 'increaseQty']);

Route::get('/cart/decrease/{id}',
    [CashierController::class, 'decreaseQty']);
Route::get('/receipt/{id}',
    [CashierController::class, 'receipt']);
Route::get('/reports', [ReportController::class, 'index']);
Route::get('/reports/pdf',
    [ReportController::class, 'pdf']);
Route::get('/backup', [BackupController::class, 'backup']);
Route::get('/transactions',
    [CashierController::class, 'transactions']);
Route::delete(
    '/transactions/{transaction}',
    [CashierController::class, 'destroyTransaction']
);
Route::get(
    '/transactions/detail/{transaction}',
    [CashierController::class, 'showTransaction']
);