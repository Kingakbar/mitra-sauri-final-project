<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\CategoryController;

Route::get('/', [HomeController::class, 'getData'])->name('home');
Route::get('/artikel/{slug}', [HomeController::class, 'detailArtikel'])->name('detail.artikel');

Route::get('/perhotelan', function () {
    return view('pages.perhotelan_page');
})->name('perhotelan');
Route::get('/mitraad', function () {
    return view('pages.login');
})->middleware('guest')->name('login');


Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', function () {
        return view('pages.dashboard');
    })->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('articles', ArticleController::class);
    Route::resource('galleries', GalleryController::class);
});
