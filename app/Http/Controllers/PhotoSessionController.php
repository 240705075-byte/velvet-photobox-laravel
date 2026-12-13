<?php

namespace App\Http\Controllers;

use App\Models\PhotoSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PhotoSessionController extends Controller
{
    public function index()
    {
        $photos = PhotoSession::with(['frameTemplate', 'sticker'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('photobox.gallery', compact('photos'));
    }

    public function update(Request $request, PhotoSession $photoSession)
    {
        abort_if($photoSession->user_id !== Auth::id(), 403);

        if ($request->has('toggle_favorite')) {
            $photoSession->update([
                'is_favorite' => !$photoSession->is_favorite,
            ]);
            return back()->with('success', 'Status favorit diperbarui.');
        }

        $request->validate([
            'title' => 'required|string|max:100',
        ]);

        $photoSession->update([
            'title' => $request->title,
        ]);

        return back()->with('success', 'Judul kenangan berhasil diperbarui.');
    }

    public function destroy(PhotoSession $photoSession)
    {
        abort_if($photoSession->user_id !== Auth::id(), 403);

        if (Storage::disk('public')->exists($photoSession->final_image_path)) {
            Storage::disk('public')->delete($photoSession->final_image_path);
        }

        $photoSession->delete();

        return back()->with('success', 'Foto berhasil dihapus dari galeri.');
    }
}