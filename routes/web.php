<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\VehicleTypeController;
use App\Http\Controllers\TransactionController;

//use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});
Route::resource('/dashboard', App\Http\Controllers\DashboardController::class);
Route::resource('/location', App\Http\Controllers\LocationController::class);
Route::resource('/vehicle_type', App\Http\Controllers\VehicleTypeController::class);
// also register hyphenated route names expected by views
Route::resource('/vehicle-type', App\Http\Controllers\VehicleTypeController::class);
// Route::resource('users', UserController::class);
Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction.index');

Route::post('/transaction/enter', [TransactionController::class, 'store'])->name('transaction.enter');

Route::post('/transaction/exit', [TransactionController::class, 'exit'])->name('transaction.exit');

Route::get('/transaction/all', [TransactionController::class, 'all'])->name('transaction.all');

Route::get('/transaction/pdf/{id}', [TransactionController::class, 'pdf'])->name('transaction.pdf');

// Simple logout route used by the admin menu
Route::get('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');