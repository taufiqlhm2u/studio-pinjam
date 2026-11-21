<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\FineController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\Admin\ReturnLoanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Peminjam\ItemController as peminjam;
use App\Http\Controllers\Peminjam\LoanController as LoanPeminjam;
use App\Http\Controllers\Peminjam\ReturnLoanController as ReturnPemminjam;
use App\Http\Controllers\Petugas\ItemController as PetugasItem;
use App\Http\Controllers\Petugas\LoanController as PetugasLoan;
use App\Http\Controllers\Petugas\ReportController;
use App\Http\Controllers\Petugas\ReturnLoanController as PetugasReturn;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function() {
    Route::get('login', [AuthController::class, 'index'])->name('login');
    Route::post('login', [AuthController::class, 'verif'])->name('login.verif');
    });
    
    Route::middleware('auth')->group(function() {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        
        Route::middleware('role:admin')->prefix('admin')->as('admin.')->group(function() {
            Route::resource('user', UserController::class)->only(['index', 'create', 'edit', 'destroy']);
            Route::resource('kategori', CategoryController::class)->only(['index', 'create', 'edit', 'destroy'])->names('category');
            Route::resource('alat', ItemController::class)->only(['index', 'create', 'edit', 'destroy'])->names('item');
            Route::get('peminjaman/{id}/proses', [LoanController::class, 'proses'])->name('loan.proses');
            Route::resource('peminjaman', LoanController::class)->only(['index', 'create', 'edit', 'destroy'])->names('loan');
            Route::resource('pengembalian', ReturnLoanController::class)->only(['index', 'edit', 'destroy'])->names('return');
            Route::resource('setting-denda', FineController::class)->only(['index', 'create', 'edit'])->names('fine');
            Route::get('aktivitas', [ActivityController::class, 'index'])->name('activity');
        });

        Route::middleware('role:petugas')->prefix('petugas')->as('petugas.')->group(function() {
          
            Route::resource('alat', PetugasItem::class)->only(['index'])->names('item');
            Route::get('peminjaman/{id}/proses', [PetugasLoan::class, 'proses'])->name('loan.proses');
            Route::resource('peminjaman', PetugasLoan::class)->only(['index', 'edit',])->names('loan');
            Route::resource('pengembalian', PetugasReturn::class)->only(['index', 'edit'])->names('return');
            Route::get('cetak-laporan', [ReportController::class, 'index'])->name('laporan');
            
        });
        Route::middleware('role:peminjam')->prefix('peminjam')->as('peminjam.')->group(function() {
          
            Route::resource('alat', peminjam::class)->only(['index'])->names('item');
            Route::resource('peminjaman', LoanPeminjam::class)->only(['index', 'create',])->names('loan');
            Route::resource('pengembalian', ReturnPemminjam::class)->only(['index'])->names('return');
    
        });
        
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});
