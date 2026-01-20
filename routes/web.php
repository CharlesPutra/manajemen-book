<?php

use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\AdminDashboard;
use App\Http\Controllers\AnggotaBookController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth','role:admin')->prefix('admin')->name('admin.')->group(function() {
       Route::get('/dashboard', [AdminDashboard::class,'index'])->name('dashboard');
    Route::resource('/books',AdminBookController::class);
});

Route::middleware('auth','role:anggota')->prefix('anggota')->name('anggota.')->group(function() {
    Route::get('/dashboard',[AnggotaBookController::class,'dashboard'])->name('dashboard');
    Route::get('/show/{id}',[AnggotaBookController::class,'show'])->name('show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
