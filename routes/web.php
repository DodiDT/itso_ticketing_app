<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MasterDataController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group.
|
*/

// Guest routes (only for non-authenticated users)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('ratelimit:login');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tickets
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/export', [TicketController::class, 'export'])->name('tickets.export');
    Route::get('/tickets/my', [TicketController::class, 'myTickets'])->name('tickets.my');
    Route::get('/tickets/my/export', [TicketController::class, 'exportMyTickets'])->name('tickets.my.export');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store')->middleware('ratelimit:tickets');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::get('/tickets/{ticket}/edit', [TicketController::class, 'edit'])->name('tickets.edit');
    Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
    Route::post('/tickets/{ticket}/notes', [TicketController::class, 'storeNote'])->name('tickets.notes.store');

    // Users (Admin only)
    Route::middleware('admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        
        // Reporting Dashboard (Admin only)
        Route::get('/reporting', [\App\Http\Controllers\ReportingController::class, 'index'])->name('reporting.index');

        // Master Data (Admin only)
        Route::get('/master-data', [MasterDataController::class, 'index'])->name('master-data.index');
        Route::get('/master-data/products', [MasterDataController::class, 'products'])->name('master-data.products');
        Route::get('/master-data/categories', [MasterDataController::class, 'categories'])->name('master-data.categories');
        Route::get('/master-data/billers', [MasterDataController::class, 'billers'])->name('master-data.billers');
        Route::get('/master-data/transaction-types', [MasterDataController::class, 'transactionTypes'])->name('master-data.transaction-types');

        // Master Data Actions
        Route::post('/master-data/products', [MasterDataController::class, 'storeProduct'])->middleware('ratelimit:master-data');
        Route::put('/master-data/products/{product}', [MasterDataController::class, 'updateProduct'])->middleware('ratelimit:master-data');
        Route::delete('/master-data/products/{product}', [MasterDataController::class, 'deleteProduct'])->middleware('ratelimit:master-data');

        Route::post('/master-data/categories', [MasterDataController::class, 'storeCategory'])->middleware('ratelimit:master-data');
        Route::put('/master-data/categories/{category}', [MasterDataController::class, 'updateCategory'])->middleware('ratelimit:master-data');
        Route::delete('/master-data/categories/{category}', [MasterDataController::class, 'deleteCategory'])->middleware('ratelimit:master-data');

        Route::post('/master-data/billers', [MasterDataController::class, 'storeBiller'])->middleware('ratelimit:master-data');
        Route::put('/master-data/billers/{biller}', [MasterDataController::class, 'updateBiller'])->middleware('ratelimit:master-data');
        Route::delete('/master-data/billers/{biller}', [MasterDataController::class, 'deleteBiller'])->middleware('ratelimit:master-data');

        Route::post('/master-data/transaction-types', [MasterDataController::class, 'storeTransactionType'])->middleware('ratelimit:master-data');
        Route::put('/master-data/transaction-types/{transactionType}', [MasterDataController::class, 'updateTransactionType'])->middleware('ratelimit:master-data');
        Route::delete('/master-data/transaction-types/{transactionType}', [MasterDataController::class, 'deleteTransactionType'])->middleware('ratelimit:master-data');
    });

    // Profile
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.update')->middleware('ratelimit:profile');

    // Default redirect
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });
});
