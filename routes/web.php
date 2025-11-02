<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeskprintController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\OperatorA3Controller;
use App\Http\Controllers\OperatorLargeFormatController;
use App\Http\Controllers\FinishingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SpvController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    // Routes untuk Deskprint
    Route::middleware('role:Deskprint')->group(function () {
        Route::get('/deskprint', [DeskprintController::class, 'index']);
        Route::post('/deskprint/create', [DeskprintController::class, 'create']);
        Route::post('/deskprint/edit/{id}', [DeskprintController::class, 'edit']);
    });

    // Routes untuk Cashier
    Route::middleware('role:Cashier')->group(function () {
        Route::get('/cashier', [CashierController::class, 'index']);
        Route::post('/cashier/update/{id}', [CashierController::class, 'update']);
    });

    // Routes untuk Operator A3
    Route::middleware('role:Operator A3')->group(function () {
        Route::get('/operator-a3', [OperatorA3Controller::class, 'index']);
        Route::post('/operator-a3/update/{id}', [OperatorA3Controller::class, 'update']);
    });

    // Routes untuk Operator Large Format
    Route::middleware('role:Operator Large Format')->group(function () {
        Route::get('/operator-large-format', [OperatorLargeFormatController::class, 'index']);
        Route::post('/operator-large-format/update/{id}', [OperatorLargeFormatController::class, 'update']);
    });

    // Routes untuk Finishing
    Route::middleware('role:Finishing')->group(function () {
        Route::get('/finishing', [FinishingController::class, 'index']);
        Route::post('/finishing/update/{id}', [FinishingController::class, 'update']);
    });

    // Routes untuk Dashboard (CS, Cashier, SPV) - Tambah name('dashboard')
    Route::middleware('role:CS|Cashier|SPV')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');  // Tambah ini!
        Route::post('/dashboard/update-status/{id}', [DashboardController::class, 'updateStatus']);
    });

    // Routes untuk SPV
    Route::middleware('role:SPV')->group(function () {
        Route::get('/manage-users', [SpvController::class, 'index']);
        Route::post('/create-user', [SpvController::class, 'createUser']);
        Route::post('/reset-password/{id}', [SpvController::class, 'resetPassword']);
    });
});

require __DIR__.'/auth.php';  // Untuk Breeze routes (login, register, dll.)