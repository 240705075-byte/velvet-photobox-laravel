@php
    $studioUrl = \Illuminate\Support\Facades\Route::has('photobox.studio')
        ? route('photobox.studio')
        : (\Illuminate\Support\Facades\Route::has('photobox.index')
            ? route('photobox.index')
            : (\Illuminate\Support\Facades\Route::has('studio')
                ? route('studio')
                : url('/photobox')));
@endphp

<x-app-layout>
    <div class="min-h-screen bg-[#240105] text-[#FAF6F0] py-8 px-4 sm:px-6 lg:px-8 flex flex-col justify-between">
        <div class="max-w-7xl mx-auto w-full">
            <!-- Header Galeri -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4 border-b border-[#D4AF37]/20 pb-5">
                <div>
                    <span class="text-xs uppercase tracking-[0.25em] text-[#D4AF37] font-semibold">Velvet Maroon Studio</span>
                    <h1 class="text-2xl sm:text-3xl font-serif font-bold text-[#FAF6F0] mt-1">Galeri Foto Saya</h1>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ $studioUrl }}"
                       class="px-4 py-2.5 rounded-xl text-xs font-semibold tracking-wider uppercase bg-[#D4AF37] text-[#240105] hover:brightness-110 transition">
                        + Kembali ke Studio
                    </a>
                </div>
            </div>

            @if (session('status'))
                <div class="mb-6 rounded-xl border border-emerald-400/40 bg-emerald-950/60 px-4 py-3 text-xs sm:text-sm text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            @if ($photos->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach ($photos as $photo)
                        <div class="bg-[#3B0208]/75 border border-[#D4AF37]/25 rounded-2xl p-4 flex flex-col justify-between shadow-xl">
                            <div>
                                <div class="w-full h-72 bg-[#160002] rounded-xl overflow-hidden border border-[#D4AF37]/20 flex items-center justify-center">
                                    <img src="{{ $photo->image_path }}"
                                         alt="{{ $photo->title ?? 'Velvet Booth Photo' }}"
                                         loading="lazy"
                                         decoding="async"
                                         class="w-full h-full object-contain">
                                </div>

                                <div class="mt-3">
                                    <h2 class="font-serif font-bold text-base text-[#FAF6F0] truncate">
                                        {{ $photo->title ?: 'Velvet Booth Session' }}
                                    </h2>
                                    @if ($photo->caption_text)
                                        <p class="text-xs text-[#F3E5AB]/80 mt-0.5 truncate">
                                            {{ $photo->caption_text }}
                                        </p>
                                    @endif
                                    <p class="text-[11px] text-[#FAF6F0]/55 mt-1.5">
                                        {{ $photo->created_at?->format('d M Y, H:i') }} • Filter: {{ $photo->filter_used ?: 'none' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-t border-[#D4AF37]/15 flex items-center justify-between gap-2">
                                <a href="{{ $photo->image_path }}"
                                   download="VelvetBooth_{{ $photo->id }}.jpg"
                                   class="flex-1 text-center py-2 px-3 rounded-xl text-xs font-bold uppercase tracking-wider bg-[#D4AF37] text-[#240105] hover:brightness-110 transition">
                                    Unduh
                                </a>

                                @if (\Illuminate\Support\Facades\Route::has('gallery.destroy'))
                                    <form method="POST" action="{{ route('gallery.destroy', $photo) }}"
                                          onsubmit="return confirm('Hapus foto ini dari galeri?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="py-2 px-3 rounded-xl text-xs font-bold uppercase tracking-wider border border-rose-400/40 text-rose-200 hover:bg-rose-900/60 transition">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($photos->hasPages())
                    <div class="mt-8">
                        {{ $photos->links() }}
                    </div>
                @endif
            @else
                <div class="bg-[#3B0208]/60 border border-[#D4AF37]/25 rounded-2xl p-10 text-center">
                    <p class="font-serif text-xl text-[#F3E5AB]">Belum ada foto di galeri.</p>
                    <p class="text-xs text-[#FAF6F0]/70 mt-2">Mulai sesi foto di studio lalu tekan tombol Download Langsung atau QR Code.</p>
                    <a href="{{ $studioUrl }}"
                       class="inline-block mt-5 px-5 py-3 rounded-xl text-xs font-extrabold uppercase tracking-wider bg-[#D4AF37] text-[#240105] hover:brightness-110 transition">
                        Buka Studio Photobox
                    </a>
                </div>
            @endif
        </div>

        <footer class="max-w-7xl mx-auto w-full mt-12 pt-6 border-t border-[#D4AF37]/20 text-center">
            <p class="text-xs tracking-wider text-[#F3E5AB]/75">
                &copy; 2026 <span class="text-[#D4AF37] font-semibold">Velvet Maroon Studio</span> • Created by <span class="text-[#FAF6F0] font-semibold">Muhammad Naufal</span>
            </p>
        </footer>
    </div>
</x-app-layout>