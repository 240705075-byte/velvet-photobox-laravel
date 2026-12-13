<x-app-layout>
    <div class="min-h-screen bg-[#FAF6F0] py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="font-serif text-3xl font-bold text-[#3B0208]">Galeri Kenangan Saya</h1>
                    <p class="text-sm text-stone-600">Koleksi hasil photostrip yang telah tersimpan di akun Anda.</p>
                </div>
                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl font-bold text-sm bg-[#4A0404] text-[#F3E5AB] border border-[#D4AF37] hover:bg-[#5C0A14] shadow">
                    + Buat Photostrip Baru
                </a>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if($photos->isEmpty())
                <div class="bg-white rounded-2xl p-12 text-center border border-stone-200 shadow-sm">
                    <span class="text-5xl">🎞️</span>
                    <h3 class="mt-3 font-serif text-xl font-bold text-[#3B0208]">Belum Ada Foto Tersimpan</h3>
                    <p class="text-sm text-stone-500 mt-1 mb-5">Mulai sesi foto pertamamu di Velvet Maroon Studio!</p>
                    <a href="{{ route('dashboard') }}" class="px-6 py-2.5 rounded-xl font-bold text-sm bg-[#4A0404] text-[#F3E5AB]">
                        Buka Studio Sekarang
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($photos as $photo)
                        <div class="bg-white rounded-2xl shadow-md border border-[#4A0404]/15 overflow-hidden flex flex-col justify-between">
                            <!-- Preview Gambar -->
                            <div class="bg-stone-100 p-4 flex justify-center relative">
                                <img src="{{ asset('storage/' . $photo->final_image_path) }}" alt="{{ $photo->title }}" class="max-h-96 w-auto rounded shadow-lg">

                                <!-- Tombol Favorit -->
                                <form action="{{ route('gallery.update', $photo) }}" method="POST" class="absolute top-3 right-3">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="toggle_favorite" value="1">
                                    <button type="submit" class="w-9 h-9 rounded-full bg-white/90 shadow flex items-center justify-center text-lg hover:scale-110 transition">
                                        {{ $photo->is_favorite ? '❤️' : '🤍' }}
                                    </button>
                                </form>
                            </div>

                            <!-- Detail & Edit Judul -->
                            <div class="p-5 space-y-3">
                                <div class="flex items-center justify-between text-xs text-stone-500">
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#4A0404]/10 text-[#4A0404] font-semibold">
                                        {{ $photo->frameTemplate->name ?? 'Custom Frame' }}
                                    </span>
                                    <span>Filter: <strong>{{ ucfirst($photo->filter_used) }}</strong></span>
                                </div>

                                <!-- Form Update Judul (CRUD Update) -->
                                <form action="{{ route('gallery.update', $photo) }}" method="POST" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="title" value="{{ $photo->title }}"
                                           class="w-full rounded-lg border-stone-300 text-sm font-semibold text-stone-800 focus:border-[#4A0404]">
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-stone-800 text-white text-xs font-semibold hover:bg-black">
                                        Ubah
                                    </button>
                                </form>

                                <div class="pt-3 border-t border-stone-100 flex items-center justify-between gap-2">
                                    <a href="{{ asset('storage/' . $photo->final_image_path) }}" download="{{ $photo->title }}.png"
                                       class="flex-1 text-center py-2 rounded-xl text-xs font-bold bg-[#FAF6F0] text-[#3B0208] border border-[#4A0404] hover:bg-[#4A0404] hover:text-[#F3E5AB] transition">
                                        ⬇️ Unduh
                                    </a>

                                    <form action="{{ route('gallery.destroy', $photo) }}" method="POST" onsubmit="return confirm('Hapus foto ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="py-2 px-3 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-600 hover:text-white transition">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>