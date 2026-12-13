<x-app-layout>
    <div class="min-h-screen bg-[#FAF6F0] py-8 px-4">
        <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-md border border-stone-200 p-6">
            <h1 class="font-serif text-2xl font-bold text-[#3B0208] mb-5">Edit Template Frame</h1>

            <form action="{{ route('templates.update', $template) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Nama Template</label>
                    <input type="text" name="name" value="{{ $template->name }}" required class="w-full rounded-xl border-stone-300 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Jumlah Strip</label>
                        <select name="strip_count" class="w-full rounded-xl border-stone-300 text-sm">
                            <option value="4" @selected($template->strip_count == '4')>4 Strip</option>
                            <option value="6" @selected($template->strip_count == '6')>6 Strip</option>
                            <option value="8" @selected($template->strip_count == '8')>8 Strip</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Susunan Layout</label>
                        <select name="layout_type" class="w-full rounded-xl border-stone-300 text-sm">
                            <option value="1x4" @selected($template->layout_type == '1x4')>1x4</option>
                            <option value="2x2" @selected($template->layout_type == '2x2')>2x2</option>
                            <option value="2x3" @selected($template->layout_type == '2x3')>2x3</option>
                            <option value="2x4" @selected($template->layout_type == '2x4')>2x4</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Kategori Gaya</label>
                    <select name="category" class="w-full rounded-xl border-stone-300 text-sm">
                        <option value="Luxury Maroon" @selected($template->category == 'Luxury Maroon')>Luxury Maroon</option>
                        <option value="Polos Elegan" @selected($template->category == 'Polos Elegan')>Polos Elegan</option>
                        <option value="Lucu & Cute" @selected($template->category == 'Lucu & Cute')>Lucu & Cute</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Warna Background</label>
                        <input type="color" name="bg_color" value="{{ $template->bg_color }}" class="w-full h-10 rounded-xl border-stone-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Warna Aksen</label>
                        <input type="color" name="border_color" value="{{ $template->border_color }}" class="w-full h-10 rounded-xl border-stone-300">
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1" @checked($template->is_active) class="rounded text-[#4A0404]">
                    <label for="is_active" class="text-sm font-semibold text-stone-700">Aktifkan Template di Studio</label>
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('templates.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-stone-600">Batal</a>
                    <button type="submit" class="px-6 py-2 rounded-xl text-sm font-bold bg-[#4A0404] text-[#F3E5AB]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>