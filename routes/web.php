<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\MemberController; // <--- PASTIKAN INI ADA!

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// CRUD Routes
Route::resource('products', ProductController::class);
Route::resource('category', CategoryController::class);
Route::resource('transaksi', TransaksiController::class);

// INI YANG BIKIN ERROR. Pastikan baris ini ada:
Route::resource('members', MemberController::class); 

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');