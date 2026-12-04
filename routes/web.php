<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('books.index');
    });
    Route::middleware(['admin'])->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
    });
});
Route::resource('members', MemberController::class);
Route::resource('loans', LoanController::class);
Route::resource('books', BookController::class);
Route::resource('categories', CategoryController::class)->except(['show']);
Route::resource('loans', LoanController::class);
Route::resource('members', MemberController::class);
Route::put('loans/{id}/return', [LoanController::class, 'return'])->name('loans.return');
Route::get('/members', [MemberController::class, 'index'])->name('members.index');
Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::get('/info', function () {
        return 'Admin Info Page';
    });
});