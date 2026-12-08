<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

// Semua user yang login (admin dan staf)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('categories', CategoryController::class)->only(['index']);
    Route::resource('items', ItemController::class)->only(['index', 'show']);

    Route::resource('stock-ins', StockInController::class)->only(['index', 'create', 'store']);
    Route::resource('stock-outs', StockOutController::class)->only(['index', 'create', 'store']);

    Route::get('/reports/stock', [ReportController::class, 'stock'])->name('reports.stock');
    Route::get('/reports/stock/csv', [ReportController::class, 'stockCsv'])->name('reports.stock.csv');
});

// Khusus admin
Route::middleware(['auth', AdminOnly::class])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['index', 'show']);
    Route::resource('items', ItemController::class)->except(['index', 'show']);

    Route::resource('stock-ins', StockInController::class)->only(['destroy']);
    Route::resource('stock-outs', StockOutController::class)->only(['destroy']);
});

require __DIR__.'/auth.php';