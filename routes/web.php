<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AuthController;

// 🟢 Baş sahypa: göni login sahypasyna gönükdirýär
Route::get('/', [AuthController::class, 'showLogin'])->name('welcome');

// 🟢 Login POST işleýär
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// 🟢 Menu sahypasy (login dogry girilende geçýär)
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

// 🟢 Kategoriýa boýunça görkezmek
Route::get('/category/{id}', [MenuController::class, 'show'])->name('category.show');

// 🟢 Gözleg sahypasy
Route::get('/search', [MenuController::class, 'search'])->name('menu.search');

// 🟢 Like funksiýasy
Route::post('/menu/{id}/like', [MenuController::class, 'like'])->name('menu.like');

// 🟢 Menu item detallary
Route::get('/menu/item/{id}', [MenuController::class, 'detail'])->name('menu.detail');

// 🟢 Logout (isleseň goşup bolar)
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



// Baş sahypa login sahypasyna gönükdirýär
Route::get('/', [AuthController::class, 'showLogin'])->name('welcome');

// Login POST işleýär
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Menu / baş sahypa (login dogry girilende geçýär)
Route::get('/home', function() {
    return view('home'); // resources/views/home.blade.php
})->name('home');

// Logout (isleseň goşup bolar)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware(['web'])->group(function () {
    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/category/{id}', [MenuController::class, 'show'])->name('category.show');
    Route::get('/search', [MenuController::class, 'search'])->name('menu.search');
    Route::post('/menu/{id}/like', [MenuController::class, 'like'])->name('menu.like');
    Route::get('/menu/item/{id}', [MenuController::class, 'detail'])->name('menu.detail');
});
