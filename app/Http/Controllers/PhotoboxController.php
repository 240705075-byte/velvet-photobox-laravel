<?php

namespace App\Http\Controllers;

use App\Models\FrameTemplate;
use App\Models\Photo;
use App\Models\Sticker;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PhotoboxController extends Controller
{
    public function index()
    {
        $templates = FrameTemplate::where('is_active', true)->latest()->get();$stickers = Sticker::latest()->get();

        return view('photobox.studio', compact('templates', 'stickers'));
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'image_data' => ['required', 'string'],
            'frame_template_id' => ['nullable'],
            'sticker_id' => ['nullable'],
            'title' => ['nullable', 'string', 'max:120'],
            'caption_text' => ['nullable', 'string', 'max:100'],
            'filter_used' => ['nullable', 'string', 'max:50'],
            'source_action' => ['nullable', 'string', 'max:40'],
        ]);

        $rawBase64 = preg_replace('/^data:image\/\w+;base64,/', '',$validated['image_data']);
        $binaryImage = base64_decode($rawBase64, true);

        if ($binaryImage === false) {
            return response()->json([
                'success' => false,
                'message' => 'Data gambar tidak valid.',
            ], 422);
        }

        $imageDataUri = Str::startsWith($validated['image_data'], 'data:image/')
            ? $validated['image_data']
            : 'data:image/png;base64,' . $rawBase64;

        $currentUser = Auth::user();$actionLabel = ($validated['source_action'] ?? '') === 'qr' ? 'QR Download' : 'Direct Download';$baseTitle = !empty($validated['title']) ?$validated['title'] : 'Velvet Booth Session';

        $photo = Photo::create([
            'user_id' => $currentUser->id,
            'frame_template_id' => $validated['frame_template_id'] ?? null,
            'sticker_id' => $validated['sticker_id'] ?? null,
            'title' => $baseTitle,
            'caption_text' => $validated['caption_text'] ?? null,
            'filter_used' => $validated['filter_used'] ?? 'none',
            'image_path' => $imageDataUri,
        ]);

        $adminUser = User::where('email', 'admin@photobox.com')
            ->where('id', '!=', $currentUser->id)
            ->first()
            ?? User::where('role', 'admin')
                ->where('id', '!=', $currentUser->id)
                ->first();

        if ($adminUser) {
            Photo::create([
                'user_id' => $adminUser->id,
                'frame_template_id' => $validated['frame_template_id'] ?? null,
                'sticker_id' => $validated['sticker_id'] ?? null,
                'title' => $baseTitle . ' • ' . $currentUser->name . ' (' .$actionLabel . ')',
                'caption_text' => $validated['caption_text'] ?? null,
                'filter_used' => $validated['filter_used'] ?? 'none',
                'image_path' => $imageDataUri,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Foto berhasil tersimpan ke galeri.',
            'photo_id' => $photo->id,
            'redirect_url' => route('gallery.index'),
        ]);
    }
}