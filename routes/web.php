<?php

use App\Http\Controllers\FrameTemplateController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PhotoboxController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

// Halaman Awal: Langsung arahkan ke Studio jika sudah login, atau ke halaman Login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('photobox.index')
        : redirect()->route('login');
});

// Dashboard alias ke Studio Photobox
Route::get('/dashboard', function () {
    return redirect()->route('photobox.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grup Route yang Membutuhkan Login (Studio, Galeri, Admin Template, & Profil)
Route::middleware('auth')->group(function () {
    // Studio Photobox Utama
    Route::get('/studio', [PhotoboxController::class, 'index'])->name('photobox.index');
    Route::post('/studio/store', [PhotoboxController::class, 'store'])->name('photobox.store');

    // Galeri Hasil Foto User
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::get('/gallery/{photo}', [GalleryController::class, 'show'])->name('gallery.show');
    Route::delete('/gallery/{photo}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

    // Kelola Template Frame (Khusus Admin)
    Route::resource('templates', FrameTemplateController::class);

    // Profil Akun Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =========================================================================
// FITUR QR CODE DOWNLOAD (Publik agar HP mana pun bisa langsung download)
// =========================================================================
Route::post('/photobox/qr-upload', function (Request $request) {
    $request->validate([
        'image_data' => 'required|string',
    ]);

    $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $request->image_data);
    $binaryData = base64_decode($imageData);

    if ($binaryData === false) {
        return response()->json(['success' => false, 'message' => 'Format gambar tidak valid.'], 422);
    }

    $fileName = 'qr-strips/' . Str::random(16) . '.png';
    Storage::disk('public')->put($fileName, $binaryData);

    return response()->json([
        'success' => true,
        'download_url' => url('/photobox/qr-download/' . basename($fileName)),
    ]);
})->name('photobox.qr.upload');

Route::get('/photobox/qr-download/{filename}', function ($filename) {
    $safeName = basename($filename);
    $path = 'qr-strips/' . $safeName;

    abort_unless(Storage::disk('public')->exists($path), 404);

    return Storage::disk('public')->download($path, 'VelvetBooth_' . time() . '.png');
})->name('photobox.qr.download');

require __DIR__ . '/auth.php';