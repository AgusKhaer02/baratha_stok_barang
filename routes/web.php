<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:admin,operator')->group(function () {
        Route::resource('barang', BarangController::class)->except(['create', 'show']);
        Route::resource('transaksi', TransaksiController::class)->only(['index', 'store', 'destroy']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);

        Route::controller(BarangController::class)->prefix('trash/barang')->name('barang.')->group(function () {
            Route::get('/', 'trash')->name('trash');
            Route::post('/{id}/restore', 'restore')->name('restore');
            Route::delete('/{id}/force-delete', 'forceDelete')->name('forceDelete');
        });

        Route::controller(TransaksiController::class)->prefix('trash/transaksi')->name('transaksi.')->group(function () {
            Route::get('/', 'trash')->name('trash');
            Route::post('/{id}/restore', 'restore')->name('restore');
            Route::delete('/{id}/force-delete', 'forceDelete')->name('forceDelete');
        });
    });
});
