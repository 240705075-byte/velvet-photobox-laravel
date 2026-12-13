<x-app-layout>
    <!-- Library QRCode.js via CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <div class="min-h-screen bg-[#240105] text-[#FAF6F0] py-8 px-4 sm:px-6 lg:px-8 flex flex-col justify-between">
        <div class="max-w-7xl mx-auto w-full">
            <!-- Header Studio -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4 border-b border-[#D4AF37]/20 pb-5">
                <div>
                    <span class="text-xs uppercase tracking-[0.25em] text-[#D4AF37] font-semibold">Velvet Maroon Studio</span>
                    <h1 class="text-2xl sm:text-3xl font-serif font-bold text-[#FAF6F0] mt-1">Private Luxury Photobox</h1>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('gallery.index') }}"
                       class="px-4 py-2.5 rounded-xl text-xs font-semibold tracking-wider uppercase border border-[#D4AF37]/40 text-[#F3E5AB] hover:bg-[#D4AF37] hover:text-[#240105] transition">
                        Lihat Galeri Saya
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- KOLOM KIRI: KAMERA, TOMBOL BESAR MENCOLOK, & KONTROL (7 Kolom) -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Kotak Kamera dengan Rasio Tetap 4:3 Anti-Gepeng -->
                    <div class="relative w-full aspect-[4/3] bg-[#160002] rounded-2xl overflow-hidden border-2 border-[#D4AF37]/50 shadow-2xl">
                        <video id="webcam" autoplay playsinline muted
                               class="w-full h-full object-cover transform -scale-x-100 transition-all duration-200"></video>

                        <canvas id="fx-live-canvas"
                                class="hidden absolute inset-0 w-full h-full object-cover z-10 pointer-events-none"></canvas>

                        <!-- Overlay Hitungan Mundur 7 Detik -->
                        <div id="countdown-overlay"
                             class="hidden absolute inset-0 bg-black/55 backdrop-blur-[2px] flex flex-col items-center justify-center z-30">
                            <span id="countdown-number"
                                  class="text-8xl sm:text-9xl font-serif font-bold text-[#D4AF37] drop-shadow-lg animate-pulse">7</span>
                            <span id="shot-indicator"
                                  class="mt-3 text-xs sm:text-sm uppercase tracking-[0.2em] text-[#FAF6F0] bg-[#4A0404]/90 px-5 py-2 rounded-full border border-[#D4AF37]/50">
                                Pose 1 dari 4
                            </span>
                        </div>

                        <!-- Flash Putih Saat Jepret -->
                        <div id="camera-flash"
                             class="pointer-events-none fixed inset-0 bg-white opacity-0 transition-opacity duration-150 z-50"></div>

                        <!-- Badge Status Kamera -->
                        <div class="absolute top-3 left-3 z-20 flex items-center gap-2 bg-[#240105]/85 backdrop-blur-md px-3 py-1.5 rounded-full border border-[#D4AF37]/30">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            <span class="text-[11px] font-medium tracking-wide text-[#F3E5AB]" id="camera-status">Kamera Aktif</span>
                        </div>

                        <!-- Kontrol Kamera Pojok Kanan Atas: Mirror & Switch Kamera -->
                        <div class="absolute top-3 right-3 z-20 flex items-center gap-2">
                            <button type="button" id="btn-toggle-mirror"
                                    class="bg-[#D4AF37] text-[#240105] font-semibold text-xs px-3 py-1.5 rounded-full border border-[#D4AF37] shadow transition">
                                🪞 Mirror: ON
                            </button>
                            <button type="button" id="btn-switch-camera"
                                    class="bg-[#240105]/85 hover:bg-[#4A0404] text-[#F3E5AB] text-xs px-3 py-1.5 rounded-full border border-[#D4AF37]/30 backdrop-blur-md transition">
                                🔄 Balik Kamera
                            </button>
                        </div>
                    </div>

                    <!-- DUA TOMBOL AKSI SUPER BESAR & MENCOLOK TEPAT DI BAWAH KAMERA -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <button type="button" id="btn-start-capture"
                                class="py-5 px-6 rounded-2xl font-extrabold text-sm sm:text-base uppercase tracking-wider bg-gradient-to-r from-[#D4AF37] via-[#FFF0B3] to-[#D4AF37] text-[#240105] border-2 border-[#FFF0B3] shadow-[0_0_25px_rgba(212,175,55,0.45)] hover:shadow-[0_0_35px_rgba(212,175,55,0.75)] hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-3">
                            <span class="text-2xl">📸</span>
                            <span>Mulai Sesi (7 Detik)</span>
                        </button>

                        <button type="button" id="btn-upload-gallery"
                                class="py-5 px-6 rounded-2xl font-extrabold text-sm sm:text-base uppercase tracking-wider bg-gradient-to-r from-[#6B0F1A] via-[#8E1626] to-[#6B0F1A] text-[#FAF6F0] border-2 border-[#D4AF37] shadow-[0_0_20px_rgba(142,22,38,0.55)] hover:brightness-110 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-3">
                            <span class="text-2xl">🖼️</span>
                            <span>Pilih Foto dari Galeri</span>
                        </button>
                        <input type="file" id="gallery-file-input" accept="image/*" multiple class="hidden">
                    </div>

                    <div id="reset-bar" class="hidden">
                        <button type="button" id="btn-reset-photos"
                                class="w-full py-3 px-4 rounded-xl font-bold text-xs uppercase tracking-wider border border-[#D4AF37]/50 bg-[#3B0208] text-[#F3E5AB] hover:bg-[#6B0F1A] transition">
                            ↺ Reset / Hapus Semua Jepretan
                        </button>
                    </div>

                    <!-- Pilihan 14 Filter Glowing, Kulit Mulus & Aesthetic Tone -->
                    <div class="bg-[#3B0208]/75 border border-[#D4AF37]/25 rounded-2xl p-4">
                        <div class="flex items-center justify-between mb-3">
                            <label class="block text-xs uppercase tracking-widest text-[#D4AF37] font-semibold">
                                1. Pilih Filter Glowing, Kulit Mulus & Lensa
                            </label>
                            <span class="text-[11px] text-[#F3E5AB]/70">14 Filter Beauty</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2" id="filter-buttons">
                            <button type="button" data-filter="none"
                                    class="filter-btn active py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37] bg-[#D4AF37] text-[#240105] transition">
                                Normal
                            </button>
                            <button type="button" data-filter="flawless"
                                    class="filter-btn py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/70 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                ✨ Kulit Mulus
                            </button>
                            <button type="button" data-filter="glowing"
                                    class="filter-btn py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/70 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                🌟 Radiant Glow
                            </button>
                            <button type="button" data-filter="glassskin"
                                    class="filter-btn py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/70 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                🍑 Peach Glass Skin
                            </button>
                            <button type="button" data-filter="bright"
                                    class="filter-btn py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/70 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                ☀️ Bright Studio
                            </button>
                            <button type="button" data-filter="natural"
                                    class="filter-btn py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/70 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                🌿 Natural Fresh
                            </button>
                            <button type="button" data-filter="fisheye"
                                    class="filter-btn py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/70 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                🔮 Kaca Cembung
                            </button>
                            <button type="button" data-filter="champagne"
                                    class="filter-btn py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/70 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                🥂 Champagne Glow
                            </button>
                            <button type="button" data-filter="vintage"
                                    class="filter-btn py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/70 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                🎞️ Velvet Warm
                            </button>
                            <button type="button" data-filter="rose"
                                    class="filter-btn py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/70 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                🌸 Rosé Blush
                            </button>
                            <button type="button" data-filter="sunset"
                                    class="filter-btn py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/70 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                🌅 Golden Sunset
                            </button>
                            <button type="button" data-filter="cool"
                                    class="filter-btn py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/70 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                ❄️ Cyber Cool
                            </button>
                            <button type="button" data-filter="retro90"
                                    class="filter-btn py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/70 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                📼 Retro 90s
                            </button>
                            <button type="button" data-filter="bw"
                                    class="filter-btn py-2.5 px-2.5 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/70 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                🖤 Classic Noir
                            </button>
                        </div>
                    </div>

                    <!-- Pilihan Jumlah Strip, Warna Strip, Gaya Cetakan Aesthetic -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-[#3B0208]/75 border border-[#D4AF37]/25 rounded-2xl p-4">
                            <label for="strip_layout_select" class="block text-xs uppercase tracking-widest text-[#D4AF37] font-semibold mb-2">
                                2. Jumlah Foto & Warna Strip (14 Varian)
                            </label>
                            <select id="strip_layout_select"
                                    class="w-full rounded-xl bg-[#240105] border border-[#D4AF37]/40 text-[#FAF6F0] text-sm px-3 py-2.5 focus:border-[#D4AF37] focus:ring-[#D4AF37]">
                                <optgroup label="Layout 4 Foto (1 Kolom)">
                                    <option value="4-maroon" data-slots="4" data-bg="#4A0404" data-text="#F3E5AB">
                                        4 Foto • Royal Maroon
                                    </option>
                                    <option value="4-obsidian" data-slots="4" data-bg="#120608" data-text="#D4AF37">
                                        4 Foto • Obsidian Black Gold
                                    </option>
                                    <option value="4-cream" data-slots="4" data-bg="#FAF6F0" data-text="#4A0404">
                                        4 Foto • Champagne Cream
                                    </option>
                                    <option value="4-blush" data-slots="4" data-bg="#631427" data-text="#FFD6E0">
                                        4 Foto • Rose Velvet Pink
                                    </option>
                                    <option value="4-emerald" data-slots="4" data-bg="#0A2E26" data-text="#F3E5AB">
                                        4 Foto • Emerald Forest Gold
                                    </option>
                                    <option value="4-midnight" data-slots="4" data-bg="#0F172A" data-text="#93C5FD">
                                        4 Foto • Midnight Sapphire
                                    </option>
                                </optgroup>
                                <optgroup label="Layout 6 Foto (3 Kiri, 3 Kanan)">
                                    <option value="6-maroon" data-slots="6" data-bg="#4A0404" data-text="#F3E5AB">
                                        6 Foto (3 Kiri, 3 Kanan) • Royal Maroon
                                    </option>
                                    <option value="6-cream" data-slots="6" data-bg="#FAF6F0" data-text="#4A0404">
                                        6 Foto (3 Kiri, 3 Kanan) • Pearl Cream
                                    </option>
                                    <option value="6-mocha" data-slots="6" data-bg="#3E2723" data-text="#F5DEB3">
                                        6 Foto (3 Kiri, 3 Kanan) • Mocha Espresso
                                    </option>
                                </optgroup>
                                <optgroup label="Layout 8 Foto (4 Kiri, 4 Kanan)">
                                    <option value="8-maroon" data-slots="8" data-bg="#4A0404" data-text="#F3E5AB">
                                        8 Foto (4 Kiri, 4 Kanan) • Royal Maroon
                                    </option>
                                    <option value="8-obsidian" data-slots="8" data-bg="#120608" data-text="#D4AF37">
                                        8 Foto (4 Kiri, 4 Kanan) • Obsidian Gold
                                    </option>
                                    <option value="8-cream" data-slots="8" data-bg="#FAF6F0" data-text="#4A0404">
                                        8 Foto (4 Kiri, 4 Kanan) • Champagne Cream
                                    </option>
                                    <option value="8-blush" data-slots="8" data-bg="#631427" data-text="#FFD6E0">
                                        8 Foto (4 Kiri, 4 Kanan) • Rose Velvet Pink
                                    </option>
                                    <option value="8-lavender" data-slots="8" data-bg="#2E1065" data-text="#E9D5FF">
                                        8 Foto (4 Kiri, 4 Kanan) • Royal Lavender
                                    </option>
                                </optgroup>
                            </select>
                            <input type="hidden" id="frame_template_id" value="{{ $templates->first()->id ?? '' }}">
                        </div>

                        <div class="bg-[#3B0208]/75 border border-[#D4AF37]/25 rounded-2xl p-4">
                            <label for="frame_theme_style" class="block text-xs uppercase tracking-widest text-[#D4AF37] font-semibold mb-2">
                                3. Gaya Cetakan Aesthetic (14 Tema)
                            </label>
                            <select id="frame_theme_style"
                                    class="w-full rounded-xl bg-[#240105] border border-[#D4AF37]/40 text-[#FAF6F0] text-sm px-3 py-2.5 focus:border-[#D4AF37] focus:ring-[#D4AF37]">
                                <option value="luxury">👑 Royal Gold Frame</option>
                                <option value="filmstrip">🎞️ Vintage Film Strip 35mm</option>
                                <option value="polaroid">🤍 Classic White Polaroid</option>
                                <option value="magazine">📰 Velvet Vogue Magazine</option>
                                <option value="loveletter">💌 Coquette Love Letter</option>
                                <option value="scrapbook">📔 Aesthetic Scrapbook & Tape</option>
                                <option value="gatsby">🏛️ Art Deco Gatsby Gold Lines</option>
                                <option value="disco">🪩 Disco Y2K Neon Glow</option>
                                <option value="botanical">🌿 Botanical Floral Gold</option>
                                <option value="cinema">🎟️ VIP Cinema Premiere Ticket</option>
                                <option value="checker">♟️ Retro Aesthetic Checkerboard</option>
                                <option value="museum">🖼️ Minimalist Gallery Exhibition</option>
                                <option value="cyber">⚡ Cyberpunk Matrix Grid</option>
                                <option value="sparkle">✨ Starlight & Ribbon Luxury</option>
                            </select>
                        </div>
                    </div>

                    <!-- Paket Stiker Heboh & Judul -->
                    <div class="bg-[#3B0208]/75 border border-[#D4AF37]/25 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="sticker_select" class="block text-xs uppercase tracking-widest text-[#D4AF37] font-semibold mb-2">
                                4. Paket Stiker Heboh
                            </label>
                            <select id="sticker_select"
                                    class="w-full rounded-xl bg-[#240105] border border-[#D4AF37]/40 text-[#FAF6F0] text-sm px-3 py-2.5 focus:border-[#D4AF37] focus:ring-[#D4AF37]">
                                <option value="">Tanpa Stiker</option>
                                <option value="party">🎉 Party Heboh (Full Confetti)</option>
                                <option value="coquette">🎀 Coquette & Love (Pita + Hati)</option>
                                <option value="royal">👑 Royal Luxury (Mahkota + Permata)</option>
                                <option value="sparkle">✨ Starlight & Moon (Bintang Ramai)</option>
                                <option value="garden">🦋 Butterfly & Flowers (Taman Kupu)</option>
                                <option value="sweet">🍓 Sweet & Yummy (Buah + Permen)</option>
                                <option value="y2k">🪩 Y2K Pop & Cyber (Kilat + Musik)</option>
                                <option value="cute">🧸 Cute Plushie & Pets (Boneka Imut)</option>
                            </select>
                        </div>

                        <div>
                            <label for="photo_title" class="block text-xs uppercase tracking-widest text-[#D4AF37] font-semibold mb-2">
                                Judul Sesi Foto
                            </label>
                            <input type="text" id="photo_title" placeholder="Velvet Night Out"
                                   class="w-full rounded-xl bg-[#240105] border border-[#D4AF37]/40 text-[#FAF6F0] text-sm px-3.5 py-2.5 placeholder-[#FAF6F0]/40 focus:border-[#D4AF37] focus:ring-[#D4AF37]">
                        </div>

                        <div>
                            <label for="caption_text" class="block text-xs uppercase tracking-widest text-[#D4AF37] font-semibold mb-2">
                                Teks Bawah Strip
                            </label>
                            <input type="text" id="caption_text" maxlength="45" placeholder="Besties Forever • 2026"
                                   class="w-full rounded-xl bg-[#240105] border border-[#D4AF37]/40 text-[#FAF6F0] text-sm px-3.5 py-2.5 placeholder-[#FAF6F0]/40 focus:border-[#D4AF37] focus:ring-[#D4AF37]">
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: PRATINJAU HASIL STRIP CANVAS & 2 PILIHAN DOWNLOAD / QR (5 Kolom) -->
                <div class="lg:col-span-5 bg-[#3B0208]/65 border border-[#D4AF37]/25 rounded-2xl p-6 flex flex-col items-center">
                    <div class="w-full flex items-center justify-between mb-4">
                        <span class="text-xs uppercase tracking-widest text-[#D4AF37] font-semibold">Live Strip Preview</span>
                        <span id="progress-text" class="text-xs text-[#F3E5AB]/80">0 / 4 Foto</span>
                    </div>

                    <!-- Canvas Hasil Cetakan Strip -->
                    <div class="w-full flex justify-center bg-[#160002]/85 p-4 rounded-xl border border-[#D4AF37]/20 overflow-auto max-h-[650px]">
                        <canvas id="photobox-canvas" class="max-w-full h-auto rounded shadow-2xl"></canvas>
                    </div>

                    <!-- HANYA 2 PILIHAN UTAMA: DOWNLOAD LANGSUNG & QR CODE -->
                    <div id="action-buttons" class="hidden w-full mt-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <button type="button" id="btn-download-local"
                                    class="py-4 px-5 rounded-2xl font-extrabold text-xs sm:text-sm uppercase tracking-wider bg-gradient-to-r from-[#D4AF37] via-[#FFF0B3] to-[#D4AF37] text-[#240105] border-2 border-[#FFF0B3] shadow-[0_0_22px_rgba(212,175,55,0.45)] hover:shadow-[0_0_32px_rgba(212,175,55,0.75)] hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2.5">
                                <span class="text-xl">⬇️</span>
                                <span>Download Langsung</span>
                            </button>

                            <button type="button" id="btn-generate-qr"
                                    class="py-4 px-5 rounded-2xl font-extrabold text-xs sm:text-sm uppercase tracking-wider bg-gradient-to-r from-[#6B0F1A] via-[#9E1B2B] to-[#6B0F1A] text-[#FAF6F0] border-2 border-[#D4AF37] shadow-[0_0_22px_rgba(212,175,55,0.35)] hover:brightness-110 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2.5">
                                <span class="text-xl">📱</span>
                                <span>QR Code</span>
                            </button>
                        </div>
                        <p id="gallery-sync-status" class="mt-2.5 text-[11px] text-center text-[#F3E5AB]/80">
                            Otomatis tersimpan ke Galeri saat diunduh atau dibuatkan QR.
                        </p>
                    </div>

                    <!-- KOTAK QR CODE DOWNLOAD -->
                    <div id="qr-download-box" class="hidden w-full mt-5 bg-[#240105] border-2 border-[#D4AF37] rounded-2xl p-5 text-center shadow-2xl">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[11px] uppercase tracking-widest text-[#D4AF37] font-bold">Scan Barcode Download</span>
                            <button type="button" id="btn-close-qr" class="text-xs text-[#F3E5AB]/70 hover:text-white">✕ Tutup</button>
                        </div>
                        <p class="text-xs text-[#FAF6F0]/80 mb-4">
                            Arahkan kamera HP kamu ke QR Code di bawah ini untuk langsung mengunduh strip foto.
                        </p>
                        <div class="inline-block bg-white p-3.5 rounded-xl shadow-inner">
                            <div id="qrcode-container"></div>
                        </div>
                        <p id="qr-status-text" class="mt-3 text-[11px] text-[#F3E5AB]/75">
                            Siap di-scan dengan kamera HP Android / iPhone
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- FOOTER COPYRIGHT -->
        <footer class="max-w-7xl mx-auto w-full mt-12 pt-6 border-t border-[#D4AF37]/20 text-center">
            <p class="text-xs tracking-wider text-[#F3E5AB]/75">
                &copy; 2026 <span class="text-[#D4AF37] font-semibold">Velvet Maroon Studio</span> • Created by <span class="text-[#FAF6F0] font-semibold">Muhammad Naufal</span>
            </p>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const video = document.getElementById('webcam');
            const fxLiveCanvas = document.getElementById('fx-live-canvas');
            const fxLiveCtx = fxLiveCanvas.getContext('2d');

            const canvas = document.getElementById('photobox-canvas');
            const ctx = canvas.getContext('2d');

            const btnStart = document.getElementById('btn-start-capture');
            const btnUploadGallery = document.getElementById('btn-upload-gallery');
            const galleryFileInput = document.getElementById('gallery-file-input');
            const btnReset = document.getElementById('btn-reset-photos');
            const resetBar = document.getElementById('reset-bar');
            const btnToggleMirror = document.getElementById('btn-toggle-mirror');
            const btnSwitchCamera = document.getElementById('btn-switch-camera');
            const btnDownloadLocal = document.getElementById('btn-download-local');
            const btnGenerateQr = document.getElementById('btn-generate-qr');
            const qrDownloadBox = document.getElementById('qr-download-box');
            const btnCloseQr = document.getElementById('btn-close-qr');
            const qrContainer = document.getElementById('qrcode-container');
            const actionButtons = document.getElementById('action-buttons');
            const gallerySyncStatus = document.getElementById('gallery-sync-status');

            const countdownOverlay = document.getElementById('countdown-overlay');
            const countdownNumber = document.getElementById('countdown-number');
            const shotIndicator = document.getElementById('shot-indicator');
            const cameraFlash = document.getElementById('camera-flash');
            const progressText = document.getElementById('progress-text');

            const stripLayoutSelect = document.getElementById('strip_layout_select');
            const frameTemplateIdInput = document.getElementById('frame_template_id');
            const themeStyleSelect = document.getElementById('frame_theme_style');
            const stickerSelect = document.getElementById('sticker_select');
            const titleInput = document.getElementById('photo_title');
            const captionInput = document.getElementById('caption_text');

            let currentStream = null;
            let facingMode = 'user';
            let isMirrored = true;
            let activeFilter = 'none';
            let capturedFrames = [];
            let isCapturing = false;
            let liveFxAnimFrame = null;
            let hasSavedCurrentSession = false;

            const tempBuffer = document.createElement('canvas');
            const tempBufferCtx = tempBuffer.getContext('2d', { willReadFrequently: true });

            const STICKER_PACKS = {
                party: ['🎉', '🥳', '🎊', '🎈', '✨', '🪩', '💥', '🥂'],
                coquette: ['🎀', '💖', '🩷', '🦢', '💌', '🌸', '✨', '🫧'],
                royal: ['👑', '💎', '⚜️', '✨', '🏆', '💫', '🌹', '🥂'],
                sparkle: ['✨', '🌟', '💫', '🌙', '⭐', '☄️', '🪄', '💎'],
                garden: ['🦋', '🌺', '🌷', '🌼', '🍀', '🐝', '🌿', '🌸'],
                sweet: ['🍓', '🍒', '🧁', '🍭', '🍩', '🍑', '🍰', '🍬'],
                y2k: ['🪩', '⚡', '🎧', '💿', '🔥', '👾', '🌈', '⭐'],
                cute: ['🧸', '🐱', '🐰', '🐾', '🍭', '💕', '🐣', '🌟']
            };

            function resetSessionSaveFlag() {
                hasSavedCurrentSession = false;
                if (gallerySyncStatus) {
                    gallerySyncStatus.textContent = 'Otomatis tersimpan ke Galeri saat diunduh atau dibuatkan QR.';
                }
            }

            function applyVideoMirrorStyle() {
                if (isMirrored) {
                    video.classList.add('-scale-x-100');
                    video.style.transform = 'scaleX(-1)';
                    btnToggleMirror.textContent = '🪞 Mirror: ON';
                    btnToggleMirror.classList.add('bg-[#D4AF37]', 'text-[#240105]');
                    btnToggleMirror.classList.remove('bg-[#240105]/85', 'text-[#F3E5AB]');
                } else {
                    video.classList.remove('-scale-x-100');
                    video.style.transform = 'scaleX(1)';
                    btnToggleMirror.textContent = '🪞 Mirror: OFF';
                    btnToggleMirror.classList.remove('bg-[#D4AF37]', 'text-[#240105]');
                    btnToggleMirror.classList.add('bg-[#240105]/85', 'text-[#F3E5AB]');
                }
            }

            btnToggleMirror.addEventListener('click', () => {
                isMirrored = !isMirrored;
                applyVideoMirrorStyle();
            });

            async function initCamera() {
                if (currentStream) {
                    currentStream.getTracks().forEach(track => track.stop());
                }

                try {
                    currentStream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            facingMode: facingMode,
                            width: { ideal: 1280 },
                            height: { ideal: 960 }
                        },
                        audio: false
                    });
                    video.srcObject = currentStream;
                    applyVideoMirrorStyle();
                } catch (err) {
                    document.getElementById('camera-status').textContent = 'Mode Galeri (Kamera Off)';
                }
            }

            btnSwitchCamera.addEventListener('click', () => {
                facingMode = (facingMode === 'user') ? 'environment' : 'user';
                isMirrored = (facingMode === 'user');
                initCamera();
            });

            function getCanvasFilterString(filterName) {
                switch (filterName) {
                    case 'flawless':
                        return 'brightness(1.13) contrast(1.03) saturate(1.14) blur(0.65px)';
                    case 'glowing':
                        return 'brightness(1.18) contrast(1.06) saturate(1.24) blur(0.4px)';
                    case 'glassskin':
                        return 'brightness(1.16) contrast(1.04) sepia(0.12) hue-rotate(-10deg) saturate(1.26) blur(0.5px)';
                    case 'bright':
                        return 'brightness(1.25) contrast(1.08) saturate(1.12)';
                    case 'natural':
                        return 'brightness(1.06) contrast(1.04) saturate(1.14)';
                    case 'champagne':
                        return 'brightness(1.14) sepia(0.22) saturate(1.25) contrast(1.06)';
                    case 'vintage':
                        return 'sepia(0.38) contrast(1.1) brightness(0.98) saturate(1.22)';
                    case 'bw':
                        return 'grayscale(1) contrast(1.28) brightness(1.04)';
                    case 'rose':
                        return 'sepia(0.2) hue-rotate(-22deg) saturate(1.36) brightness(1.08)';
                    case 'sunset':
                        return 'sepia(0.32) hue-rotate(-12deg) saturate(1.42) brightness(1.08) contrast(1.08)';
                    case 'cool':
                        return 'hue-rotate(16deg) saturate(1.22) contrast(1.12) brightness(1.06)';
                    case 'retro90':
                        return 'sepia(0.26) contrast(1.24) saturate(1.48) brightness(0.96)';
                    case 'fisheye':
                        return 'contrast(1.12) saturate(1.22)';
                    default:
                        return 'none';
                }
            }

            function applyBeautyGlowPass(targetCtx, sourceCanvas, w, h, filterName) {
                if (!['flawless', 'glowing', 'glassskin'].includes(filterName)) return;

                targetCtx.save();
                targetCtx.globalAlpha = filterName === 'glowing' ? 0.28 : 0.22;
                targetCtx.globalCompositeOperation = 'screen';
                targetCtx.filter = 'blur(8px) brightness(1.15)';
                targetCtx.drawImage(sourceCanvas, 0, 0, w, h);
                targetCtx.restore();
            }

            function renderConvexMirrorEffect(sourceElement, targetCanvas, targetCtx, width, height, mirror) {
                tempBuffer.width = width;
                tempBuffer.height = height;

                const vw = sourceElement.videoWidth || sourceElement.naturalWidth || 640;
                const vh = sourceElement.videoHeight || sourceElement.naturalHeight || 480;
                const vRatio = vw / vh;
                const tRatio = width / height;
                let sx, sy, sWidth, sHeight;

                if (vRatio > tRatio) {
                    sHeight = vh;
                    sWidth = vh * tRatio;
                    sx = (vw - sWidth) / 2;
                    sy = 0;
                } else {
                    sWidth = vw;
                    sHeight = vw / tRatio;
                    sx = 0;
                    sy = (vh - sHeight) / 2;
                }

                tempBufferCtx.save();
                tempBufferCtx.filter = 'contrast(1.12) saturate(1.22)';
                if (mirror) {
                    tempBufferCtx.translate(width, 0);
                    tempBufferCtx.scale(-1, 1);
                }
                tempBufferCtx.drawImage(sourceElement, sx, sy, sWidth, sHeight, 0, 0, width, height);
                tempBufferCtx.restore();

                const srcData = tempBufferCtx.getImageData(0, 0, width, height);
                const dstData = targetCtx.createImageData(width, height);
                const src = srcData.data;
                const dst = dstData.data;

                const cx = width / 2;
                const cy = height / 2;
                const maxRadius = Math.min(cx, cy);
                const strength = 0.58;

                for (let y = 0; y < height; y++) {
                    const dy = (y - cy) / maxRadius;
                    const dy2 = dy * dy;

                    for (let x = 0; x < width; x++) {
                        const dx = (x - cx) / maxRadius;
                        const r2 = dx * dx + dy2;
                        const dstIdx = (y * width + x) * 4;

                        if (r2 <= 1.0) {
                            const factor = 1 - strength * (1 - r2);
                            const srcX = Math.floor(cx + dx * factor * maxRadius);
                            const srcY = Math.floor(cy + dy * factor * maxRadius);

                            if (srcX >= 0 && srcX < width && srcY >= 0 && srcY < height) {
                                const srcIdx = (srcY * width + srcX) * 4;
                                dst[dstIdx] = src[srcIdx];
                                dst[dstIdx + 1] = src[srcIdx + 1];
                                dst[dstIdx + 2] = src[srcIdx + 2];
                                dst[dstIdx + 3] = 255;
                            }
                        } else {
                            const srcIdx = (y * width + x) * 4;
                            dst[dstIdx] = src[srcIdx] * 0.22;
                            dst[dstIdx + 1] = src[srcIdx + 1] * 0.1;
                            dst[dstIdx + 2] = src[srcIdx + 2] * 0.14;
                            dst[dstIdx + 3] = 255;
                        }
                    }
                }

                targetCanvas.width = width;
                targetCanvas.height = height;
                targetCtx.putImageData(dstData, 0, 0);

                targetCtx.save();
                targetCtx.beginPath();
                targetCtx.arc(cx, cy, maxRadius - 2, 0, Math.PI * 2);
                targetCtx.lineWidth = 5;
                targetCtx.strokeStyle = '#D4AF37';
                targetCtx.stroke();

                const grad = targetCtx.createRadialGradient(
                    cx - maxRadius * 0.35, cy - maxRadius * 0.35, 5,
                    cx - maxRadius * 0.35, cy - maxRadius * 0.35, maxRadius * 0.55
                );
                grad.addColorStop(0, 'rgba(255, 255, 255, 0.28)');
                grad.addColorStop(1, 'rgba(255, 255, 255, 0)');
                targetCtx.fillStyle = grad;
                targetCtx.beginPath();
                targetCtx.arc(cx, cy, maxRadius - 4, 0, Math.PI * 2);
                targetCtx.fill();
                targetCtx.restore();
            }

            function startLiveFxLoop() {
                if (liveFxAnimFrame) cancelAnimationFrame(liveFxAnimFrame);

                function loop() {
                    if (activeFilter !== 'fisheye') return;
                    if (video.readyState >= 2) {
                        renderConvexMirrorEffect(video, fxLiveCanvas, fxLiveCtx, 360, 270, isMirrored);
                    }
                    liveFxAnimFrame = requestAnimationFrame(loop);
                }
                loop();
            }

            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.filter-btn').forEach(b => {
                        b.classList.remove('active', 'bg-[#D4AF37]', 'text-[#240105]', 'border-[#D4AF37]');
                        b.classList.add('bg-[#240105]/70', 'text-[#FAF6F0]', 'border-[#D4AF37]/30');
                    });

                    btn.classList.add('active', 'bg-[#D4AF37]', 'text-[#240105]', 'border-[#D4AF37]');
                    btn.classList.remove('bg-[#240105]/70', 'text-[#FAF6F0]', 'border-[#D4AF37]/30');

                    activeFilter = btn.dataset.filter;
                    video.style.filter = getCanvasFilterString(activeFilter);
                    applyVideoMirrorStyle();

                    if (activeFilter === 'fisheye') {
                        fxLiveCanvas.classList.remove('hidden');
                        startLiveFxLoop();
                    } else {
                        fxLiveCanvas.classList.add('hidden');
                        if (liveFxAnimFrame) cancelAnimationFrame(liveFxAnimFrame);
                    }
                });
            });

            function drawImageCover(targetCtx, sourceElement, x, y, w, h, mirror = true) {
                const vw = sourceElement.videoWidth || sourceElement.naturalWidth || 640;
                const vh = sourceElement.videoHeight || sourceElement.naturalHeight || 480;
                const vRatio = vw / vh;
                const tRatio = w / h;

                let sx, sy, sWidth, sHeight;

                if (vRatio > tRatio) {
                    sHeight = vh;
                    sWidth = vh * tRatio;
                    sx = (vw - sWidth) / 2;
                    sy = 0;
                } else {
                    sWidth = vw;
                    sHeight = vw / tRatio;
                    sx = 0;
                    sy = (vh - sHeight) / 2;
                }

                targetCtx.save();
                if (mirror) {
                    targetCtx.translate(x + w, y);
                    targetCtx.scale(-1, 1);
                    targetCtx.drawImage(sourceElement, sx, sy, sWidth, sHeight, 0, 0, w, h);
                } else {
                    targetCtx.drawImage(sourceElement, sx, sy, sWidth, sHeight, x, y, w, h);
                }
                targetCtx.restore();
            }

            function captureSingleShot(sourceEl = video, mirrorFlag = isMirrored) {
                const shotCanvas = document.createElement('canvas');
                shotCanvas.width = 640;
                shotCanvas.height = 480;
                const shotCtx = shotCanvas.getContext('2d');

                if (activeFilter === 'fisheye') {
                    renderConvexMirrorEffect(sourceEl, shotCanvas, shotCtx, 640, 480, mirrorFlag);
                } else {
                    shotCtx.filter = getCanvasFilterString(activeFilter);
                    drawImageCover(shotCtx, sourceEl, 0, 0, 640, 480, mirrorFlag);
                    shotCtx.filter = 'none';
                    applyBeautyGlowPass(shotCtx, shotCanvas, 640, 480, activeFilter);
                }

                return shotCanvas;
            }

            btnUploadGallery.addEventListener('click', () => {
                galleryFileInput.click();
            });

            galleryFileInput.addEventListener('change', async (e) => {
                const files = Array.from(e.target.files);
                if (!files.length) return;

                const selectedOpt = stripLayoutSelect.options[stripLayoutSelect.selectedIndex];
                const maxSlots = parseInt(selectedOpt.dataset.slots || '4', 10);

                if (capturedFrames.length >= maxSlots) {
                    capturedFrames = [];
                }

                for (const file of files) {
                    if (capturedFrames.length >= maxSlots) break;

                    const img = await new Promise((resolve) => {
                        const reader = new FileReader();
                        reader.onload = (ev) => {
                            const imageObj = new Image();
                            imageObj.onload = () => resolve(imageObj);
                            imageObj.src = ev.target.result;
                        };
                        reader.readAsDataURL(file);
                    });

                    const processedFrame = captureSingleShot(img, false);
                    capturedFrames.push(processedFrame);
                }

                galleryFileInput.value = '';
                qrDownloadBox.classList.add('hidden');
                resetSessionSaveFlag();
                renderStripCanvas();

                if (capturedFrames.length > 0) {
                    resetBar.classList.remove('hidden');
                    actionButtons.classList.remove('hidden');
                }
            });

            function drawHebohStickers(targetCtx, x, y, w, h, packKey, slotIndex) {
                const icons = STICKER_PACKS[packKey];
                if (!icons || !icons.length) return;

                const positions = [
                    { px: x + 6, py: y + 26, size: 24, rot: -0.2 },
                    { px: x + w * 0.45, py: y + 20, size: 18, rot: 0.15 },
                    { px: x + w - 32, py: y + 28, size: 25, rot: 0.2 },
                    { px: x + 4, py: y + h * 0.52, size: 19, rot: -0.15 },
                    { px: x + w - 26, py: y + h * 0.52, size: 20, rot: 0.18 },
                    { px: x + 8, py: y + h - 10, size: 24, rot: 0.15 },
                    { px: x + w * 0.5, py: y + h - 8, size: 18, rot: -0.1 },
                    { px: x + w - 34, py: y + h - 10, size: 26, rot: -0.2 }
                ];

                positions.forEach((pos, idx) => {
                    const icon = icons[(idx + slotIndex) % icons.length];
                    targetCtx.save();
                    targetCtx.translate(pos.px, pos.py);
                    targetCtx.rotate(pos.rot);
                    targetCtx.font = `${pos.size}px serif`;
                    targetCtx.textAlign = 'left';
                    targetCtx.fillText(icon, 0, 0);
                    targetCtx.restore();
                });
            }

            function renderStripCanvas() {
                const selectedOpt = stripLayoutSelect.options[stripLayoutSelect.selectedIndex];
                const slotCount = parseInt(selectedOpt.dataset.slots || '4', 10);
                const themeStyle = themeStyleSelect.value;

                let bgColor = selectedOpt.dataset.bg || '#4A0404';
                let textColor = selectedOpt.dataset.text || '#F3E5AB';

                if (themeStyle === 'filmstrip') {
                    bgColor = '#141414';
                    textColor = '#F59E0B';
                } else if (themeStyle === 'polaroid') {
                    bgColor = '#FAF6F0';
                    textColor = '#3B0208';
                } else if (themeStyle === 'magazine') {
                    bgColor = '#2B0106';
                    textColor = '#D4AF37';
                } else if (themeStyle === 'loveletter') {
                    bgColor = '#FFE4EC';
                    textColor = '#9D174D';
                } else if (themeStyle === 'scrapbook') {
                    bgColor = '#F5EBE0';
                    textColor = '#582F0E';
                } else if (themeStyle === 'gatsby') {
                    bgColor = '#0D0B0E';
                    textColor = '#EAB308';
                } else if (themeStyle === 'disco') {
                    bgColor = '#090514';
                    textColor = '#38BDF8';
                } else if (themeStyle === 'botanical') {
                    bgColor = '#132A1C';
                    textColor = '#E9EDC9';
                } else if (themeStyle === 'cinema') {
                    bgColor = '#3D0000';
                    textColor = '#FACC15';
                } else if (themeStyle === 'checker') {
                    bgColor = '#1F1F1F';
                    textColor = '#FAF6F0';
                } else if (themeStyle === 'museum') {
                    bgColor = '#F8FAFC';
                    textColor = '#0F172A';
                } else if (themeStyle === 'cyber') {
                    bgColor = '#020617';
                    textColor = '#22D3EE';
                }

                const stickerPack = stickerSelect.value;
                const customCaption = captionInput.value.trim();

                progressText.textContent = `${capturedFrames.length} / ${slotCount} Foto`;

                const cols = slotCount > 4 ? 2 : 1;
                const rows = Math.ceil(slotCount / cols);

                const sideMargin = themeStyle === 'filmstrip' ? 46 : 30;
                const headerH = ['magazine', 'cinema', 'loveletter', 'museum'].includes(themeStyle) ? 76 : 28;
                const footerH = ['polaroid', 'museum'].includes(themeStyle) ? 115 : 98;
                const gap = themeStyle === 'filmstrip' ? 22 : 18;

                const slotW = cols === 1 ? 380 : 280;
                const slotH = Math.round(slotW * 0.75);

                canvas.width = sideMargin * 2 + cols * slotW + (cols - 1) * gap;
                canvas.height = headerH + rows * slotH + (rows - 1) * gap + footerH;

                ctx.fillStyle = bgColor;
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                const isLightBg = ['#FAF6F0', '#FFE4EC', '#F5EBE0', '#F8FAFC'].includes(bgColor);

                if (themeStyle === 'checker') {
                    const sq = 16;
                    ctx.fillStyle = '#FAF6F0';
                    for (let cy = 0; cy < canvas.height; cy += sq) {
                        for (let cx = 0; cx < canvas.width; cx += sq) {
                            if (((cx / sq) + (cy / sq)) % 2 === 0) {
                                ctx.fillRect(cx, cy, sq, sq);
                            }
                        }
                    }
                    ctx.fillStyle = '#240105';
                    ctx.fillRect(16, 16, canvas.width - 32, canvas.height - 32);
                } else if (themeStyle === 'cyber') {
                    ctx.strokeStyle = 'rgba(34, 211, 238, 0.18)';
                    ctx.lineWidth = 1;
                    for (let gx = 0; gx < canvas.width; gx += 24) {
                        ctx.beginPath(); ctx.moveTo(gx, 0); ctx.lineTo(gx, canvas.height); ctx.stroke();
                    }
                    for (let gy = 0; gy < canvas.height; gy += 24) {
                        ctx.beginPath(); ctx.moveTo(0, gy); ctx.lineTo(canvas.width, gy); ctx.stroke();
                    }
                    ctx.strokeStyle = '#22D3EE';
                    ctx.lineWidth = 3;
                    ctx.strokeRect(10, 10, canvas.width - 20, canvas.height - 20);
                } else if (themeStyle === 'gatsby') {
                    ctx.strokeStyle = '#EAB308';
                    ctx.lineWidth = 3;
                    ctx.strokeRect(10, 10, canvas.width - 20, canvas.height - 20);
                    ctx.lineWidth = 1;
                    ctx.strokeRect(17, 17, canvas.width - 34, canvas.height - 34);
                } else if (themeStyle === 'museum') {
                    ctx.fillStyle = '#0F172A';
                    ctx.textAlign = 'center';
                    ctx.font = 'bold 18px Georgia, serif';
                    ctx.fillText('VELVET GALLERY EXHIBITION', canvas.width / 2, 42);
                    ctx.font = '10px monospace';
                    ctx.fillStyle = '#64748B';
                    ctx.fillText('ARCHIVE COLLECTION  •  CURATED BY MUHAMMAD NAUFAL', canvas.width / 2, 60);
                    ctx.strokeStyle = '#CBD5E1';
                    ctx.lineWidth = 1.5;
                    ctx.strokeRect(14, 14, canvas.width - 28, canvas.height - 28);
                } else if (themeStyle === 'filmstrip') {
                    ctx.fillStyle = '#FAF6F0';
                    const holeW = 14;
                    const holeH = 20;
                    for (let hy = 18; hy < canvas.height - 18; hy += 36) {
                        ctx.beginPath();
                        ctx.roundRect(14, hy, holeW, holeH, 4);
                        ctx.fill();

                        ctx.beginPath();
                        ctx.roundRect(canvas.width - 14 - holeW, hy, holeW, holeH, 4);
                        ctx.fill();
                    }
                } else if (themeStyle === 'magazine') {
                    ctx.fillStyle = '#D4AF37';
                    ctx.textAlign = 'center';
                    ctx.font = 'bold 26px Georgia, serif';
                    ctx.fillText('VOGUE • VELVET', canvas.width / 2, 42);

                    ctx.font = '10px sans-serif';
                    ctx.fillStyle = '#F3E5AB';
                    ctx.fillText('EXCLUSIVE EDITION  |  ISSUE NO. 2026  |  PRIVATE STUDIO', canvas.width / 2, 60);

                    ctx.strokeStyle = '#D4AF37';
                    ctx.lineWidth = 1.5;
                    ctx.beginPath();
                    ctx.moveTo(sideMargin, 68);
                    ctx.lineTo(canvas.width - sideMargin, 68);
                    ctx.stroke();
                } else if (themeStyle === 'loveletter') {
                    ctx.fillStyle = '#BE185D';
                    ctx.textAlign = 'center';
                    ctx.font = 'bold 20px Georgia, serif';
                    ctx.fillText('💌 XOXO • LOVE NOTES 💌', canvas.width / 2, 42);
                    ctx.font = '11px sans-serif';
                    ctx.fillText('Sealed with a kiss • Velvet Maroon Edition', canvas.width / 2, 60);

                    ctx.strokeStyle = '#F472B6';
                    ctx.setLineDash([8, 6]);
                    ctx.lineWidth = 3;
                    ctx.strokeRect(10, 10, canvas.width - 20, canvas.height - 20);
                    ctx.setLineDash([]);
                } else if (themeStyle === 'disco') {
                    ctx.strokeStyle = '#EC4899';
                    ctx.lineWidth = 4;
                    ctx.strokeRect(8, 8, canvas.width - 16, canvas.height - 16);
                    ctx.strokeStyle = '#38BDF8';
                    ctx.lineWidth = 2;
                    ctx.strokeRect(15, 15, canvas.width - 30, canvas.height - 30);
                } else if (themeStyle === 'botanical') {
                    ctx.strokeStyle = '#A3B18A';
                    ctx.lineWidth = 3;
                    ctx.strokeRect(12, 12, canvas.width - 24, canvas.height - 24);
                    ctx.font = '20px serif';
                    ctx.fillText('🌿', 16, 28);
                    ctx.fillText('🌿', canvas.width - 36, 28);
                    ctx.fillText('🌺', 16, canvas.height - 16);
                    ctx.fillText('🌺', canvas.width - 36, canvas.height - 16);
                } else if (themeStyle === 'cinema') {
                    ctx.fillStyle = '#FACC15';
                    ctx.textAlign = 'center';
                    ctx.font = 'bold 20px monospace';
                    ctx.fillText('🎟️ VIP ADMIT ONE • PREMIERE 🎟️', canvas.width / 2, 42);
                    ctx.font = '10px monospace';
                    ctx.fillText('ROW A  •  SEAT 01  •  VELVET CINEMA 2026', canvas.width / 2, 60);

                    ctx.strokeStyle = '#FACC15';
                    ctx.setLineDash([10, 8]);
                    ctx.lineWidth = 2.5;
                    ctx.strokeRect(10, 10, canvas.width - 20, canvas.height - 20);
                    ctx.setLineDash([]);
                } else {
                    ctx.strokeStyle = isLightBg ? '#4A0404' : '#D4AF37';
                    ctx.lineWidth = 3;
                    ctx.strokeRect(10, 10, canvas.width - 20, canvas.height - 20);
                }

                for (let i = 0; i < slotCount; i++) {
                    const colIdx = Math.floor(i / rows);
                    const rowIdx = i % rows;

                    const x = sideMargin + colIdx * (slotW + gap);
                    const y = headerH + rowIdx * (slotH + gap);

                    if (capturedFrames[i]) {
                        ctx.save();
                        ctx.beginPath();
                        ctx.roundRect(x, y, slotW, slotH, ['filmstrip', 'museum'].includes(themeStyle) ? 3 : 10);
                        ctx.clip();
                        ctx.drawImage(capturedFrames[i], x, y, slotW, slotH);
                        ctx.restore();

                        ctx.strokeStyle = themeStyle === 'disco' ? '#38BDF8' : 'rgba(212, 175, 55, 0.55)';
                        ctx.lineWidth = 2;
                        ctx.strokeRect(x, y, slotW, slotH);

                        if (themeStyle === 'scrapbook') {
                            ctx.save();
                            ctx.fillStyle = 'rgba(217, 119, 6, 0.55)';
                            ctx.translate(x + slotW / 2, y);
                            ctx.rotate(-0.05);
                            ctx.fillRect(-35, -7, 70, 14);
                            ctx.restore();
                        }

                        if (themeStyle === 'filmstrip') {
                            ctx.fillStyle = '#F59E0B';
                            ctx.font = 'bold 10px monospace';
                            ctx.textAlign = 'left';
                            ctx.fillText(`◀ 0${i + 1}A  KODAK VELVET 400`, x + 4, y - 6);
                        }

                        if (themeStyle === 'sparkle') {
                            ctx.font = '22px serif';
                            ctx.textAlign = 'left';
                            ctx.fillText('✨', x + 8, y + 26);
                            ctx.fillText('🎀', x + slotW - 32, y + 26);
                        }

                        if (stickerPack) {
                            drawHebohStickers(ctx, x, y, slotW, slotH, stickerPack, i);
                        }
                    } else {
                        ctx.fillStyle = isLightBg ? 'rgba(74, 4, 4, 0.08)' : 'rgba(0, 0, 0, 0.35)';
                        ctx.fillRect(x, y, slotW, slotH);

                        ctx.strokeStyle = isLightBg ? 'rgba(74, 4, 4, 0.25)' : 'rgba(212, 175, 55, 0.35)';
                        ctx.setLineDash([6, 6]);
                        ctx.strokeRect(x, y, slotW, slotH);
                        ctx.setLineDash([]);

                        ctx.fillStyle = textColor;
                        ctx.font = '600 14px sans-serif';
                        ctx.textAlign = 'center';
                        ctx.fillText(`POSE #${i + 1}`, x + slotW / 2, y + slotH / 2 + 5);

                        if (stickerPack) {
                            drawHebohStickers(ctx, x, y, slotW, slotH, stickerPack, i);
                        }
                    }
                }

                const footerStartY = canvas.height - footerH + 24;
                ctx.textAlign = 'center';
                ctx.fillStyle = textColor;
                ctx.font = 'bold 20px Georgia, serif';
                ctx.fillText(
                    themeStyle === 'magazine' ? 'COVER STAR EDITION' : 'VELVET BOOTH',
                    canvas.width / 2,
                    footerStartY + 12
                );

                ctx.font = '12px sans-serif';
                ctx.fillStyle = isLightBg ? '#6B0F1A' : 'rgba(243, 229, 171, 0.92)';
                const subText = customCaption || new Date().toLocaleDateString('id-ID', {
                    day: '2-digit', month: 'long', year: 'numeric'
                });
                ctx.fillText(subText, canvas.width / 2, footerStartY + 38);

                if (themeStyle === 'magazine' || themeStyle === 'cinema') {
                    ctx.fillStyle = textColor;
                    const barStartX = canvas.width / 2 - 45;
                    for (let bx = 0; bx < 90; bx += 4) {
                        const bw = (bx % 8 === 0) ? 2 : 1;
                        ctx.fillRect(barStartX + bx, footerStartY + 48, bw, 14);
                    }
                }
            }

            function sleep(ms) {
                return new Promise(resolve => setTimeout(resolve, ms));
            }

            async function startPhotoboxSequence() {
                if (isCapturing) return;
                if (!currentStream) {
                    alert('Kamera belum aktif. Silakan izinkan kamera atau klik tombol "Pilih Foto dari Galeri".');
                    return;
                }

                isCapturing = true;
                capturedFrames = [];
                resetSessionSaveFlag();
                actionButtons.classList.add('hidden');
                qrDownloadBox.classList.add('hidden');
                resetBar.classList.add('hidden');
                btnStart.disabled = true;
                btnStart.classList.add('opacity-50');

                const selectedOpt = stripLayoutSelect.options[stripLayoutSelect.selectedIndex];
                const totalShots = parseInt(selectedOpt.dataset.slots || '4', 10);

                renderStripCanvas();

                for (let shot = 1; shot <= totalShots; shot++) {
                    countdownOverlay.classList.remove('hidden');
                    shotIndicator.textContent = `Pose ${shot} dari ${totalShots}`;

                    for (let count = 7; count >= 1; count--) {
                        countdownNumber.textContent = count;
                        await sleep(900);
                    }

                    countdownOverlay.classList.add('hidden');

                    cameraFlash.classList.remove('opacity-0');
                    cameraFlash.classList.add('opacity-90');
                    setTimeout(() => {
                        cameraFlash.classList.remove('opacity-90');
                        cameraFlash.classList.add('opacity-0');
                    }, 150);

                    const frameImg = captureSingleShot(video, isMirrored);
                    capturedFrames.push(frameImg);
                    renderStripCanvas();

                    if (shot < totalShots) {
                        await sleep(700);
                    }
                }

                isCapturing = false;
                btnStart.disabled = false;
                btnStart.classList.remove('opacity-50');
                btnStart.innerHTML = '<span class="text-2xl">📸</span><span>Foto Ulang (7 Detik)</span>';
                resetBar.classList.remove('hidden');
                actionButtons.classList.remove('hidden');
            }

            btnStart.addEventListener('click', startPhotoboxSequence);

            btnReset.addEventListener('click', () => {
                capturedFrames = [];
                resetSessionSaveFlag();
                actionButtons.classList.add('hidden');
                qrDownloadBox.classList.add('hidden');
                resetBar.classList.add('hidden');
                btnStart.innerHTML = '<span class="text-2xl">📸</span><span>Mulai Sesi (7 Detik)</span>';
                renderStripCanvas();
            });

            stripLayoutSelect.addEventListener('change', () => {
                const selectedOpt = stripLayoutSelect.options[stripLayoutSelect.selectedIndex];
                const newMax = parseInt(selectedOpt.dataset.slots || '4', 10);
                if (capturedFrames.length > newMax) {
                    capturedFrames = capturedFrames.slice(0, newMax);
                }
                qrDownloadBox.classList.add('hidden');
                resetSessionSaveFlag();
                renderStripCanvas();
            });
            themeStyleSelect.addEventListener('change', () => {
                qrDownloadBox.classList.add('hidden');
                resetSessionSaveFlag();
                renderStripCanvas();
            });
            stickerSelect.addEventListener('change', () => {
                qrDownloadBox.classList.add('hidden');
                resetSessionSaveFlag();
                renderStripCanvas();
            });
            captionInput.addEventListener('input', () => {
                qrDownloadBox.classList.add('hidden');
                resetSessionSaveFlag();
                renderStripCanvas();
            });

            // Kompres canvas menjadi JPEG ringan agar penyimpanan & QR cepat
            function getCompressedImageData(quality = 0.82, maxWidth = 820) {
                if (canvas.width <= maxWidth) {
                    return canvas.toDataURL('image/jpeg', quality);
                }

                const scale = maxWidth / canvas.width;
                const smallCanvas = document.createElement('canvas');
                smallCanvas.width = maxWidth;
                smallCanvas.height = Math.round(canvas.height * scale);
                const smallCtx = smallCanvas.getContext('2d');
                smallCtx.drawImage(canvas, 0, 0, smallCanvas.width, smallCanvas.height);
                return smallCanvas.toDataURL('image/jpeg', quality);
            }

            async function persistStripToGallery(sourceAction) {
                if (hasSavedCurrentSession) return true;

                const compressedData = getCompressedImageData(0.82, 820);

                const response = await fetch("{{ route('photobox.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        image_data: compressedData,
                        frame_template_id: frameTemplateIdInput.value,
                        sticker_id: null,
                        title: titleInput.value.trim(),
                        caption_text: captionInput.value.trim(),
                        filter_used: activeFilter,
                        source_action: sourceAction
                    })
                });

                const result = await response.json();
                if (response.ok && result.success) {
                    hasSavedCurrentSession = true;
                    if (gallerySyncStatus) {
                        gallerySyncStatus.textContent = '✓ Tersimpan ke Galeri.';
                    }
                    return true;
                }

                throw new Error(result.message || 'Gagal menyimpan ke galeri.');
            }

            function dataUrlToBlob(dataUrl) {
                const parts = dataUrl.split(',');
                const mimeMatch = parts[0].match(/:(.*?);/);
                const mime = mimeMatch ? mimeMatch[1] : 'image/png';
                const byteString = atob(parts[1]);
                const arrayBuffer = new ArrayBuffer(byteString.length);
                const uint8Array = new Uint8Array(arrayBuffer);
                for (let i = 0; i < byteString.length; i++) {
                    uint8Array[i] = byteString.charCodeAt(i);
                }
                return new Blob([arrayBuffer], { type: mime });
            }

            // 1. Download Langsung + Simpan ke Galeri
            btnDownloadLocal.addEventListener('click', async () => {
                if (btnDownloadLocal.dataset.busy === '1') return;
                btnDownloadLocal.dataset.busy = '1';

                const dataUrl = canvas.toDataURL('image/png');
                const fileName = `VelvetBooth_${Date.now()}.png`;
                const blob = dataUrlToBlob(dataUrl);
                const file = new File([blob], fileName, { type: 'image/png' });

                let shared = false;
                const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent);
                if (isIOS && navigator.canShare && navigator.canShare({ files: [file] })) {
                    try {
                        await navigator.share({
                            files: [file],
                            title: 'Velvet Booth Strip'
                        });
                        shared = true;
                    } catch (shareErr) {
                        if (shareErr.name === 'AbortError') {
                            btnDownloadLocal.dataset.busy = '0';
                            return;
                        }
                    }
                }

                if (!shared) {
                    const blobUrl = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = blobUrl;
                    link.download = fileName;
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    setTimeout(() => URL.revokeObjectURL(blobUrl), 5000);
                }

                try {
                    await persistStripToGallery('direct');
                } catch (err) {
                    if (gallerySyncStatus) {
                        gallerySyncStatus.textContent = '⚠ ' + err.message;
                    }
                } finally {
                    btnDownloadLocal.dataset.busy = '0';
                }
            });

            // 2. QR Code Cepat + Simpan ke Galeri
            btnGenerateQr.addEventListener('click', async () => {
                if (btnGenerateQr.disabled) return;
                btnGenerateQr.disabled = true;
                btnGenerateQr.innerHTML = '<span class="text-xl">⏳</span><span>Membuat QR...</span>';

                try {
                    const compressedData = getCompressedImageData(0.75, 720);

                    // Simpan ke galeri secara paralel/cepat dan buat QR langsung
                    const savePromise = persistStripToGallery('qr').catch((err) => {
                        if (gallerySyncStatus) {
                            gallerySyncStatus.textContent = '⚠ ' + err.message;
                        }
                    });

                    @if (\Illuminate\Support\Facades\Route::has('photobox.qr.upload'))
                        const response = await Promise.race([
                            fetch("{{ route('photobox.qr.upload') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    image_data: compressedData
                                })
                            }),
                            new Promise((_, reject) => setTimeout(() => reject(new Error('Timeout QR')), 8000))
                        ]);

                        const result = await response.json();
                        if (!response.ok || !result.success || !result.download_url) {
                            throw new Error('Gagal membuat QR Code');
                        }
                        const qrTargetUrl = result.download_url;
                    @else
                        const qrTargetUrl = "{{ route('gallery.index') }}";
                    @endif

                    qrContainer.innerHTML = '';
                    new QRCode(qrContainer, {
                        text: qrTargetUrl,
                        width: 200,
                        height: 200,
                        colorDark: "#240105",
                        colorLight: "#FFFFFF",
                        correctLevel: QRCode.CorrectLevel.L
                    });

                    qrDownloadBox.classList.remove('hidden');
                    qrDownloadBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

                    await savePromise;
                } catch (err) {
                    alert('Gagal membuat QR Code: ' + err.message);
                } finally {
                    btnGenerateQr.disabled = false;
                    btnGenerateQr.innerHTML = '<span class="text-xl">📱</span><span>QR Code</span>';
                }
            });

            btnCloseQr.addEventListener('click', () => {
                qrDownloadBox.classList.add('hidden');
            });

            initCamera();
            renderStripCanvas();
        });
    </script>
</x-app-layout>