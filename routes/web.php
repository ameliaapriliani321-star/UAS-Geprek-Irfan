<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Karyawan Pelayanan/Kasir (A-02): UC-01, UC-04, UC-05, UC-06, UC-07
    Route::middleware(RoleMiddleware::class . ':kasir')->group(function () {
        Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/buat', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/pesanan/{order}/periksa', [OrderController::class, 'check'])->name('orders.check');

        Route::get('/stok', [StockController::class, 'index'])->name('stock.index');
        Route::get('/stok/buat', [StockController::class, 'create'])->name('stock.create');
        Route::post('/stok', [StockController::class, 'store'])->name('stock.store');

        Route::get('/kas', [CashController::class, 'index'])->name('cash.index');
        Route::get('/kas/buat', [CashController::class, 'create'])->name('cash.create');
        Route::post('/kas', [CashController::class, 'store'])->name('cash.store');
    });

    // Karyawan Dapur (A-03): UC-02, UC-03
    Route::middleware(RoleMiddleware::class . ':dapur')->group(function () {
        Route::get('/dapur', [KitchenController::class, 'index'])->name('kitchen.index');
        Route::post('/dapur/{order}/selesai', [KitchenController::class, 'complete'])->name('kitchen.complete');
    });

    // Pemilik (A-01): UC-08, UC-09 + kelola menu
    Route::middleware(RoleMiddleware::class . ':pemilik')->group(function () {
        Route::get('/laporan/rekap', [ReportController::class, 'rekap'])->name('reports.rekap');
        Route::get('/laporan/selisih', [ReportController::class, 'selisih'])->name('reports.selisih');

        Route::get('/menu', [MenuController::class, 'index'])->name('menus.index');
        Route::post('/menu', [MenuController::class, 'store'])->name('menus.store');
        Route::put('/menu/{menu}', [MenuController::class, 'update'])->name('menus.update');
        Route::delete('/menu/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');
    });
});
