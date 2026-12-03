<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuditLogController;


// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Master data: read access
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    Route::get('/suppliers', [SupplierController::class, 'index'])
        ->name('suppliers.index');

    // Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('products', ProductController::class)
            ->except(['index', 'show']);

        Route::resource('categories', CategoryController::class)
            ->except(['index', 'show']);

        Route::resource('suppliers', SupplierController::class)
            ->except(['index', 'show']);
    });

// Staff and Admin can submit transactions
Route::middleware('role:staff,admin')->group(function () {

    // STOCK IN
    Route::get('/stock-in', [StockInController::class, 'index'])
        ->name('stock-in.index');

    Route::get('/stock-in/create', [StockInController::class, 'create'])
        ->name('stock-in.create');

    Route::post('/stock-in', [StockInController::class, 'store'])
        ->name('stock-in.store');


    // STOCK OUT
    Route::get('/stock-out', [StockOutController::class, 'index'])
        ->name('stock-out.index');

    Route::get('/stock-out/create', [StockOutController::class, 'create'])
        ->name('stock-out.create');

    Route::post('/stock-out', [StockOutController::class, 'store'])
        ->name('stock-out.store');

});

    // Supervisor approval
    Route::middleware('role:spv')->group(function () {
        Route::get('/approvals', [ApprovalController::class, 'index'])
            ->name('approvals.index');

        Route::get('/approvals/{transaction}', [ApprovalController::class, 'show'])
            ->name('approvals.show');

        Route::post('/approvals/{transaction}/approve', [ApprovalController::class, 'approve'])
            ->name('approvals.approve');

        Route::post('/approvals/{transaction}/reject', [ApprovalController::class, 'reject'])
            ->name('approvals.reject');
    });

    // Admin and Supervisor
    Route::middleware('role:admin,spv')->group(function () {
        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('audit-logs.index');
    });
});