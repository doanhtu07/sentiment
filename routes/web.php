<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\CheckAdmin;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\AdminController;

require __DIR__.'/auth.php';
// Route::impersonate();

// Public routes
Route::view('/about', 'pages.about')->name('pages.about');
Route::view('/terms', 'pages.terms')->name('pages.terms');
Route::view('/privacy', 'pages.privacy')->name('pages.privacy');

Route::view('/', 'pages.home')->name('home');
Route::get('/dashboard', [DashboardController::class, 'show'])->name('dashboard');
Route::get('/dashboard/critical', [DashboardController::class, 'critical'])->name('dashboard.critical');
Route::get('/dashboard/api', [DashboardController::class, 'api'])->name('dashboard.api');

Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('/admin')->middleware(CheckAdmin::class)->group(function () {
    // Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});
