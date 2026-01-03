<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ProductMovementController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\GarantiaController;
use App\Http\Controllers\ExpenseController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


Route::prefix('productos')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('products.index');
    Route::get('/crear', [ProductController::class, 'create'])->name('products.create');
    Route::post('/guardar', [ProductController::class, 'store'])->name('products.store');
});

Route::prefix('clientes')->group(function () {
    Route::get('/', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/crear', [ClientController::class, 'create'])->name('clients.create');
    Route::post('/guardar', [ClientController::class, 'store'])->name('clients.store');
});

Route::prefix('ventas')->group(function () {
    Route::get('/ventas', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/crear', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/guardar', [SaleController::class, 'store'])->name('sales.store');
});

Route::prefix('movimientos')->group(function () {
    Route::get('/', [ProductMovementController::class, 'index'])->name('movements.index');
    Route::post('/guardar', [ProductMovementController::class, 'store'])->name('movements.store');
});

Route::prefix('reparaciones')->group(function () {
    Route::get('/', [RepairController::class, 'index'])->name('repairs.index');
    Route::post('/guardar', [RepairController::class, 'store'])->name('repairs.store');
});

Route::get('/garantias', [GarantiaController::class, 'index'])
    ->name('garantias.index');

Route::prefix('gastos')->group(function () {
    Route::get('/', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/guardar', [ExpenseController::class, 'store'])->name('expenses.store');
});
