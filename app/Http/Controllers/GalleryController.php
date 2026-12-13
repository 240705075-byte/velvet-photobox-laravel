<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GalleryController extends Controller
{
    public function index()
    {
        $photos = Photo::where('user_id', Auth::id())
            ->select([
                'id',
                'user_id',
                'title',
                'caption_text',
                'filter_used',
                'image_path',
                'created_at',
            ])
            ->latest()
            ->paginate(12);

        return view('gallery.index', compact('photos'));
    }

    public function destroy(Photo $photo)
    {
        abort_if($photo->user_id !== Auth::id(), 403);

        $photo->delete();

        return redirect()
            ->route('gallery.index')
            ->with('status', 'Foto berhasil dihapus dari galeri.');
    }
}