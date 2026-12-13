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
                               class="w-full h-full object-cover transform -scale-x-100 transition-transform duration-150"></video>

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
            let hasSavedCurrentSession = false;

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

            const THEME_PALETTES = {
                filmstrip: { bg: '#141414', text: '#F59E0B' },
                polaroid:  { bg: '#FAF6F0', text: '#3B0208' },
                magazine:  { bg: '#2B0106', text: '#D4AF37' },
                loveletter:{ bg: '#FFE4EC', text: '#9D174D' },
                scrapbook: { bg: '#F5EBE0', text: '#582F0E' },
                gatsby:    { bg: '#0D0B0E', text: '#EAB308' },
                disco:     { bg: '#090514', text: '#38BDF8' },
                botanical: { bg: '#132A1C', text: '#E9EDC9' },
                cinema:    { bg: '#3D0000', text: '#FACC15' },
                checker:   { bg: '#1F1F1F', text: '#FAF6F0' },
                museum:    { bg: '#F8FAFC', text: '#0F172A' },
                cyber:     { bg: '#020617', text: '#22D3EE' }
            };

            const FILTER_MAP = {
                flawless:  'brightness(1.13) contrast(1.03) saturate(1.14)',
                glowing:   'brightness(1.18) contrast(1.06) saturate(1.24)',
                glassskin: 'brightness(1.16) contrast(1.04) sepia(0.12) hue-rotate(-10deg) saturate(1.26)',
                bright:    'brightness(1.25) contrast(1.08) saturate(1.12)',
                natural:   'brightness(1.06) contrast(1.04) saturate(1.14)',
                champagne: 'brightness(1.14) sepia(0.22) saturate(1.25) contrast(1.06)',
                vintage:   'sepia(0.38) contrast(1.1) brightness(0.98) saturate(1.22)',
                bw:        'grayscale(1) contrast(1.28) brightness(1.04)',
                rose:      'sepia(0.2) hue-rotate(-22deg) saturate(1.36) brightness(1.08)',
                sunset:    'sepia(0.32) hue-rotate(-12deg) saturate(1.42) brightness(1.08) contrast(1.08)',
                cool:      'hue-rotate(16deg) saturate(1.22) contrast(1.12) brightness(1.06)',
                retro90:   'sepia(0.26) contrast(1.24) saturate(1.48) brightness(0.96)',
                fisheye:   'contrast(1.12) saturate(1.22)'
            };

            function resetSessionSaveFlag() {
                hasSavedCurrentSession = false;
                if (gallerySyncStatus) {
                    gallerySyncStatus.textContent = 'Otomatis tersimpan ke Galeri saat diunduh atau dibuatkan QR.';
                }
            }

            function getVideoTransformStyle() {
                const mirrorScale = isMirrored ? -1 : 1;
                const zoomScale = activeFilter === 'fisheye' ? 1.24 : 1;
                return `scale(${mirrorScale * zoomScale}, ${zoomScale})`;
            }

            function applyVideoStyle() {
                video.style.transform = getVideoTransformStyle();
                video.style.filter = FILTER_MAP[activeFilter] || 'none';
                video.style.borderRadius = activeFilter === 'fisheye' ? '9999px' : '0px';

                if (isMirrored) {
                    btnToggleMirror.textContent = '🪞 Mirror: ON';
                    btnToggleMirror.classList.add('bg-[#D4AF37]', 'text-[#240105]');
                    btnToggleMirror.classList.remove('bg-[#240105]/85', 'text-[#F3E5AB]');
                } else {
                    btnToggleMirror.textContent = '🪞 Mirror: OFF';
                    btnToggleMirror.classList.remove('bg-[#D4AF37]', 'text-[#240105]');
                    btnToggleMirror.classList.add('bg-[#240105]/85', 'text-[#F3E5AB]');
                }
            }

            btnToggleMirror.addEventListener('click', () => {
                isMirrored = !isMirrored;
                applyVideoStyle();
            });

            async function initCamera() {
                if (currentStream) {
                    currentStream.getTracks().forEach(track => track.stop());
                }
                try {
                    currentStream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode, width: { ideal: 960 }, height: { ideal: 720 } },
                        audio: false
                    });
                    video.srcObject = currentStream;
                    applyVideoStyle();
                } catch (err) {
                    document.getElementById('camera-status').textContent = 'Mode Galeri (Kamera Off)';
                }
            }

            btnSwitchCamera.addEventListener('click', () => {
                facingMode = (facingMode === 'user') ? 'environment' : 'user';
                isMirrored = (facingMode === 'user');
                initCamera();
            });

            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.filter-btn').forEach(b => {
                        b.classList.remove('active', 'bg-[#D4AF37]', 'text-[#240105]', 'border-[#D4AF37]');
                        b.classList.add('bg-[#240105]/70', 'text-[#FAF6F0]', 'border-[#D4AF37]/30');
                    });
                    btn.classList.add('active', 'bg-[#D4AF37]', 'text-[#240105]', 'border-[#D4AF37]');
                    btn.classList.remove('bg-[#240105]/70', 'text-[#FAF6F0]', 'border-[#D4AF37]/30');

                    activeFilter = btn.dataset.filter;
                    applyVideoStyle();
                });
            });

            function drawImageCover(targetCtx, sourceElement, x, y, w, h, mirror = true, isFisheye = false) {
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
                if (isFisheye) {
                    targetCtx.fillStyle = '#120608';
                    targetCtx.fillRect(x, y, w, h);
                    const cx = x + w / 2;
                    const cy = y + h / 2;
                    const r = Math.min(w, h) * 0.46;
                    targetCtx.beginPath();
                    targetCtx.arc(cx, cy, r, 0, Math.PI * 2);
                    targetCtx.clip();
                }

                if (mirror) {
                    targetCtx.translate(x + w, y);
                    targetCtx.scale(-1, 1);
                    targetCtx.drawImage(sourceElement, sx, sy, sWidth, sHeight, 0, 0, w, h);
                } else {
                    targetCtx.drawImage(sourceElement, sx, sy, sWidth, sHeight, x, y, w, h);
                }

                if (isFisheye) {
                    targetCtx.restore();
                    targetCtx.save();
                    targetCtx.beginPath();
                    targetCtx.arc(x + w / 2, y + h / 2, Math.min(w, h) * 0.46, 0, Math.PI * 2);
                    targetCtx.lineWidth = 3;
                    targetCtx.strokeStyle = '#D4AF37';
                    targetCtx.stroke();
                }
                targetCtx.restore();
            }

            function captureSingleShot(sourceEl = video, mirrorFlag = isMirrored) {
                const shotCanvas = document.createElement('canvas');
                shotCanvas.width = 480;
                shotCanvas.height = 360;
                const shotCtx = shotCanvas.getContext('2d');

                shotCtx.filter = FILTER_MAP[activeFilter] || 'none';
                drawImageCover(shotCtx, sourceEl, 0, 0, 480, 360, mirrorFlag, activeFilter === 'fisheye');
                shotCtx.filter = 'none';
                return shotCanvas;
            }

            btnUploadGallery.addEventListener('click', () => galleryFileInput.click());

            galleryFileInput.addEventListener('change', async (e) => {
                const files = Array.from(e.target.files);
                if (!files.length) return;

                const selectedOpt = stripLayoutSelect.options[stripLayoutSelect.selectedIndex];
                const maxSlots = parseInt(selectedOpt.dataset.slots || '4', 10);
                if (capturedFrames.length >= maxSlots) capturedFrames = [];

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
                    capturedFrames.push(captureSingleShot(img, false));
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
                    { px: x + 6, py: y + 24, size: 22, rot: -0.2 },
                    { px: x + w * 0.45, py: y + 18, size: 17, rot: 0.15 },
                    { px: x + w - 30, py: y + 26, size: 23, rot: 0.2 },
                    { px: x + 4, py: y + h * 0.52, size: 18, rot: -0.15 },
                    { px: x + w - 24, py: y + h * 0.52, size: 19, rot: 0.18 },
                    { px: x + 8, py: y + h - 10, size: 22, rot: 0.15 },
                    { px: x + w * 0.5, py: y + h - 8, size: 17, rot: -0.1 },
                    { px: x + w - 32, py: y + h - 10, size: 24, rot: -0.2 }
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

                const palette = THEME_PALETTES[themeStyle] || {
                    bg: selectedOpt.dataset.bg || '#4A0404',
                    text: selectedOpt.dataset.text || '#F3E5AB'
                };
                const bgColor = palette.bg;
                const textColor = palette.text;

                const stickerPack = stickerSelect.value;
                const customCaption = captionInput.value.trim();

                progressText.textContent = `${capturedFrames.length} / ${slotCount} Foto`;

                const cols = slotCount > 4 ? 2 : 1;
                const rows = Math.ceil(slotCount / cols);
                const sideMargin = themeStyle === 'filmstrip' ? 44 : 28;
                const headerH = ['magazine', 'cinema', 'loveletter', 'museum'].includes(themeStyle) ? 74 : 26;
                const footerH = ['polaroid', 'museum'].includes(themeStyle) ? 110 : 94;
                const gap = themeStyle === 'filmstrip' ? 20 : 16;

                const slotW = cols === 1 ? 360 : 260;
                const slotH = Math.round(slotW * 0.75);

                canvas.width = sideMargin * 2 + cols * slotW + (cols - 1) * gap;
                canvas.height = headerH + rows * slotH + (rows - 1) * gap + footerH;

                ctx.fillStyle = bgColor;
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                const isLightBg = ['#FAF6F0', '#FFE4EC', '#F5EBE0', '#F8FAFC'].includes(bgColor);

                if (themeStyle === 'filmstrip') {
                    ctx.fillStyle = '#FAF6F0';
                    for (let hy = 18; hy < canvas.height - 18; hy += 36) {
                        ctx.beginPath();
                        ctx.roundRect(14, hy, 13, 19, 4);
                        ctx.roundRect(canvas.width - 27, hy, 13, 19, 4);
                        ctx.fill();
                    }
                } else if (themeStyle === 'magazine') {
                    ctx.fillStyle = '#D4AF37';
                    ctx.textAlign = 'center';
                    ctx.font = 'bold 25px Georgia, serif';
                    ctx.fillText('VOGUE • VELVET', canvas.width / 2, 40);
                    ctx.font = '10px sans-serif';
                    ctx.fillStyle = '#F3E5AB';
                    ctx.fillText('EXCLUSIVE EDITION  |  ISSUE NO. 2026  |  PRIVATE STUDIO', canvas.width / 2, 58);
                } else if (themeStyle === 'loveletter') {
                    ctx.fillStyle = '#BE185D';
                    ctx.textAlign = 'center';
                    ctx.font = 'bold 19px Georgia, serif';
                    ctx.fillText('💌 XOXO • LOVE NOTES 💌', canvas.width / 2, 40);
                    ctx.font = '11px sans-serif';
                    ctx.fillText('Sealed with a kiss • Velvet Maroon Edition', canvas.width / 2, 58);
                } else if (themeStyle === 'cinema') {
                    ctx.fillStyle = '#FACC15';
                    ctx.textAlign = 'center';
                    ctx.font = 'bold 19px monospace';
                    ctx.fillText('🎟️ VIP ADMIT ONE • PREMIERE 🎟️', canvas.width / 2, 40);
                    ctx.font = '10px monospace';
                    ctx.fillText('ROW A  •  SEAT 01  •  VELVET CINEMA 2026', canvas.width / 2, 58);
                } else if (themeStyle === 'museum') {
                    ctx.fillStyle = '#0F172A';
                    ctx.textAlign = 'center';
                    ctx.font = 'bold 17px Georgia, serif';
                    ctx.fillText('VELVET GALLERY EXHIBITION', canvas.width / 2, 40);
                    ctx.font = '10px monospace';
                    ctx.fillStyle = '#64748B';
                    ctx.fillText('ARCHIVE COLLECTION  •  CURATED BY MUHAMMAD NAUFAL', canvas.width / 2, 58);
                } else if (themeStyle === 'botanical') {
                    ctx.font = '19px serif';
                    ctx.fillText('🌿', 16, 28);
                    ctx.fillText('🌿', canvas.width - 36, 28);
                    ctx.fillText('🌺', 16, canvas.height - 16);
                    ctx.fillText('🌺', canvas.width - 36, canvas.height - 16);
                }

                ctx.strokeStyle = themeStyle === 'cyber' ? '#22D3EE' : (themeStyle === 'gatsby' ? '#EAB308' : (isLightBg ? '#4A0404' : '#D4AF37'));
                ctx.lineWidth = 2.5;
                ctx.strokeRect(10, 10, canvas.width - 20, canvas.height - 20);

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

                        ctx.strokeStyle = 'rgba(212, 175, 55, 0.55)';
                        ctx.lineWidth = 2;
                        ctx.strokeRect(x, y, slotW, slotH);

                        if (themeStyle === 'scrapbook') {
                            ctx.save();
                            ctx.fillStyle = 'rgba(217, 119, 6, 0.55)';
                            ctx.translate(x + slotW / 2, y);
                            ctx.rotate(-0.05);
                            ctx.fillRect(-35, -7, 70, 14);
                            ctx.restore();
                        } else if (themeStyle === 'filmstrip') {
                            ctx.fillStyle = '#F59E0B';
                            ctx.font = 'bold 10px monospace';
                            ctx.textAlign = 'left';
                            ctx.fillText(`◀ 0${i + 1}A  KODAK VELVET 400`, x + 4, y - 5);
                        } else if (themeStyle === 'sparkle') {
                            ctx.font = '20px serif';
                            ctx.textAlign = 'left';
                            ctx.fillText('✨', x + 8, y + 24);
                            ctx.fillText('🎀', x + slotW - 30, y + 24);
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
                    }

                    if (stickerPack) {
                        drawHebohStickers(ctx, x, y, slotW, slotH, stickerPack, i);
                    }
                }

                const footerStartY = canvas.height - footerH + 22;
                ctx.textAlign = 'center';
                ctx.fillStyle = textColor;
                ctx.font = 'bold 19px Georgia, serif';
                ctx.fillText(themeStyle === 'magazine' ? 'COVER STAR EDITION' : 'VELVET BOOTH', canvas.width / 2, footerStartY + 12);

                ctx.font = '12px sans-serif';
                ctx.fillStyle = isLightBg ? '#6B0F1A' : 'rgba(243, 229, 171, 0.92)';
                const subText = customCaption || new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
                ctx.fillText(subText, canvas.width / 2, footerStartY + 36);
            }

            const sleep = (ms) => new Promise(resolve => setTimeout(resolve, ms));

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

                    capturedFrames.push(captureSingleShot(video, isMirrored));
                    renderStripCanvas();

                    if (shot < totalShots) await sleep(650);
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

            [stripLayoutSelect, themeStyleSelect, stickerSelect, captionInput].forEach(el => {
                el.addEventListener(el.tagName === 'INPUT' ? 'input' : 'change', () => {
                    if (el === stripLayoutSelect) {
                        const newMax = parseInt(stripLayoutSelect.options[stripLayoutSelect.selectedIndex].dataset.slots || '4', 10);
                        if (capturedFrames.length > newMax) capturedFrames = capturedFrames.slice(0, newMax);
                    }
                    qrDownloadBox.classList.add('hidden');
                    resetSessionSaveFlag();
                    renderStripCanvas();
                });
            });

            function getCompressedImageData(quality = 0.72, maxWidth = 680) {
                if (canvas.width <= maxWidth) {
                    return canvas.toDataURL('image/jpeg', quality);
                }
                const scale = maxWidth / canvas.width;
                const smallCanvas = document.createElement('canvas');
                smallCanvas.width = maxWidth;
                smallCanvas.height = Math.round(canvas.height * scale);
                smallCanvas.getContext('2d').drawImage(canvas, 0, 0, smallCanvas.width, smallCanvas.height);
                return smallCanvas.toDataURL('image/jpeg', quality);
            }

            async function persistStripToGallery(sourceAction) {
                if (hasSavedCurrentSession) return true;

                const response = await fetch("{{ route('photobox.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        image_data: getCompressedImageData(0.72, 680),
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
                    if (gallerySyncStatus) gallerySyncStatus.textContent = '✓ Tersimpan ke Galeri.';
                    return true;
                }
                throw new Error(result.message || 'Gagal menyimpan ke galeri.');
            }

            btnDownloadLocal.addEventListener('click', async () => {
                if (btnDownloadLocal.dataset.busy === '1') return;
                btnDownloadLocal.dataset.busy = '1';

                const fileName = `VelvetBooth_${Date.now()}.png`;
                canvas.toBlob(async (blob) => {
                    if (blob) {
                        const blobUrl = URL.createObjectURL(blob);
                        const link = document.createElement('a');
                        link.href = blobUrl;
                        link.download = fileName;
                        document.body.appendChild(link);
                        link.click();
                        link.remove();
                        setTimeout(() => URL.revokeObjectURL(blobUrl), 4000);
                    }

                    try {
                        await persistStripToGallery('direct');
                    } catch (err) {
                        if (gallerySyncStatus) gallerySyncStatus.textContent = '⚠ ' + err.message;
                    } finally {
                        btnDownloadLocal.dataset.busy = '0';
                    }
                }, 'image/png');
            });

           btnGenerateQr.addEventListener('click', async () => {
                if (btnGenerateQr.disabled) return;
                btnGenerateQr.disabled = true;
                btnGenerateQr.innerHTML = '<span class="text-xl">⏳</span><span>Membuat QR...</span>';

                let qrTargetUrl = "{{ route('gallery.index') }}";

                try {
                    const savePromise = persistStripToGallery('qr').catch((err) => {
                        if (gallerySyncStatus) gallerySyncStatus.textContent = '⚠ ' + err.message;
                    });

                    @if (\Illuminate\Support\Facades\Route::has('photobox.qr.upload'))
                        const controller = new AbortController();
                        const timerId = setTimeout(() => controller.abort(), 12000);

                        try {
                            const response = await fetch("{{ route('photobox.qr.upload') }}", {
                                method: 'POST',
                                signal: controller.signal,
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    image_data: getCompressedImageData(0.6, 480)
                                })
                            });

                            const result = await response.json();
                            if (response.ok && result.success && result.download_url) {
                                qrTargetUrl = result.download_url;
                            }
                        } catch (uploadErr) {
                            // Jika upload QR lambat/timeout, tetap gunakan URL galeri agar QR tetap muncul
                            console.warn('QR upload fallback ke galeri:', uploadErr.message);
                        } finally {
                            clearTimeout(timerId);
                        }
                    @endif

                    qrContainer.innerHTML = '';
                    new QRCode(qrContainer, {
                        text: qrTargetUrl,
                        width: 190,
                        height: 190,
                        colorDark: "#240105",
                        colorLight: "#FFFFFF",
                        correctLevel: QRCode.CorrectLevel.L
                    });

                    qrDownloadBox.classList.remove('hidden');
                    qrDownloadBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    await savePromise;
                } finally {
                    btnGenerateQr.disabled = false;
                    btnGenerateQr.innerHTML = '<span class="text-xl">📱</span><span>QR Code</span>';
                }
            });

            btnCloseQr.addEventListener('click', () => qrDownloadBox.classList.add('hidden'));

            initCamera();
            renderStripCanvas();
        });
    </script>
</x-app-layout>