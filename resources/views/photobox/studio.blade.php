<x-app-layout>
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
                <!-- KOLOM KIRI: KAMERA, TOMBOL AKSI LANGSUNG, & KONTROL (7 Kolom) -->
                <div class="lg:col-span-7 space-y-5">
                    <!-- Kotak Kamera dengan Rasio Tetap 4:3 Anti-Gepeng -->
                    <div class="relative w-full aspect-[4/3] bg-[#160002] rounded-2xl overflow-hidden border-2 border-[#D4AF37]/40 shadow-2xl">
                        <!-- Video Asli -->
                        <video id="webcam" autoplay playsinline muted
                               class="w-full h-full object-cover transform -scale-x-100 transition-all duration-200"></video>

                        <!-- Canvas Live Khusus Efek Kaca Cembung (Bulat Jalan) -->
                        <canvas id="fisheye-live-canvas"
                                class="hidden absolute inset-0 w-full h-full object-cover z-10"></canvas>

                        <!-- Overlay Hitungan Mundur -->
                        <div id="countdown-overlay"
                             class="hidden absolute inset-0 bg-black/50 backdrop-blur-[2px] flex flex-col items-center justify-center z-30">
                            <span id="countdown-number"
                                  class="text-7xl sm:text-8xl font-serif font-bold text-[#D4AF37] drop-shadow-lg animate-pulse">3</span>
                            <span id="shot-indicator"
                                  class="mt-3 text-xs uppercase tracking-[0.2em] text-[#FAF6F0]/90 bg-[#4A0404]/80 px-4 py-1.5 rounded-full border border-[#D4AF37]/30">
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

                    <!-- TOMBOL AKSI TEPAT DI BAWAH KAMERA: MULAI SESI ATAU PILIH DARI GALERI -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button type="button" id="btn-start-capture"
                                class="py-3.5 px-5 rounded-2xl font-bold text-xs sm:text-sm uppercase tracking-wider bg-gradient-to-r from-[#D4AF37] via-[#F3E5AB] to-[#D4AF37] text-[#240105] shadow-lg hover:brightness-110 active:scale-[0.99] transition flex items-center justify-center gap-2">
                            📸 Mulai Sesi Photobox
                        </button>

                        <button type="button" id="btn-upload-gallery"
                                class="py-3.5 px-5 rounded-2xl font-bold text-xs sm:text-sm uppercase tracking-wider bg-[#4A0404] hover:bg-[#6B0F1A] text-[#F3E5AB] border border-[#D4AF37]/50 shadow-lg active:scale-[0.99] transition flex items-center justify-center gap-2">
                            🖼️ Pilih Foto dari Galeri
                        </button>
                        <input type="file" id="gallery-file-input" accept="image/*" multiple class="hidden">
                    </div>

                    <div id="reset-bar" class="hidden">
                        <button type="button" id="btn-reset-photos"
                                class="w-full py-2.5 px-4 rounded-xl font-semibold text-xs uppercase tracking-wider border border-[#D4AF37]/40 text-[#F3E5AB] hover:bg-[#4A0404] transition">
                            ↺ Reset / Hapus Semua Jepretan
                        </button>
                    </div>

                    <!-- Pilihan 8 Filter Real-Time -->
                    <div class="bg-[#3B0208]/70 border border-[#D4AF37]/20 rounded-2xl p-4">
                        <label class="block text-xs uppercase tracking-widest text-[#D4AF37] font-semibold mb-3">
                            1. Pilih Efek Lensa & Filter
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5" id="filter-buttons">
                            <button type="button" data-filter="none"
                                    class="filter-btn active py-2.5 px-3 rounded-xl text-xs font-semibold border border-[#D4AF37] bg-[#D4AF37] text-[#240105] transition">
                                Normal
                            </button>
                            <button type="button" data-filter="fisheye"
                                    class="filter-btn py-2.5 px-3 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/60 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                🔮 Kaca Cembung
                            </button>
                            <button type="button" data-filter="glowing"
                                    class="filter-btn py-2.5 px-3 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/60 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                ✨ Soft Glowing
                            </button>
                            <button type="button" data-filter="vintage"
                                    class="filter-btn py-2.5 px-3 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/60 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                🎞️ Velvet Warm
                            </button>
                            <button type="button" data-filter="bw"
                                    class="filter-btn py-2.5 px-3 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/60 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                🖤 Classic Noir
                            </button>
                            <button type="button" data-filter="rose"
                                    class="filter-btn py-2.5 px-3 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/60 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                🌸 Rosé Blush
                            </button>
                            <button type="button" data-filter="cool"
                                    class="filter-btn py-2.5 px-3 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/60 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                ❄️ Cyber Cool
                            </button>
                            <button type="button" data-filter="retro90"
                                    class="filter-btn py-2.5 px-3 rounded-xl text-xs font-semibold border border-[#D4AF37]/30 bg-[#240105]/60 text-[#FAF6F0] hover:border-[#D4AF37] transition">
                                📼 Retro 90s
                            </button>
                        </div>
                    </div>

                    <!-- Pilihan Jumlah Strip, Warna Strip, Gaya Cetakan, & Stiker -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-[#3B0208]/70 border border-[#D4AF37]/20 rounded-2xl p-4">
                            <label for="strip_layout_select" class="block text-xs uppercase tracking-widest text-[#D4AF37] font-semibold mb-2">
                                2. Jumlah Foto & Warna Strip
                            </label>
                            <select id="strip_layout_select"
                                    class="w-full rounded-xl bg-[#240105] border border-[#D4AF37]/40 text-[#FAF6F0] text-sm px-3 py-2.5 focus:border-[#D4AF37] focus:ring-[#D4AF37]">
                                <option value="4" data-slots="4" data-bg="#4A0404" data-text="#F3E5AB">
                                    4 Foto (1 Kolom • Royal Maroon)
                                </option>
                                <option value="6" data-slots="6" data-bg="#4A0404" data-text="#F3E5AB">
                                    6 Foto (3 Kiri, 3 Kanan • Royal Maroon)
                                </option>
                                <option value="8" data-slots="8" data-bg="#4A0404" data-text="#F3E5AB">
                                    8 Foto (4 Kiri, 4 Kanan • Royal Maroon)
                                </option>
                                <option value="8-obsidian" data-slots="8" data-bg="#140709" data-text="#D4AF37">
                                    8 Foto (4 Kiri, 4 Kanan • Obsidian Gold)
                                </option>
                                <option value="8-cream" data-slots="8" data-bg="#FAF6F0" data-text="#4A0404">
                                    8 Foto (4 Kiri, 4 Kanan • Champagne Cream)
                                </option>
                                <option value="4-blush" data-slots="4" data-bg="#5C1324" data-text="#FADADD">
                                    4 Foto (1 Kolom • Rose Velvet)
                                </option>
                            </select>
                            <!-- Hidden ID template untuk dikirim ke controller -->
                            <input type="hidden" id="frame_template_id" value="{{ $templates->first()->id ?? 1 }}">
                        </div>

                        <div class="bg-[#3B0208]/70 border border-[#D4AF37]/20 rounded-2xl p-4">
                            <label for="frame_theme_style" class="block text-xs uppercase tracking-widest text-[#D4AF37] font-semibold mb-2">
                                3. Gaya Cetakan Strip
                            </label>
                            <select id="frame_theme_style"
                                    class="w-full rounded-xl bg-[#240105] border border-[#D4AF37]/40 text-[#FAF6F0] text-sm px-3 py-2.5 focus:border-[#D4AF37] focus:ring-[#D4AF37]">
                                <option value="luxury">👑 Royal Gold Frame</option>
                                <option value="filmstrip">🎞️ Vintage Film Strip 35mm</option>
                                <option value="polaroid">🤍 Classic White Polaroid</option>
                                <option value="sparkle">✨ Starlight & Ribbon</option>
                                <option value="magazine">📰 Velvet Magazine Cover</option>
                            </select>
                        </div>
                    </div>

                    <!-- Stiker & Judul -->
                    <div class="bg-[#3B0208]/70 border border-[#D4AF37]/20 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="sticker_select" class="block text-xs uppercase tracking-widest text-[#D4AF37] font-semibold mb-2">
                                4. Pilih Stiker Strip
                            </label>
                            <select id="sticker_select"
                                    class="w-full rounded-xl bg-[#240105] border border-[#D4AF37]/40 text-[#FAF6F0] text-sm px-3 py-2.5 focus:border-[#D4AF37] focus:ring-[#D4AF37]">
                                <option value="" data-emoji="">Tanpa Stiker</option>
                                <option value="✨" data-emoji="✨">✨ Gold Sparkles</option>
                                <option value="❤️" data-emoji="❤️">❤️ Velvet Hearts</option>
                                <option value="🎀" data-emoji="🎀">🎀 Coquette Ribbon</option>
                                <option value="👑" data-emoji="👑">👑 Royal Crown</option>
                                <option value="🦋" data-emoji="🦋">🦋 Aesthetic Butterfly</option>
                                <option value="🧸" data-emoji="🧸">🧸 Cute Teddy</option>
                                <option value="🍒" data-emoji="🍒">🍒 Sweet Cherry</option>
                                @foreach($stickers as $sticker)
                                    @if(!empty($sticker->icon))
                                        <option value="{{ $sticker->id }}" data-db-id="{{ $sticker->id }}" data-emoji="{{ $sticker->icon }}">
                                            {{ $sticker->icon }} {{ $sticker->name }}
                                        </option>
                                    @endif
                                @endforeach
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

                <!-- KOLOM KANAN: PRATINJAU HASIL STRIP CANVAS (5 Kolom) -->
                <div class="lg:col-span-5 bg-[#3B0208]/60 border border-[#D4AF37]/25 rounded-2xl p-6 flex flex-col items-center">
                    <div class="w-full flex items-center justify-between mb-4">
                        <span class="text-xs uppercase tracking-widest text-[#D4AF37] font-semibold">Live Strip Preview</span>
                        <span id="progress-text" class="text-xs text-[#F3E5AB]/80">0 / 4 Foto</span>
                    </div>

                    <!-- Canvas Hasil Cetakan Strip -->
                    <div class="w-full flex justify-center bg-[#160002]/80 p-4 rounded-xl border border-[#D4AF37]/15 overflow-auto max-h-[680px]">
                        <canvas id="photobox-canvas" class="max-w-full h-auto rounded shadow-2xl"></canvas>
                    </div>

                    <!-- Tombol Simpan ke Galeri & Download Lokal -->
                    <div id="action-buttons" class="hidden w-full mt-5 space-y-3">
                        <button type="button" id="btn-save-gallery"
                                class="w-full py-3.5 px-5 rounded-xl font-bold text-xs uppercase tracking-widest bg-[#D4AF37] text-[#240105] hover:bg-[#F3E5AB] shadow-lg transition">
                            ✨ Simpan ke Galeri Velvet
                        </button>
                        <button type="button" id="btn-download-local"
                                class="w-full py-3 px-5 rounded-xl font-semibold text-xs uppercase tracking-wider border border-[#D4AF37]/40 text-[#F3E5AB] hover:bg-[#4A0404] transition">
                            ⬇️ Unduh Langsung ke Perangkat
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- FOOTER COPYRIGHT -->
        <footer class="max-w-7xl mx-auto w-full mt-12 pt-6 border-t border-[#D4AF37]/20 text-center">
            <p class="text-xs tracking-wider text-[#F3E5AB]/70">
                &copy; 2026 <span class="text-[#D4AF37] font-semibold">Velvet Maroon Studio</span> • Created by <span class="text-[#FAF6F0] font-semibold">Muhammad Naufal</span>
            </p>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const video = document.getElementById('webcam');
            const fisheyeLiveCanvas = document.getElementById('fisheye-live-canvas');
            const fisheyeLiveCtx = fisheyeLiveCanvas.getContext('2d');

            const canvas = document.getElementById('photobox-canvas');
            const ctx = canvas.getContext('2d');

            const btnStart = document.getElementById('btn-start-capture');
            const btnUploadGallery = document.getElementById('btn-upload-gallery');
            const galleryFileInput = document.getElementById('gallery-file-input');
            const btnReset = document.getElementById('btn-reset-photos');
            const resetBar = document.getElementById('reset-bar');
            const btnToggleMirror = document.getElementById('btn-toggle-mirror');
            const btnSwitchCamera = document.getElementById('btn-switch-camera');
            const btnSaveGallery = document.getElementById('btn-save-gallery');
            const btnDownloadLocal = document.getElementById('btn-download-local');
            const actionButtons = document.getElementById('action-buttons');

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
            let fisheyeAnimFrame = null;

            const tempBuffer = document.createElement('canvas');
            const tempBufferCtx = tempBuffer.getContext('2d', { willReadFrequently: true });

            // Sinkronisasi tampilan mirror pada video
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

            // 1. Inisialisasi Kamera WebRTC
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

            // 2. Pengaturan Warna & Gaya Filter CSS
            function getCanvasFilterString(filterName) {
                switch (filterName) {
                    case 'glowing':
                        return 'brightness(1.14) contrast(1.05) saturate(1.18) blur(0.35px)';
                    case 'vintage':
                        return 'sepia(0.38) contrast(1.1) brightness(0.97) saturate(1.22)';
                    case 'bw':
                        return 'grayscale(1) contrast(1.28) brightness(1.02)';
                    case 'rose':
                        return 'sepia(0.22) hue-rotate(-25deg) saturate(1.35) brightness(1.06)';
                    case 'cool':
                        return 'hue-rotate(15deg) saturate(1.2) contrast(1.12) brightness(1.04)';
                    case 'retro90':
                        return 'sepia(0.25) contrast(1.22) saturate(1.45) brightness(0.95)';
                    case 'fisheye':
                        return 'contrast(1.12) saturate(1.22)';
                    default:
                        return 'none';
                }
            }

            // 3. Algoritma Efek Kaca Cembung Bulat (Radial Barrel Distortion + Bingkai Cermin Bulat)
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

                // Bingkai lingkaran cermin cembung & kilauan kaca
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

            // Loop Live Preview khusus saat mode Kaca Cembung aktif
            function startFisheyeLiveLoop() {
                if (fisheyeAnimFrame) cancelAnimationFrame(fisheyeAnimFrame);

                function loop() {
                    if (activeFilter !== 'fisheye') return;
                    if (video.readyState >= 2) {
                        renderConvexMirrorEffect(
                            video,
                            fisheyeLiveCanvas,
                            fisheyeLiveCtx,
                            360,
                            270,
                            isMirrored
                        );
                    }
                    fisheyeAnimFrame = requestAnimationFrame(loop);
                }
                loop();
            }

            // Event Tombol Filter
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.filter-btn').forEach(b => {
                        b.classList.remove('active', 'bg-[#D4AF37]', 'text-[#240105]', 'border-[#D4AF37]');
                        b.classList.add('bg-[#240105]/60', 'text-[#FAF6F0]', 'border-[#D4AF37]/30');
                    });

                    btn.classList.add('active', 'bg-[#D4AF37]', 'text-[#240105]', 'border-[#D4AF37]');
                    btn.classList.remove('bg-[#240105]/60', 'text-[#FAF6F0]', 'border-[#D4AF37]/30');

                    activeFilter = btn.dataset.filter;

                    if (activeFilter === 'fisheye') {
                        fisheyeLiveCanvas.classList.remove('hidden');
                        startFisheyeLiveLoop();
                    } else {
                        fisheyeLiveCanvas.classList.add('hidden');
                        if (fisheyeAnimFrame) cancelAnimationFrame(fisheyeAnimFrame);
                        video.style.filter = getCanvasFilterString(activeFilter);
                        applyVideoMirrorStyle();
                    }
                });
            });

            // 4. Fungsi Gambar Standar Anti-Gepeng (Center-Crop)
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

            // 5. Ambil 1 Jepretan Kamera ke Offscreen Canvas (Resolusi 640x480)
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
                }

                return shotCanvas;
            }

            // 6. Fitur Pilih Foto dari Galeri Perangkat
            btnUploadGallery.addEventListener('click', () => {
                galleryFileInput.click();
            });

            galleryFileInput.addEventListener('change', async (e) => {
                const files = Array.from(e.target.files);
                if (!files.length) return;

                const selectedOpt = stripLayoutSelect.options[stripLayoutSelect.selectedIndex];
                const maxSlots = parseInt(selectedOpt.dataset.slots || '4', 10);

                // Jika pilihan baru dimulai atau sudah penuh, reset dulu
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

                    // Foto dari galeri tidak di-mirror secara default agar teks/wajah tidak terbalik
                    const processedFrame = captureSingleShot(img, false);
                    capturedFrames.push(processedFrame);
                }

                galleryFileInput.value = '';
                renderStripCanvas();

                if (capturedFrames.length > 0) {
                    resetBar.classList.remove('hidden');
                    actionButtons.classList.remove('hidden');
                }
            });

            // 7. Render Strip Frame Lengkap (4 Foto = 1 Kolom; 6 Foto = 3 Kiri 3 Kanan; 8 Foto = 4 Kiri 4 Kanan)
            function renderStripCanvas() {
                const selectedOpt = stripLayoutSelect.options[stripLayoutSelect.selectedIndex];
                const slotCount = parseInt(selectedOpt.dataset.slots || '4', 10);
                const themeStyle = themeStyleSelect.value;

                // Warna dasar mengikuti pilihan Jumlah & Warna Strip (kecuali tema khusus)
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
                }

                const stickerOpt = stickerSelect.options[stickerSelect.selectedIndex];
                const stickerEmoji = stickerOpt ? stickerOpt.dataset.emoji : '';
                const customCaption = captionInput.value.trim();

                progressText.textContent = `${capturedFrames.length} / ${slotCount} Foto`;

                // 4 Foto = 1 kolom (4 baris) | 6 Foto = 2 kolom (3 kiri, 3 kanan) | 8 Foto = 2 kolom (4 kiri, 4 kanan)
                const cols = slotCount > 4 ? 2 : 1;
                const rows = Math.ceil(slotCount / cols);

                const sideMargin = themeStyle === 'filmstrip' ? 46 : 28;
                const headerH = themeStyle === 'magazine' ? 75 : 26;
                const footerH = themeStyle === 'polaroid' ? 115 : 95;
                const gap = themeStyle === 'filmstrip' ? 22 : 18;

                const slotW = cols === 1 ? 380 : 280;
                const slotH = Math.round(slotW * 0.75); // Selalu menjaga rasio 4:3 anti-gepeng

                canvas.width = sideMargin * 2 + cols * slotW + (cols - 1) * gap;
                canvas.height = headerH + rows * slotH + (rows - 1) * gap + footerH;

                // Latar Belakang Strip
                ctx.fillStyle = bgColor;
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                // DEKORASI GAYA CETAKAN
                if (themeStyle === 'filmstrip') {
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
                } else if (themeStyle === 'luxury' || themeStyle === 'sparkle') {
                    ctx.strokeStyle = bgColor === '#FAF6F0' ? '#4A0404' : '#D4AF37';
                    ctx.lineWidth = 3;
                    ctx.strokeRect(10, 10, canvas.width - 20, canvas.height - 20);
                }

                // Gambar Setiap Slot Foto (Pengisian Kolom Kiri Dulu Baru Kolom Kanan agar Rapi)
                for (let i = 0; i < slotCount; i++) {
                    const colIdx = Math.floor(i / rows); // 0 = Kolom Kiri (4 foto pertama), 1 = Kolom Kanan (4 foto berikutnya)
                    const rowIdx = i % rows;

                    const x = sideMargin + colIdx * (slotW + gap);
                    const y = headerH + rowIdx * (slotH + gap);

                    if (capturedFrames[i]) {
                        ctx.save();
                        ctx.beginPath();
                        ctx.roundRect(x, y, slotW, slotH, themeStyle === 'filmstrip' ? 4 : 10);
                        ctx.clip();
                        ctx.drawImage(capturedFrames[i], x, y, slotW, slotH);
                        ctx.restore();

                        ctx.strokeStyle = bgColor === '#FAF6F0' ? 'rgba(74, 4, 4, 0.2)' : 'rgba(212, 175, 55, 0.5)';
                        ctx.lineWidth = 2;
                        ctx.strokeRect(x, y, slotW, slotH);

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

                        // Stiker yang dipilih muncul di pojok kanan bawah setiap foto
                        if (stickerEmoji) {
                            ctx.font = '30px serif';
                            ctx.textAlign = 'left';
                            ctx.fillText(stickerEmoji, x + slotW - 40, y + slotH - 12);
                        }
                    } else {
                        ctx.fillStyle = bgColor === '#FAF6F0' ? 'rgba(74, 4, 4, 0.07)' : 'rgba(0, 0, 0, 0.35)';
                        ctx.fillRect(x, y, slotW, slotH);

                        ctx.strokeStyle = bgColor === '#FAF6F0' ? 'rgba(74, 4, 4, 0.25)' : 'rgba(212, 175, 55, 0.35)';
                        ctx.setLineDash([6, 6]);
                        ctx.strokeRect(x, y, slotW, slotH);
                        ctx.setLineDash([]);

                        ctx.fillStyle = textColor;
                        ctx.font = '600 14px sans-serif';
                        ctx.textAlign = 'center';
                        ctx.fillText(`POSE #${i + 1}`, x + slotW / 2, y + slotH / 2 + 5);

                        // Pratinjau stiker di slot kosong juga agar langsung terlihat saat dipilih
                        if (stickerEmoji) {
                            ctx.font = '24px serif';
                            ctx.fillText(stickerEmoji, x + slotW - 24, y + slotH - 12);
                        }
                    }
                }

                // Footer Branding & Caption di Bagian Bawah Strip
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
                ctx.fillStyle = bgColor === '#FAF6F0' ? '#6B0F1A' : 'rgba(243, 229, 171, 0.9)';
                const subText = customCaption || new Date().toLocaleDateString('id-ID', {
                    day: '2-digit', month: 'long', year: 'numeric'
                });
                ctx.fillText(subText, canvas.width / 2, footerStartY + 38);

                if (themeStyle === 'magazine') {
                    ctx.fillStyle = '#D4AF37';
                    const barStartX = canvas.width / 2 - 45;
                    for (let bx = 0; bx < 90; bx += 4) {
                        const bw = (bx % 8 === 0) ? 2 : 1;
                        ctx.fillRect(barStartX + bx, footerStartY + 48, bw, 14);
                    }
                }
            }

            // 8. Proses Hitung Mundur Otomatis & Ambil Semua Foto
            function sleep(ms) {
                return new Promise(resolve => setTimeout(resolve, ms));
            }

            async function startPhotoboxSequence() {
                if (isCapturing) return;
                if (!currentStream) {
                    alert('Kamera belum aktif. Silakan izinkan kamera atau gunakan tombol "Pilih Foto dari Galeri".');
                    return;
                }

                isCapturing = true;
                capturedFrames = [];
                actionButtons.classList.add('hidden');
                resetBar.classList.add('hidden');
                btnStart.disabled = true;
                btnStart.classList.add('opacity-50');

                const selectedOpt = stripLayoutSelect.options[stripLayoutSelect.selectedIndex];
                const totalShots = parseInt(selectedOpt.dataset.slots || '4', 10);

                renderStripCanvas();

                for (let shot = 1; shot <= totalShots; shot++) {
                    countdownOverlay.classList.remove('hidden');
                    shotIndicator.textContent = `Pose ${shot} dari ${totalShots}`;

                    for (let count = 3; count >= 1; count--) {
                        countdownNumber.textContent = count;
                        await sleep(850);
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
                btnStart.textContent = '📸 Foto Ulang Semua';
                resetBar.classList.remove('hidden');
                actionButtons.classList.remove('hidden');
            }

            btnStart.addEventListener('click', startPhotoboxSequence);

            btnReset.addEventListener('click', () => {
                capturedFrames = [];
                actionButtons.classList.add('hidden');
                resetBar.classList.add('hidden');
                btnStart.textContent = '📸 Mulai Sesi Photobox';
                renderStripCanvas();
            });

            // Perbarui preview SECARA INSTAN saat Jumlah & Warna Strip, Gaya Cetakan, Stiker, atau Caption diubah
            stripLayoutSelect.addEventListener('change', () => {
                const selectedOpt = stripLayoutSelect.options[stripLayoutSelect.selectedIndex];
                const newMax = parseInt(selectedOpt.dataset.slots || '4', 10);
                if (capturedFrames.length > newMax) {
                    capturedFrames = capturedFrames.slice(0, newMax);
                }
                renderStripCanvas();
            });
            themeStyleSelect.addEventListener('change', renderStripCanvas);
            stickerSelect.addEventListener('change', renderStripCanvas);
            captionInput.addEventListener('input', renderStripCanvas);

            // 9. Download Lokal Langsung ke HP/Laptop
            btnDownloadLocal.addEventListener('click', () => {
                const link = document.createElement('a');
                link.download = `VelvetBooth_${Date.now()}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
            });

            // 10. Simpan ke Database & Galeri Laravel
            btnSaveGallery.addEventListener('click', async () => {
                btnSaveGallery.disabled = true;
                btnSaveGallery.textContent = '⏳ Menyimpan ke Galeri...';

                const selectedStickerOpt = stickerSelect.options[stickerSelect.selectedIndex];
                const dbStickerId = selectedStickerOpt ? (selectedStickerOpt.dataset.dbId || null) : null;

                try {
                    const response = await fetch("{{ route('photobox.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            image_data: canvas.toDataURL('image/png'),
                            frame_template_id: frameTemplateIdInput.value,
                            sticker_id: dbStickerId,
                            title: titleInput.value.trim(),
                            caption_text: captionInput.value.trim(),
                            filter_used: activeFilter
                        })
                    });

                    const result = await response.json();

                    if (response.ok && result.success) {
                        window.location.href = result.redirect_url;
                    } else {
                        alert(result.message || 'Gagal menyimpan foto ke galeri.');
                        btnSaveGallery.disabled = false;
                        btnSaveGallery.textContent = '✨ Simpan ke Galeri Velvet';
                    }
                } catch (error) {
                    alert('Terjadi kesalahan koneksi saat menyimpan foto.');
                    btnSaveGallery.disabled = false;
                    btnSaveGallery.textContent = '✨ Simpan ke Galeri Velvet';
                }
            });

            // Jalankan saat halaman siap
            initCamera();
            renderStripCanvas();
        });
    </script>
</x-app-layout>