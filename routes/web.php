<?php

use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MenuController::class, 'index'])->name('index');

Route::view('dashboard', 'dashboard')
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Route::get('/dashboard', [MenuController::class, 'dashboard'])->name('dashboard');

// Route untuk CRUD
Route::resource('menus', MenuController::class);

Route::get('/menus/{$id}', function () {return view('menus.show');});

Route::get('/menus/postingresep', function () {return view('menus.create');});
Route::post('/menus/postingresep', [MenuController::class, 'menus.store']);

Route::get('/menus/{id}/edit', [MenuController::class, 'edit'])->name('menus.edit');
Route::put('/menus/{id}', [MenuController::class, 'update'])->name('menus.update');
Route::post('/menus/update/{id}', [MenuController::class, 'update'])->name('menus.update');

Route::post('/menus/delete/{id}', [MenuController::class, 'destroy'])->name('menus.destroy');



// Membuat Admin
Route::get('/make-admin', [MenuController::class,'makeAdmin']);

require __DIR__.'/auth.php';