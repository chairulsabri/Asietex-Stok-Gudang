<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\OpnameController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\RecapController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:10,1');

    Route::get('/lupa-sandi', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/lupa-sandi', [PasswordResetController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/atur-sandi/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/atur-sandi', [PasswordResetController::class, 'update'])->middleware('throttle:10,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    // Barang masuk / keluar: {type} = masuk | keluar
    Route::get('/transaksi/{type}/baru', [MovementController::class, 'create'])
        ->whereIn('type', ['masuk', 'keluar'])->name('movements.create');
    Route::post('/transaksi/{type}', [MovementController::class, 'store'])
        ->whereIn('type', ['masuk', 'keluar'])->name('movements.store');
    Route::get('/riwayat', [MovementController::class, 'index'])->name('movements.index');
    Route::get('/transaksi/{movement}/koreksi', [MovementController::class, 'editCorrection'])->name('movements.correction');
    Route::post('/transaksi/{movement}/koreksi', [MovementController::class, 'storeCorrection'])->name('movements.correction.store');

    Route::get('/opname', [OpnameController::class, 'create'])->name('opname.create');
    Route::post('/opname', [OpnameController::class, 'store'])->name('opname.store');

    Route::get('/rekap', [RecapController::class, 'index'])->name('recap.index');
    Route::get('/rekap/unduh', [RecapController::class, 'export'])->name('recap.export');

    Route::get('/barang/{item}', [ItemController::class, 'show'])->whereNumber('item')->name('items.show');

    Route::middleware('admin')->group(function () {
        Route::get('/barang', [ItemController::class, 'index'])->name('items.index');
        Route::get('/barang/baru', [ItemController::class, 'create'])->name('items.create');
        Route::post('/barang', [ItemController::class, 'store'])->name('items.store');
        Route::get('/barang/{item}/ubah', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/barang/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/barang/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

        // Data master: {type} = kategori | satuan | supplier | tujuan
        Route::prefix('master/{type}')->whereIn('type', MasterDataController::TYPES)->name('master.')->group(function () {
            Route::get('/', [MasterDataController::class, 'index'])->name('index');
            Route::post('/', [MasterDataController::class, 'store'])->name('store');
            Route::put('/{id}', [MasterDataController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('/{id}', [MasterDataController::class, 'destroy'])->whereNumber('id')->name('destroy');
        });

        Route::get('/petugas', [UserController::class, 'index'])->name('users.index');
        Route::get('/petugas/baru', [UserController::class, 'create'])->name('users.create');
        Route::post('/petugas', [UserController::class, 'store'])->name('users.store');
        Route::get('/petugas/{user}/ubah', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/petugas/{user}', [UserController::class, 'update'])->name('users.update');
    });
});
