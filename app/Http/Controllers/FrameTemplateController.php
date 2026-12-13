<?php

namespace App\Http\Controllers;

use App\Models\FrameTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FrameTemplateController extends Controller
{
    private function checkAdmin()
    {
        abort_if(Auth::user()->role !== 'admin', 403, 'Akses khusus Admin Studio.');
    }

    public function index()
    {
        $this->checkAdmin();
        $templates = FrameTemplate::latest()->get();
        return view('admin.templates.index', compact('templates'));
    }

    public function create()
    {
        $this->checkAdmin();
        return view('admin.templates.create');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'strip_count' => 'required|in:4,6,8',
            'layout_type' => 'required|in:1x4,2x2,2x3,2x4',
            'category' => 'required|in:Polos Elegan,Luxury Maroon,Lucu & Cute',
            'bg_color' => 'required|string|max:20',
            'border_color' => 'required|string|max:20',
            'frame_overlay' => 'nullable|image|mimes:png|max:2048',
        ]);

        if ($request->hasFile('frame_overlay')) {
            $validated['frame_overlay_path'] = $request->file('frame_overlay')->store('frames', 'public');
        }

        FrameTemplate::create($validated);

        return redirect()->route('templates.index')->with('success', 'Template frame baru berhasil ditambahkan!');
    }

    public function edit(FrameTemplate $template)
    {
        $this->checkAdmin();
        return view('admin.templates.edit', compact('template'));
    }

    public function update(Request $request, FrameTemplate $template)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'strip_count' => 'required|in:4,6,8',
            'layout_type' => 'required|in:1x4,2x2,2x3,2x4',
            'category' => 'required|in:Polos Elegan,Luxury Maroon,Lucu & Cute',
            'bg_color' => 'required|string|max:20',
            'border_color' => 'required|string|max:20',
            'frame_overlay' => 'nullable|image|mimes:png|max:2048',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('frame_overlay')) {
            if ($template->frame_overlay_path) {
                Storage::disk('public')->delete($template->frame_overlay_path);
            }
            $validated['frame_overlay_path'] = $request->file('frame_overlay')->store('frames', 'public');
        }

        $template->update($validated);

        return redirect()->route('templates.index')->with('success', 'Template berhasil diperbarui!');
    }

    public function destroy(FrameTemplate $template)
    {
        $this->checkAdmin();

        if ($template->frame_overlay_path) {
            Storage::disk('public')->delete($template->frame_overlay_path);
        }

        $template->delete();

        return redirect()->route('templates.index')->with('success', 'Template berhasil dihapus.');
    }
}