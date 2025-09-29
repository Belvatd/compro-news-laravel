<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NewsController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes untuk Admin saja
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::patch('/admin/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.updateRole');
});

// Routes untuk Editor dan Admin (News Management)
Route::middleware(['auth', 'editor.or.admin'])->group(function () {
    Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/news', [NewsController::class, 'store'])->name('news.store');
    Route::get('/news/manage', [NewsController::class, 'manage'])->name('news.manage');
    Route::get('/news/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
    Route::patch('/news/{news}', [NewsController::class, 'update'])->name('news.update');
    Route::patch('/news/{news}/status', [NewsController::class, 'updateStatus'])->name('news.updateStatus');
});

// Hanya admin yang bisa hapus berita
Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/news/{news}', [NewsController::class, 'destroy'])->name('news.destroy');
});

// Routes untuk news yang bisa diakses publik
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');

// Routes untuk like (hanya user yang login)
Route::middleware(['auth'])->group(function () {
    Route::post('/news/{news}/like', [NewsController::class, 'like'])->name('news.like');
    Route::delete('/news/{news}/unlike', [NewsController::class, 'unlike'])->name('news.unlike');
});

require __DIR__ . '/auth.php';
