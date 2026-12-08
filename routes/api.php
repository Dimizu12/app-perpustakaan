<?php

use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\LoanController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\StatsController;
use Illuminate\Support\Facades\Route;

// Public: exchange credentials for a Sanctum token (rate-limited against brute force)
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Every other endpoint requires a Bearer token
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/{id}', [BookController::class, 'show']);
    Route::post('/books', [BookController::class, 'store']);
    Route::put('/books/{id}', [BookController::class, 'update']);
    Route::delete('/books/{id}', [BookController::class, 'destroy']);

    Route::get('/members', [MemberController::class, 'index']);
    Route::get('/members/{id}', [MemberController::class, 'show']);

    Route::get('/loans', [LoanController::class, 'index']);
    Route::post('/loans', [LoanController::class, 'store']);
    Route::put('/loans/{id}/return', [LoanController::class, 'returnBook']);

    Route::get('/stats', [StatsController::class, 'index']);

    Route::get('/analytics/monthly-loans', [AnalyticsController::class, 'monthlyLoans']);
    Route::get('/analytics/top-books', [AnalyticsController::class, 'topBooks']);
    Route::get('/analytics/loans-by-status', [AnalyticsController::class, 'loansByStatus']);
    Route::get('/analytics/loans-by-category', [AnalyticsController::class, 'loansByCategory']);
});
