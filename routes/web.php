<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Staff;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');

    // Breeze profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Librarians and admins: issue / return books
Route::middleware(['auth', 'role:admin,librarian'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('loans', [Staff\LoanController::class, 'index'])->name('loans.index');
    Route::post('loans', [Staff\LoanController::class, 'store'])->name('loans.store');
    Route::patch('books/{book}/return', [Staff\LoanController::class, 'return'])->name('loans.return');
});

// Admin only: books, branches, users, transfer log
// Admins and librarians: view and add books, view transfers
Route::middleware(['auth', 'role:admin,librarian'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('books', Admin\BookController::class)->only(['index', 'create', 'store']);
    Route::get('transfers', [Admin\TransferController::class, 'index'])->name('transfers.index');
});

// Admin only: edit/delete books, branches, users
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('books', Admin\BookController::class)->only(['edit', 'update', 'destroy']);
    Route::resource('branches', Admin\BranchController::class)->only(['index', 'store', 'update']);
    Route::resource('users', Admin\UserController::class)->only(['index', 'update']);
});

require __DIR__.'/auth.php';
