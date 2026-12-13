<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $photos = Photo::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('gallery.index', compact('photos'));
    }

    public function show(Photo $photo)
    {
        abort_unless($photo->user_id === Auth::id(), 403);

        return view('gallery.show', compact('photo'));
    }

    public function destroy(Photo $photo)
    {
        abort_unless($photo->user_id === Auth::id(), 403);

        if (!empty($photo->image_path) && Storage::disk('public')->exists($photo->image_path)) {
            Storage::disk('public')->delete($photo->image_path);
        }

        $photo->delete();

        return redirect()
            ->route('gallery.index')
            ->with('status', 'Foto berhasil dihapus dari galeri.');
    }
}