<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::put('/profile/theme', [ProfileController::class, 'updateTheme'])->name('profile.theme');

    Route::resource('books', BookController::class);
    Route::resource('members', MemberController::class);
    Route::resource('users', UserController::class)->except(['show']);

    // Async typeahead lookups, kept small and rate-limited.
    Route::middleware('throttle:120,1')->prefix('lookup')->name('lookup.')->group(function () {
        Route::get('/members', [LookupController::class, 'members'])->name('members');
        Route::get('/books', [LookupController::class, 'books'])->name('books');
        Route::get('/staff', [LookupController::class, 'staff'])->name('staff');
    });

    Route::get('/loans/report', [LoanController::class, 'report'])->name('loans.report');
    Route::get('/loans/report/export/csv', [LoanController::class, 'exportCsv'])->name('loans.report.csv');
    Route::get('/loans/report/export/pdf', [LoanController::class, 'exportPdf'])->name('loans.report.pdf');
    Route::resource('loans', LoanController::class);
    Route::put('/loans/{id}/return', [LoanController::class, 'returnBook'])
        ->name('loans.return');

    // Authorization for these is enforced by Gates/Policies inside the controllers.
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::put('/loans/{id}/pay-fine', [LoanController::class, 'payFine'])->name('loans.payFine');
});
