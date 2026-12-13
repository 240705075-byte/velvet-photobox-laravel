<?php

use App\Http\Controllers\FrameTemplateController;
use App\Http\Controllers\PhotoboxController;
use App\Http\Controllers\PhotoSessionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // Studio Photobox Utama
    Route::get('/dashboard', [PhotoboxController::class, 'index'])->name('dashboard');
    Route::post('/photobox/save', [PhotoboxController::class, 'store'])->name('photobox.store');

    // Galeri Hasil Foto User (CRUD)
    Route::get('/gallery', [PhotoSessionController::class, 'index'])->name('gallery.index');
    Route::patch('/gallery/{photoSession}', [PhotoSessionController::class, 'update'])->name('gallery.update');
    Route::delete('/gallery/{photoSession}', [PhotoSessionController::class, 'destroy'])->name('gallery.destroy');

    // Kelola Template Khusus Admin (CRUD)
    Route::resource('templates', FrameTemplateController::class)->except(['show']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';