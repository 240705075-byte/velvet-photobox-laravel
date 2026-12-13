<?php

namespace App\Http\Controllers;

use App\Models\FrameTemplate;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PhotoboxController extends Controller
{
    public function index()
    {
        $templates = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('frame_templates')) {
                $templates = FrameTemplate::where('is_active', true)->latest()->get();
            }
        } catch (\Throwable $e) {
            $templates = collect();
        }

        return view('photobox.studio', compact('templates'));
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
            'source_action' => ['nullable', 'string', 'max:40'],
        ]);

        try {
            $imageRaw = $validated['image_data'];
            $mimeType = 'image/jpeg';

            if (preg_match('/^data:(image\/[a-zA-Z0-9.+-]+);base64,/', $imageRaw, $matches)) {
                $mimeType = $matches[1];
                $rawBase64 = substr($imageRaw, strlen($matches[0]));
            } else {
                $rawBase64 = $imageRaw;
            }

            $binaryImage = base64_decode($rawBase64, true);
            if ($binaryImage === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data gambar tidak valid.',
                ], 422);
            }

            $imageDataUri = Str::startsWith($imageRaw, 'data:image/')
                ? $imageRaw
                : 'data:' . $mimeType . ';base64,' . $rawBase64;

            $currentUser = Auth::user();
            if (!$currentUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi login tidak ditemukan.',
                ], 401);
            }

            $frameTemplateId = null;
            if (!empty($validated['frame_template_id']) && \Illuminate\Support\Facades\Schema::hasTable('frame_templates')) {
                $exists = FrameTemplate::where('id', $validated['frame_template_id'])->exists();
                if ($exists) {
                    $frameTemplateId = $validated['frame_template_id'];
                }
            }

            $actionLabel = ($validated['source_action'] ?? '') === 'qr' ? 'QR' : 'Download';
            $baseTitle = !empty($validated['title']) ? $validated['title'] : 'Velvet Booth Session';

            // 1. Simpan ke galeri user yang sedang login
            $photo = Photo::create([
                'user_id' => $currentUser->id,
                'frame_template_id' => $frameTemplateId,
                'sticker_id' => null,
                'title' => $baseTitle,
                'caption_text' => $validated['caption_text'] ?? null,
                'filter_used' => $validated['filter_used'] ?? 'none',
                'image_path' => $imageDataUri,
            ]);

            // 2. Salin otomatis ke galeri akun admin (admin@photobox.com atau role admin)
            $adminUser = User::where('email', 'admin@photobox.com')
                ->where('id', '!=', $currentUser->id)
                ->first()
                ?? User::where('role', 'admin')
                    ->where('id', '!=', $currentUser->id)
                    ->first();

            if ($adminUser) {
                Photo::create([
                    'user_id' => $adminUser->id,
                    'frame_template_id' => $frameTemplateId,
                    'sticker_id' => null,
                    'title' => $baseTitle . ' • ' . $currentUser->name . ' (' . $actionLabel . ')',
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
        } catch (\Throwable $e) {
            Log::error('Photobox store error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan ke database: ' . $e->getMessage(),
            ], 500);
        }
    }
}