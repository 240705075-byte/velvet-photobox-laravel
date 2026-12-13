<x-app-layout>
    @php
        $imageUrl = \Illuminate\Support\Str::startsWith($photo->image_path, ['http://', 'https://', 'data:image/'])
            ? $photo->image_path
            : asset('storage/' . $photo->image_path);
    @endphp

    <div class="min-h-screen bg-[#240105] text-[#FAF6F0] py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="mb-6 flex items-center justify-between">
                <a href="{{ route('gallery.index') }}"
                   class="text-xs uppercase tracking-widest text-[#D4AF37] hover:underline font-semibold">
                    ← Kembali ke Galeri
                </a>
                <span class="text-xs text-[#F3E5AB]/70">{{ $photo->created_at?->format('d F Y • H:i') }}</span>
            </div>

            <div class="bg-[#3B0208]/75 border border-[#D4AF37]/30 rounded-3xl p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-8 items-center shadow-2xl">
                <div class="bg-[#160002] p-4 rounded-2xl border border-[#D4AF37]/20 flex justify-center">
                    <img src="{{ $imageUrl }}"
                         alt="{{ $photo->title ?? 'Velvet Booth Strip' }}"
                         class="max-h-[540px] w-auto rounded shadow-xl">
                </div>

                <div class="space-y-5">
                    <div>
                        <span class="text-xs uppercase tracking-[0.2em] text-[#D4AF37] font-semibold">Velvet Booth Memory</span>
                        <h1 class="text-2xl sm:text-3xl font-serif font-bold text-[#FAF6F0] mt-1">
                            {{ $photo->title ?: 'Velvet Booth Session' }}
                        </h1>
                    </div>

                    @if ($photo->caption_text)
                        <div class="p-4 rounded-xl bg-[#240105]/80 border border-[#D4AF37]/25">
                            <span class="block text-[10px] uppercase tracking-widest text-[#D4AF37] mb-1">Caption Strip</span>
                            <p class="text-sm text-[#F3E5AB]">{{ $photo->caption_text }}</p>
                        </div>
                    @endif

                    <div class="text-xs text-[#FAF6F0]/80 space-y-1.5">
                        <p><strong class="text-[#D4AF37]">Filter:</strong> {{ strtoupper($photo->filter_used ?: 'normal') }}</p>
                        @if ($photo->user)
                            <p><strong class="text-[#D4AF37]">Pengguna:</strong> {{ $photo->user->name }}</p>
                        @endif
                    </div>

                    <div class="pt-3 flex flex-col gap-3">
                        <a href="{{ $imageUrl }}"
                           download="VelvetBooth_{{ $photo->id }}.png"
                           class="w-full py-4 px-5 rounded-2xl text-center font-extrabold text-sm uppercase tracking-wider bg-gradient-to-r from-[#D4AF37] via-[#FFF0B3] to-[#D4AF37] text-[#240105] shadow-lg hover:brightness-110 transition">
                            ⬇️ Download Foto HD
                        </a>

                        <form method="POST" action="{{ route('gallery.destroy', $photo) }}"
                              onsubmit="return confirm('Yakin ingin menghapus foto ini secara permanen?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-wider border border-rose-500/40 text-rose-300 hover:bg-rose-950 transition">
                                🗑️ Hapus Foto
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>