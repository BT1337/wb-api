<?php

use App\Http\Controllers\Api\IncomeController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\StockController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/import-sales', [SaleController::class, 'importSales']);
Route::get('/import-orders', [OrderController::class, 'importOrders']);
Route::get('/import-stocks', [StockController::class, 'importStocks']);
Route::get('/import-incomes', [IncomeController::class, 'importIncomes']);
