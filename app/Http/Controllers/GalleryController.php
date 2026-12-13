<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $photos = ($user && $user->role === 'admin')
            ? Photo::with('user')->latest()->get()
            : Photo::where('user_id', $user->id)->latest()->get();

        return view('gallery.index', compact('photos'));
    }

    public function show(Photo $photo)
    {
        $user = Auth::user();
        abort_unless($user && ($user->role === 'admin' || $photo->user_id === $user->id), 403);

        return view('gallery.show', compact('photo'));
    }

    public function destroy(Photo $photo)
    {
        $user = Auth::user();
        abort_unless($user && ($user->role === 'admin' || $photo->user_id === $user->id), 403);

        if (!empty($photo->image_path) && Storage::disk('public')->exists($photo->image_path)) {
            Storage::disk('public')->delete($photo->image_path);
        }

        $photo->delete();

        return redirect()
            ->route('gallery.index')
            ->with('status', 'Foto berhasil dihapus dari galeri.');
    }
}