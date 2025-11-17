<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/home', function () {
//     return view('home');
// });
Route::get('/home', [PostController::class, 'index'])->name('home');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard', [PostController::class, 'indexProfile'])->middleware(['auth', 'verified'])->name('dashboard');
Route::post('/searchByName', [PostController::class, 'searchByName'])->name('searchByName');
Route::post('/filterParDate', [PostController::class, 'filterParDate'])->name('filterParDate');
Route::get('/poste-detaille/{id}', [PostController::class, 'show'])->name('poste-detaille');
Route::get('/admin-page', [PostController::class, 'adminPage'])->middleware(['auth', 'verified'])->name('admin-page');
Route::get('generate-pdf/{id}', [PostController::class, 'generatePDF'])->name('generate-pdf');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/add-new-post', [PostController::class, 'store'])->name('add-new-post');

require __DIR__.'/auth.php';
