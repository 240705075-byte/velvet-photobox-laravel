<?php

namespace App\Http\Controllers;

use App\Models\FrameTemplate;
use App\Models\Photo;
use App\Models\Sticker;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoboxController extends Controller
{
    public function index()
    {
        $templates = FrameTemplate::where('is_active', true)->latest()->get();
        $stickers = Sticker::latest()->get();

        return view('photobox.studio', compact('templates', 'stickers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image_data' => ['required', 'string'],
            'frame_template_id' => ['nullable'],
            'sticker_id' => ['nullable'],
            'title' => ['nullable', 'string', 'max:120'],
            'caption_text' => ['nullable', 'string', 'max:100'],
            'filter_used' => ['nullable', 'string', 'max:50'],
        ]);

        $rawBase64 = preg_replace('/^data:image\/\w+;base64,/', '', $validated['image_data']);
        $binaryImage = base64_decode($rawBase64, true);

        if ($binaryImage === false) {
            return response()->json([
                'success' => false,
                'message' => 'Data gambar tidak valid.',
            ], 422);
        }

        $fileName = 'photos/velvet_' . now()->format('Ymd_His') . '_' . Str::random(10) . '.png';
        Storage::disk('public')->put($fileName, $binaryImage);

        $currentUser = Auth::user();
        $title = !empty($validated['title']) ? $validated['title'] : 'Velvet Booth Session';

        $photo = Photo::create([
            'user_id' => $currentUser->id,
            'frame_template_id' => $validated['frame_template_id'] ?? null,
            'sticker_id' => $validated['sticker_id'] ?? null,
            'title' => $title,
            'caption_text' => $validated['caption_text'] ?? null,
            'filter_used' => $validated['filter_used'] ?? 'none',
            'image_path' => $fileName,
        ]);

        // Jika yang memotret bukan admin, salin juga catatan foto ke akun admin
        if ($currentUser->role !== 'admin') {
            $adminUser = User::where('role', 'admin')
                ->where('id', '!=', $currentUser->id)
                ->first();

            if ($adminUser) {
                $adminFileName = 'photos/velvet_admin_' . now()->format('Ymd_His') . '_' . Str::random(10) . '.png';
                Storage::disk('public')->put($adminFileName, $binaryImage);

                Photo::create([
                    'user_id' => $adminUser->id,
                    'frame_template_id' => $validated['frame_template_id'] ?? null,
                    'sticker_id' => $validated['sticker_id'] ?? null,
                    'title' => $title . ' (Dari: ' . $currentUser->name . ')',
                    'caption_text' => $validated['caption_text'] ?? null,
                    'filter_used' => $validated['filter_used'] ?? 'none',
                    'image_path' => $adminFileName,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Foto berhasil disimpan ke galeri.',
            'photo_id' => $photo->id,
            'redirect_url' => route('gallery.index'),
        ]);
    }
}