<?php

use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\NoteController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\DropdownController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group.
|
*/

// Public API routes (for testing)
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
});

// Protected API routes (using session auth for web)
Route::middleware(['web', 'auth'])->group(function () {
    
    // Tickets
    Route::get('/tickets', [TicketController::class, 'index']);
    Route::post('/tickets', [TicketController::class, 'store']);
    Route::get('/tickets/{ticket}', [TicketController::class, 'show']);
    Route::put('/tickets/{ticket}', [TicketController::class, 'update']);
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus']);
    Route::get('/tickets/{ticket}/attachments', [TicketController::class, 'attachments']);
    Route::get('/tickets/{ticket}/timeline', [TicketController::class, 'timeline']);

    // Admin-only ticket routes
    Route::middleware('admin')->group(function () {
        Route::post('/tickets/{ticket}/delegate', [TicketController::class, 'delegate']);
    });

    // Notes
    Route::get('/tickets/{ticket}/notes', [NoteController::class, 'index']);
    Route::post('/tickets/{ticket}/notes', [NoteController::class, 'store']);
    Route::put('/notes/{note}', [NoteController::class, 'update']);
    Route::delete('/notes/{note}', [NoteController::class, 'destroy']);

    // Users
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{user}', [UserController::class, 'show']);
    Route::get('/users/{user}/stats', [UserController::class, 'stats']);
    Route::get('/users/{user}/preferences', [UserController::class, 'preferences']);

    // Admin-only user management routes
    Route::middleware('admin')->group(function () {
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword']);
        Route::put('/users/{user}/preferences', [UserController::class, 'updatePreferences']);
    });

    // Dropdowns (for dynamic forms)
    Route::get('/products', [DropdownController::class, 'products']);
    Route::get('/categories', [DropdownController::class, 'categories']);
    Route::get('/billers', [DropdownController::class, 'billers']);
    Route::get('/transaction-types', [DropdownController::class, 'transactionTypes']);

    // Reporting API (Admin only)
    Route::middleware('admin')->group(function () {
        Route::get('/reporting/kpi', [\App\Http\Controllers\ReportingController::class, 'getKpiMetrics']);
        Route::get('/reporting/trends', [\App\Http\Controllers\ReportingController::class, 'getTicketTrends']);
        Route::get('/reporting/agents', [\App\Http\Controllers\ReportingController::class, 'getAgentPerformance']);
        Route::get('/reporting/issues', [\App\Http\Controllers\ReportingController::class, 'getTopIssues']);
        Route::get('/reporting/status', [\App\Http\Controllers\ReportingController::class, 'getStatusDistribution']);
        Route::get('/reporting/repeat-analysis', [\App\Http\Controllers\ReportingController::class, 'getRepeatTicketAnalysis']);
        Route::get('/reporting/volume-trend', [\App\Http\Controllers\ReportingController::class, 'getVolumeTrend']);
        Route::get('/reporting/insights', [\App\Http\Controllers\ReportingController::class, 'getInsights']);
    });

    // User's own info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
