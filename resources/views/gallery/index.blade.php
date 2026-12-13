<x-app-layout>
    <div class="min-h-screen bg-[#240105] text-[#FAF6F0] py-8 px-4 sm:px-6 lg:px-8 flex flex-col justify-between">
        <div class="max-w-7xl mx-auto w-full">
            <!-- Header Galeri -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4 border-b border-[#D4AF37]/20 pb-5">
                <div>
                    <span class="text-xs uppercase tracking-[0.25em] text-[#D4AF37] font-semibold">
                        {{ Auth::user()->role === 'admin' ? '👑 Admin Master Archive' : 'Velvet Maroon Archive' }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-serif font-bold text-[#FAF6F0] mt-1">
                        {{ Auth::user()->role === 'admin' ? 'Semua Koleksi Foto & Unduhan' : 'Galeri Foto Saya' }}
                    </h1>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('photobox.index') }}"
                       class="px-5 py-3 rounded-xl text-xs font-extrabold tracking-wider uppercase bg-gradient-to-r from-[#D4AF37] via-[#FFF0B3] to-[#D4AF37] text-[#240105] border border-[#FFF0B3] shadow-lg hover:brightness-110 transition">
                        📸 Kembali ke Studio
                    </a>
                </div>
            </div>

            <!-- Notifikasi Sukses -->
            @if (session('status'))
                <div class="mb-6 rounded-xl bg-emerald-950/80 border border-emerald-500/40 px-4 py-3 text-sm text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            @if ($photos->isEmpty())
                <!-- Tampilan Saat Galeri Masih Kosong -->
                <div class="bg-[#3B0208]/60 border border-[#D4AF37]/25 rounded-3xl p-12 text-center max-w-xl mx-auto my-12">
                    <div class="text-5xl mb-4">🎞️</div>
                    <h2 class="text-xl font-serif font-bold text-[#F3E5AB]">Belum Ada Strip Foto Tersimpan</h2>
                    <p class="text-sm text-[#FAF6F0]/75 mt-2 mb-6">
                        Mulai sesi foto 7 detik di studio lalu klik <strong>Download Langsung</strong> atau <strong>QR Code</strong> agar foto otomatis masuk ke galeri.
                    </p>
                    <a href="{{ route('photobox.index') }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl font-extrabold text-xs uppercase tracking-widest bg-gradient-to-r from-[#D4AF37] via-[#FFF0B3] to-[#D4AF37] text-[#240105] shadow-lg hover:scale-[1.02] transition">
                        <span>📸</span>
                        <span>Buka Studio Sekarang</span>
                    </a>
                </div>
            @else
                <!-- Grid Daftar Foto Strip -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach ($photos as $photo)
                        @php
                            $imageUrl = \Illuminate\Support\Str::startsWith($photo->image_path, ['http://', 'https://', 'data:image/'])
                                ? $photo->image_path
                                : asset('storage/' . $photo->image_path);
                        @endphp

                        <div class="bg-[#3B0208]/75 border border-[#D4AF37]/30 rounded-2xl overflow-hidden shadow-xl flex flex-col justify-between group hover:border-[#D4AF37] transition">
                            <div>
                                <!-- Preview Strip -->
                                <a href="{{ route('gallery.show', $photo) }}"
                                   class="block bg-[#160002] p-4 flex items-center justify-center h-80 overflow-hidden">
                                    <img src="{{ $imageUrl }}"
                                         alt="{{ $photo->title ?? 'Velvet Booth Strip' }}"
                                         class="max-h-full w-auto object-contain rounded shadow-lg group-hover:scale-[1.03] transition-transform duration-300">
                                </a>

                                <!-- Info Foto -->
                                <div class="p-4">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-serif font-bold text-base text-[#F3E5AB] line-clamp-1">
                                            {{ $photo->title ?: 'Velvet Booth Session' }}
                                        </h3>
                                        <span class="shrink-0 text-[10px] uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#240105] text-[#D4AF37] border border-[#D4AF37]/30">
                                            {{ $photo->filter_used ?: 'normal' }}
                                        </span>
                                    </div>

                                    @if ($photo->caption_text)
                                        <p class="text-xs text-[#FAF6F0]/80 mt-1 line-clamp-1">“{{ $photo->caption_text }}”</p>
                                    @endif

                                    <div class="mt-2.5 flex items-center justify-between text-[11px] text-[#F3E5AB]/60">
                                        <span>{{ $photo->created_at?->format('d M Y, H:i') }}</span>
                                        @if (Auth::user()->role === 'admin' && $photo->user)
                                            <span class="text-amber-300 font-medium">👤 {{ $photo->user->name }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="px-4 pb-4 pt-2 flex items-center gap-2 border-t border-[#D4AF37]/15">
                                <a href="{{ $imageUrl }}"
                                   download="VelvetBooth_{{ $photo->id }}.png"
                                   class="flex-1 py-2.5 px-3 rounded-xl text-center text-xs font-extrabold uppercase tracking-wider bg-[#D4AF37] text-[#240105] hover:brightness-110 transition">
                                    ⬇️ Unduh
                                </a>

                                <a href="{{ route('gallery.show', $photo) }}"
                                   class="py-2.5 px-3 rounded-xl text-xs font-semibold border border-[#D4AF37]/40 text-[#F3E5AB] hover:bg-[#4A0404] transition">
                                    Detail
                                </a>

                                <form method="POST" action="{{ route('gallery.destroy', $photo) }}"
                                      onsubmit="return confirm('Hapus strip foto ini dari galeri?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="py-2.5 px-3 rounded-xl text-xs font-semibold border border-rose-500/40 text-rose-300 hover:bg-rose-950 transition"
                                            title="Hapus Foto">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Footer -->
        <footer class="max-w-7xl mx-auto w-full mt-12 pt-6 border-t border-[#D4AF37]/20 text-center">
            <p class="text-xs tracking-wider text-[#F3E5AB]/75">
                &copy; 2026 <span class="text-[#D4AF37] font-semibold">Velvet Maroon Studio</span> • Created by <span class="text-[#FAF6F0] font-semibold">Muhammad Naufal</span>
            </p>
        </footer>
    </div>
</x-app-layout>