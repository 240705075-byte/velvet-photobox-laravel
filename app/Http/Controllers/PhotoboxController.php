<?php

namespace App\Http\Controllers;

use App\Models\FrameTemplate;
use App\Models\PhotoSession;
use App\Models\Sticker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoboxController extends Controller
{
    public function index()
    {
        $templates = FrameTemplate::where('is_active', true)->get();
        $stickers = Sticker::all();

        return view('photobox.studio', compact('templates', 'stickers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image_data' => 'required|string',
            'frame_template_id' => 'required|exists:frame_templates,id',
            'sticker_id' => 'nullable|exists:stickers,id',
            'title' => 'nullable|string|max:100',
            'caption_text' => 'nullable|string|max:60',
            'filter_used' => 'required|string|max:50',
        ]);

        $imageData = $request->image_data;
        $imageData = str_replace('data:image/png;base64,', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);
        $fileName = 'photos/' . date('Ymd_His') . '_' . Str::random(8) . '.png';

        Storage::disk('public')->put($fileName, base64_decode($imageData));

        $session = PhotoSession::create([
            'user_id' => Auth::id(),
            'frame_template_id' => $request->frame_template_id,
            'sticker_id' => $request->sticker_id ?: null,
            'title' => $request->title ?: 'Maroon Booth - ' . now()->format('d M Y'),
            'caption_text' => $request->caption_text,
            'filter_used' => $request->filter_used,
            'final_image_path' => $fileName,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Foto berhasil disimpan ke Galeri!',
            'redirect_url' => route('gallery.index'),
            'data' => $session,
        ]);
    }
}