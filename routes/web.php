<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('books', BookController::class)->except(['show']);
Route::resource('members', MemberController::class)->except(['show']);
Route::resource('loans', LoanController::class)->except(['show']);
Route::patch('loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return');
