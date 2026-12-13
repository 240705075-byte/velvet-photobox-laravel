<x-app-layout>
    <div class="min-h-screen bg-[#FAF6F0] py-8 px-4">
        <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-md border border-stone-200 p-6">
            <h1 class="font-serif text-2xl font-bold text-[#3B0208] mb-5">Tambah Template Frame Baru</h1>

            <form action="{{ route('templates.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Nama Template</label>
                    <input type="text" name="name" required placeholder="Contoh: Burgundy Gold Luxury" class="w-full rounded-xl border-stone-300 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Jumlah Strip</label>
                        <select name="strip_count" class="w-full rounded-xl border-stone-300 text-sm">
                            <option value="4">4 Strip</option>
                            <option value="6">6 Strip</option>
                            <option value="8">8 Strip</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Susunan Layout</label>
                        <select name="layout_type" class="w-full rounded-xl border-stone-300 text-sm">
                            <option value="1x4">1x4 (Vertikal Memanjang 4)</option>
                            <option value="2x2">2x2 (Grid Kotak 4)</option>
                            <option value="2x3">2x3 (Grid 6 Strip)</option>
                            <option value="2x4">2x4 (Grid 8 Strip)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Kategori Gaya</label>
                    <select name="category" class="w-full rounded-xl border-stone-300 text-sm">
                        <option value="Luxury Maroon">Luxury Maroon</option>
                        <option value="Polos Elegan">Polos Elegan</option>
                        <option value="Lucu & Cute">Lucu & Cute</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Warna Background Frame</label>
                        <input type="color" name="bg_color" value="#4A0404" class="w-full h-10 rounded-xl border-stone-300">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Warna Aksen / Garis</label>
                        <input type="color" name="border_color" value="#D4AF37" class="w-full h-10 rounded-xl border-stone-300">
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('templates.index') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-stone-600">Batal</a>
                    <button type="submit" class="px-6 py-2 rounded-xl text-sm font-bold bg-[#4A0404] text-[#F3E5AB]">Simpan Template</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>