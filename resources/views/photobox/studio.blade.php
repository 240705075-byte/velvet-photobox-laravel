<x-app-layout>
    <div class="min-h-screen bg-[#FAF6F0] py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header Studio -->
            <div class="text-center mb-8">
                <span class="px-4 py-1.5 rounded-full text-xs font-semibold tracking-[0.2em] uppercase bg-[#3B0208] text-[#D4AF37] border border-[#D4AF37]/60 shadow">
                    ✦ Luxury Digital Photobooth ✦
                </span>
                <h1 class="mt-3 font-serif text-3xl sm:text-4xl font-bold text-[#3B0208]">
                    Velvet Maroon Studio
                </h1>
                <p class="mt-1 text-sm text-stone-600">
                    Pilih template 4, 6, atau 8 strip • Kamera live atau unggah galeri • Filter putih glowing & kaca cembung
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- KOLOM KIRI (7 Kolom): Kontrol, Kamera/Upload, Filter, & Pilihan Template -->
                <div class="lg:col-span-7 space-y-6">

                    <!-- 1. PILIH TEMPLATE FRAME -->
                    <div class="bg-white rounded-3xl shadow-md border border-[#4A0404]/15 p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                            <h2 class="font-serif text-lg font-bold text-[#3B0208]">1. Pilih Template & Jumlah Strip</h2>
                            <!-- Filter Tab Strip Count -->
                            <div class="flex gap-1.5 bg-[#FAF6F0] p-1 rounded-xl border border-stone-200">
                                <button type="button" onclick="filterTemplates('all', this)" class="tpl-tab px-3 py-1 rounded-lg text-xs font-semibold bg-[#4A0404] text-[#F3E5AB] transition">Semua</button>
                                <button type="button" onclick="filterTemplates('4', this)" class="tpl-tab px-3 py-1 rounded-lg text-xs font-semibold text-stone-700 hover:bg-stone-200 transition">4 Strip</button>
                                <button type="button" onclick="filterTemplates('6', this)" class="tpl-tab px-3 py-1 rounded-lg text-xs font-semibold text-stone-700 hover:bg-stone-200 transition">6 Strip</button>
                                <button type="button" onclick="filterTemplates('8', this)" class="tpl-tab px-3 py-1 rounded-lg text-xs font-semibold text-stone-700 hover:bg-stone-200 transition">8 Strip</button>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-64 overflow-y-auto pr-1" id="template-list">
                            @foreach($templates as $index => $tpl)
                                <div onclick="selectTemplate({{ json_encode($tpl) }}, this)"
                                     data-strip="{{ $tpl->strip_count }}"
                                     class="template-card cursor-pointer rounded-2xl p-3.5 border-2 transition flex flex-col justify-between {{ $index === 0 ? 'border-[#D4AF37] bg-[#4A0404]/5 ring-2 ring-[#D4AF37]/40' : 'border-stone-200 hover:border-[#4A0404]/40' }}">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full bg-[#3B0208] text-[#F3E5AB]">
                                            {{ $tpl->strip_count }} Strip ({{ $tpl->layout_type }})
                                        </span>
                                        <span class="w-5 h-5 rounded-full border-2 shadow-inner" style="background-color: {{ $tpl->bg_color }}; border-color: {{ $tpl->border_color }};"></span>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-stone-800 line-clamp-1">{{ $tpl->name }}</p>
                                        <p class="text-[11px] text-stone-500">{{ $tpl->category }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- 2. AREA KAMERA LIVE & UNGGAH GALERI -->
                    <div class="bg-gradient-to-b from-[#3B0208] to-[#240105] rounded-3xl shadow-2xl border-2 border-[#D4AF37]/50 p-6 text-[#FAF6F0]">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                            <h2 class="font-serif text-lg font-bold text-[#F3E5AB]">2. Studio Kamera & Filter</h2>

                            <!-- Mode Switcher: Kamera vs Upload -->
                            <div class="flex bg-[#180103] p-1 rounded-xl border border-[#D4AF37]/30">
                                <button type="button" id="btn-mode-camera" onclick="switchInputMode('camera')" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-[#D4AF37] text-[#3B0208] transition">
                                    📷 Kamera Live
                                </button>
                                <button type="button" id="btn-mode-upload" onclick="switchInputMode('upload')" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-rose-200 hover:text-white transition">
                                    🖼️ Unggah Galeri
                                </button>
                            </div>
                        </div>

                        <!-- MODE A: KAMERA LIVE -->
                        <div id="camera-section">
                            <div class="relative w-full aspect-[4/3] bg-black rounded-2xl overflow-hidden border-2 border-[#D4AF37]/60 shadow-inner">
                                <video id="webcam-video" autoplay playsinline class="hidden"></video>
                                <canvas id="live-preview-canvas" class="w-full h-full object-cover"></canvas>

                                <!-- Overlay Countdown Timer -->
                                <div id="countdown-overlay" class="hidden absolute inset-0 bg-black/45 flex items-center justify-center">
                                    <span id="countdown-number" class="font-serif text-8xl font-bold text-[#D4AF37] drop-shadow-[0_4px_12px_rgba(0,0,0,0.9)] animate-ping">3</span>
                                </div>

                                <!-- Efek Flash Putih saat Jepret -->
                                <div id="flash-overlay" class="hidden absolute inset-0 bg-white opacity-95 transition-opacity duration-300"></div>

                                <!-- Indikator Slot Aktif -->
                                <div class="absolute top-3 left-3 bg-black/65 backdrop-blur-sm px-3.5 py-1 rounded-full text-xs text-[#F3E5AB] border border-[#D4AF37]/50">
                                    Target Slot: <strong id="active-slot-label" class="text-[#D4AF37]">Foto #1</strong>
                                </div>
                            </div>

                            <!-- Pilihan Filter Kamera -->
                            <div class="mt-5">
                                <label class="block text-xs uppercase tracking-wider text-rose-200 mb-2 font-semibold">✨ Pilih Filter Kamera:</label>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                    <button type="button" onclick="setFilter('normal', this)" class="filter-btn px-2.5 py-2 rounded-xl text-xs font-semibold bg-[#D4AF37] text-[#3B0208] border border-[#D4AF37] transition">
                                        Normal
                                    </button>
                                    <button type="button" onclick="setFilter('glowing', this)" class="filter-btn px-2.5 py-2 rounded-xl text-xs font-semibold bg-[#4A0404] text-rose-100 border border-[#D4AF37]/30 hover:border-[#D4AF37] transition">
                                        ✨ Putih Glowing
                                    </button>
                                    <button type="button" onclick="setFilter('porcelain', this)" class="filter-btn px-2.5 py-2 rounded-xl text-xs font-semibold bg-[#4A0404] text-rose-100 border border-[#D4AF37]/30 hover:border-[#D4AF37] transition">
                                        🤍 Soft Bright
                                    </button>
                                    <button type="button" onclick="setFilter('fisheye', this)" class="filter-btn px-2.5 py-2 rounded-xl text-xs font-semibold bg-[#4A0404] text-rose-100 border border-[#D4AF37]/30 hover:border-[#D4AF37] transition">
                                        🔮 Kaca Cembung
                                    </button>
                                    <button type="button" onclick="setFilter('glowing_fisheye', this)" class="filter-btn px-2.5 py-2 rounded-xl text-xs font-semibold bg-[#4A0404] text-rose-100 border border-[#D4AF37]/30 hover:border-[#D4AF37] transition">
                                        🌟 Cembung Glow
                                    </button>
                                    <button type="button" onclick="setFilter('vintage', this)" class="filter-btn px-2.5 py-2 rounded-xl text-xs font-semibold bg-[#4A0404] text-rose-100 border border-[#D4AF37]/30 hover:border-[#D4AF37] transition">
                                        🎞️ Vintage Warm
                                    </button>
                                    <button type="button" onclick="setFilter('noir', this)" class="filter-btn px-2.5 py-2 rounded-xl text-xs font-semibold bg-[#4A0404] text-rose-100 border border-[#D4AF37]/30 hover:border-[#D4AF37] transition">
                                        🖤 Classic Noir
                                    </button>
                                    <button type="button" onclick="setFilter('maroon_tint', this)" class="filter-btn px-2.5 py-2 rounded-xl text-xs font-semibold bg-[#4A0404] text-rose-100 border border-[#D4AF37]/30 hover:border-[#D4AF37] transition">
                                        🍷 Maroon Rose
                                    </button>
                                </div>
                            </div>

                            <!-- Kontrol Aksi Kamera -->
                            <div class="mt-5 pt-4 border-t border-[#D4AF37]/25 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <button type="button" onclick="toggleMirror()" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-[#4A0404] border border-[#D4AF37]/40 text-[#F3E5AB] hover:bg-[#5C0A14] transition">
                                        ⇄ Mirror
                                    </button>
                                    <select id="timer-select" class="rounded-xl text-xs font-semibold bg-[#4A0404] border border-[#D4AF37]/40 text-[#F3E5AB] py-2 px-3">
                                        <option value="0">Tanpa Timer</option>
                                        <option value="3" selected>Timer 3 Detik</option>
                                        <option value="5">Timer 5 Detik</option>
                                    </select>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button type="button" onclick="captureSinglePhoto()" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-[#FAF6F0] text-[#3B0208] hover:bg-white shadow transition">
                                        📸 Jepret 1 Foto
                                    </button>
                                    <button type="button" id="btn-auto-shoot" onclick="startAutoSession()" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-gradient-to-r from-[#D4AF37] to-[#F3E5AB] text-[#3B0208] hover:brightness-105 shadow-lg transition">
                                        🎬 Mulai Sesi Otomatis
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- MODE B: UNGGAH DARI GALERI -->
                        <div id="upload-section" class="hidden py-6">
                            <div class="border-2 border-dashed border-[#D4AF37]/60 rounded-2xl p-8 text-center bg-[#4A0404]/50">
                                <span class="text-4xl">🖼️</span>
                                <h3 class="mt-2 font-serif text-lg font-bold text-[#F3E5AB]">Unggah Foto dari Perangkat</h3>
                                <p class="text-xs text-rose-200 mt-1 mb-4">
                                    Pilih sekaligus beberapa foto (maksimal sesuai jumlah strip) atau satu per satu. Filter terpilih juga akan otomatis diterapkan!
                                </p>
                                <input type="file" id="gallery-file-input" accept="image/*" multiple onchange="handleGalleryUpload(event)"
                                       class="block w-full text-xs text-rose-200 file:mr-4 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#D4AF37] file:text-[#3B0208] hover:file:bg-[#F3E5AB] cursor-pointer max-w-sm mx-auto" />
                            </div>
                        </div>
                    </div>

                    <!-- 3. SLOT FOTO TERAMBIL (UNTUK RETAKE / HAPUS PER SLOT) -->
                    <div class="bg-white rounded-3xl shadow-md border border-[#4A0404]/15 p-6">
                        <div class="flex items-center justify-between mb-2">
                            <h2 class="font-serif text-lg font-bold text-[#3B0208]">3. Slot Foto (<span id="filled-count">0</span>/<span id="total-slot-count">4</span>)</h2>
                            <button type="button" onclick="resetAllSlots()" class="text-xs font-semibold text-rose-700 hover:underline">
                                Reset Semua Foto
                            </button>
                        </div>
                        <p class="text-xs text-stone-500 mb-3">Klik salah satu kotak slot di bawah jika ingin mengulang jepretan pada posisi tertentu.</p>
                        <div id="slots-grid" class="grid grid-cols-4 gap-3">
                            <!-- Diisi otomatis via JavaScript -->
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN (5 Kolom): LIVE PREVIEW HASIL STRIP & SIMPAN -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white rounded-3xl shadow-xl border-2 border-[#D4AF37]/60 p-6 sticky top-6">
                        <h2 class="font-serif text-xl font-bold text-[#3B0208] text-center mb-4">
                            ✨ Preview Hasil Photostrip
                        </h2>

                        <!-- Canvas Hasil Akhir Photostrip -->
                        <div class="flex justify-center bg-[#F3EFEA] p-5 rounded-2xl border border-stone-200 overflow-auto max-h-[540px]">
                            <canvas id="final-strip-canvas" class="shadow-2xl max-w-full h-auto rounded"></canvas>
                        </div>

                        <!-- Kustomisasi Teks & Stiker -->
                        <div class="mt-5 space-y-3.5">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#3B0208] mb-1">Judul Kenangan (Untuk Galeri Akun)</label>
                                <input type="text" id="photo-title" placeholder="Contoh: Graduation Night 2026"
                                       class="w-full rounded-xl border-stone-300 text-sm focus:border-[#4A0404] focus:ring-[#4A0404]">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#3B0208] mb-1">Teks Footer pada Strip Foto</label>
                                <input type="text" id="strip-caption" placeholder="VELVET BOOTH • 13.12.2026" oninput="renderFinalStrip()"
                                       class="w-full rounded-xl border-stone-300 text-sm focus:border-[#4A0404] focus:ring-[#4A0404]">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#3B0208] mb-1">Pilih Stiker Hiasan Strip</label>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($stickers as $sIdx => $stk)
                                        <button type="button" onclick="selectSticker('{{ $stk->id }}', '{{ $stk->emoji_or_path }}', this)"
                                                class="sticker-btn px-3 py-1.5 rounded-xl text-xs font-semibold border transition {{ $sIdx === 0 ? 'bg-[#4A0404] text-[#F3E5AB] border-[#D4AF37]' : 'bg-stone-50 text-stone-700 border-stone-200 hover:border-[#4A0404]' }}">
                                            {{ $stk->emoji_or_path ?: '🚫' }} {{ $stk->name }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Download & Simpan ke Database -->
                        <div class="mt-6 grid grid-cols-2 gap-3">
                            <button type="button" onclick="downloadStrip()"
                                    class="w-full py-3 px-4 rounded-xl font-bold text-sm bg-[#FAF6F0] text-[#3B0208] border-2 border-[#4A0404] hover:bg-[#4A0404] hover:text-[#F3E5AB] transition flex items-center justify-center gap-2">
                                ⬇️ Download PNG
                            </button>

                            <button type="button" id="btn-save-db" onclick="saveStripToDatabase()"
                                    class="w-full py-3 px-4 rounded-xl font-bold text-sm bg-gradient-to-r from-[#4A0404] via-[#6B0F1A] to-[#4A0404] text-[#F3E5AB] border border-[#D4AF37] hover:brightness-110 shadow-lg transition flex items-center justify-center gap-2">
                                💾 Simpan ke Galeri
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT ENGINE PHOTOBOX (KAMERA, FILTER GLOWING, KACA CEMBUNG, LUXURY STRIP RENDERER) -->
    <script>
        let currentTemplate = @json($templates->first());
        let selectedStickerId = "{{ $stickers->first()->id ?? '' }}";
        let selectedStickerEmoji = "{{ $stickers->first()->emoji_or_path ?? '' }}";
        let capturedPhotos = [];
        let activeSlotIndex = 0;
        let currentFilter = 'normal';
        let isMirrored = true;
        let inputMode = 'camera';
        let isAutoShooting = false;

        const video = document.getElementById('webcam-video');
        const previewCanvas = document.getElementById('live-preview-canvas');
        const previewCtx = previewCanvas.getContext('2d', { willReadFrequently: true });
        const finalCanvas = document.getElementById('final-strip-canvas');
        const finalCtx = finalCanvas.getContext('2d');

        document.addEventListener('DOMContentLoaded', () => {
            initWebcam();
            initSlots(parseInt(currentTemplate.strip_count));
            renderFinalStrip();
        });

        // 1. AKSES WEBCAM
        async function initWebcam() {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: { width: { ideal: 1280 }, height: { ideal: 960 }, facingMode: 'user' },
                    audio: false
                });
                video.srcObject = stream;
                video.onloadedmetadata = () => {
                    previewCanvas.width = 640;
                    previewCanvas.height = 480;
                    requestAnimationFrame(processLiveVideo);
                };
            } catch (err) {
                console.warn("Kamera tidak ditemukan atau izin ditolak:", err);
                switchInputMode('upload');
            }
        }

        // 2. LOOP RENDER KAMERA + FILTER + EFEK KACA CEMBUNG REAL-TIME
        function processLiveVideo() {
            if (video.readyState === video.HAVE_ENOUGH_DATA && inputMode === 'camera') {
                const w = previewCanvas.width;
                const h = previewCanvas.height;

                previewCtx.save();
                if (isMirrored) {
                    previewCtx.translate(w, 0);
                    previewCtx.scale(-1, 1);
                }

                previewCtx.filter = getCanvasFilterString(currentFilter);
                previewCtx.drawImage(video, 0, 0, w, h);
                previewCtx.restore();

                if (currentFilter === 'fisheye' || currentFilter === 'glowing_fisheye') {
                    applyConvexMirrorEffect(previewCtx, w, h, 0.55);
                }
            }
            requestAnimationFrame(processLiveVideo);
        }

        function getCanvasFilterString(filterName) {
            switch (filterName) {
                case 'glowing':
                case 'glowing_fisheye':
                    return 'brightness(1.18) contrast(1.04) saturate(1.12) sepia(0.06)';
                case 'porcelain':
                    return 'brightness(1.24) contrast(0.96) saturate(0.95)';
                case 'vintage':
                    return 'sepia(0.45) contrast(1.08) brightness(1.05)';
                case 'noir':
                    return 'grayscale(1) contrast(1.25) brightness(1.05)';
                case 'maroon_tint':
                    return 'sepia(0.25) hue-rotate(-25deg) saturate(1.35) contrast(1.08)';
                default:
                    return 'none';
            }
        }

        function applyConvexMirrorEffect(ctx, width, height, strength = 0.55) {
            const srcData = ctx.getImageData(0, 0, width, height);
            const dstData = ctx.createImageData(width, height);
            const src = srcData.data;
            const dst = dstData.data;

            const cx = width / 2;
            const cy = height / 2;
            const maxRadius = Math.min(cx, cy);

            for (let y = 0; y < height; y++) {
                for (let x = 0; x < width; x++) {
                    const dx = x - cx;
                    const dy = y - cy;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    const dstIdx = (y * width + x) * 4;

                    if (dist < maxRadius) {
                        const normDist = dist / maxRadius;
                        const factor = Math.pow(normDist, 1 + strength);
                        const srcX = Math.round(cx + (dx / (normDist || 1)) * factor * maxRadius);
                        const srcY = Math.round(cy + (dy / (normDist || 1)) * factor * maxRadius);

                        if (srcX >= 0 && srcX < width && srcY >= 0 && srcY < height) {
                            const srcIdx = (srcY * width + srcX) * 4;
                            dst[dstIdx] = src[srcIdx];
                            dst[dstIdx + 1] = src[srcIdx + 1];
                            dst[dstIdx + 2] = src[srcIdx + 2];
                            dst[dstIdx + 3] = 255;
                            continue;
                        }
                    }
                    dst[dstIdx] = src[dstIdx];
                    dst[dstIdx + 1] = src[dstIdx + 1];
                    dst[dstIdx + 2] = src[dstIdx + 2];
                    dst[dstIdx + 3] = 255;
                }
            }
            ctx.putImageData(dstData, 0, 0);
        }

        // 3. MANAJEMEN TEMPLATE & SLOT FOTO
        function filterTemplates(stripCount, clickedBtn) {
            document.querySelectorAll('.tpl-tab').forEach(btn => {
                btn.classList.remove('bg-[#4A0404]', 'text-[#F3E5AB]');
                btn.classList.add('text-stone-700');
            });
            clickedBtn.classList.add('bg-[#4A0404]', 'text-[#F3E5AB]');
            clickedBtn.classList.remove('text-stone-700');

            document.querySelectorAll('.template-card').forEach(card => {
                if (stripCount === 'all' || card.dataset.strip === stripCount) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        }

        function selectTemplate(tpl, el) {
            currentTemplate = tpl;
            document.querySelectorAll('.template-card').forEach(c => {
                c.classList.remove('border-[#D4AF37]', 'bg-[#4A0404]/5', 'ring-2', 'ring-[#D4AF37]/40');
                c.classList.add('border-stone-200');
            });
            el.classList.remove('border-stone-200');
            el.classList.add('border-[#D4AF37]', 'bg-[#4A0404]/5', 'ring-2', 'ring-[#D4AF37]/40');

            const newCount = parseInt(tpl.strip_count);
            initSlots(newCount);
            renderFinalStrip();
        }

        function initSlots(count) {
            const oldPhotos = [...capturedPhotos];
            capturedPhotos = new Array(count).fill(null);
            for (let i = 0; i < Math.min(oldPhotos.length, count); i++) {
                capturedPhotos[i] = oldPhotos[i];
            }
            activeSlotIndex = capturedPhotos.findIndex(p => p === null);
            if (activeSlotIndex === -1) activeSlotIndex = 0;

            document.getElementById('total-slot-count').innerText = count;
            renderSlotsUI();
        }

        function renderSlotsUI() {
            const grid = document.getElementById('slots-grid');
            grid.innerHTML = '';
            let filled = 0;

            capturedPhotos.forEach((photo, idx) => {
                if (photo) filled++;
                const isSelected = idx === activeSlotIndex;
                const slotDiv = document.createElement('div');
                slotDiv.onclick = () => {
                    activeSlotIndex = idx;
                    renderSlotsUI();
                };
                slotDiv.className = `cursor-pointer relative aspect-[4/3] rounded-xl overflow-hidden border-2 flex items-center justify-center bg-stone-100 transition ${isSelected ? 'border-[#D4AF37] ring-2 ring-[#4A0404]' : 'border-stone-300'}`;

                if (photo) {
                    slotDiv.innerHTML = `
                        <img src="${photo}" class="w-full h-full object-cover">
                        <span class="absolute bottom-1 right-1 bg-[#4A0404] text-[#F3E5AB] text-[10px] px-1.5 py-0.5 rounded font-bold">#${idx + 1}</span>
                    `;
                } else {
                    slotDiv.innerHTML = `<span class="text-xs font-bold text-stone-400">Slot #${idx + 1}</span>`;
                }
                grid.appendChild(slotDiv);
            });

            document.getElementById('filled-count').innerText = filled;
            document.getElementById('active-slot-label').innerText = `Foto #${activeSlotIndex + 1}`;
        }

        function resetAllSlots() {
            capturedPhotos = new Array(parseInt(currentTemplate.strip_count)).fill(null);
            activeSlotIndex = 0;
            renderSlotsUI();
            renderFinalStrip();
        }

        // 4. JEPRET FOTO & AUTO-SESSION
        function setFilter(filterName, btn) {
            currentFilter = filterName;
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-[#D4AF37]', 'text-[#3B0208]');
                b.classList.add('bg-[#4A0404]', 'text-rose-100');
            });
            btn.classList.remove('bg-[#4A0404]', 'text-rose-100');
            btn.classList.add('bg-[#D4AF37]', 'text-[#3B0208]');
        }

        function toggleMirror() {
            isMirrored = !isMirrored;
        }

        function switchInputMode(mode) {
            inputMode = mode;
            const camSec = document.getElementById('camera-section');
            const upSec = document.getElementById('upload-section');
            const btnCam = document.getElementById('btn-mode-camera');
            const btnUp = document.getElementById('btn-mode-upload');

            if (mode === 'camera') {
                camSec.classList.remove('hidden');
                upSec.classList.add('hidden');
                btnCam.classList.add('bg-[#D4AF37]', 'text-[#3B0208]');
                btnUp.classList.remove('bg-[#D4AF37]', 'text-[#3B0208]');
            } else {
                camSec.classList.add('hidden');
                upSec.classList.remove('hidden');
                btnUp.classList.add('bg-[#D4AF37]', 'text-[#3B0208]');
                btnCam.classList.remove('bg-[#D4AF37]', 'text-[#3B0208]');
            }
        }

        function triggerShutterEffect() {
            const flash = document.getElementById('flash-overlay');
            flash.classList.remove('hidden');
            setTimeout(() => flash.classList.add('hidden'), 180);

            const dataUrl = previewCanvas.toDataURL('image/png');
            capturedPhotos[activeSlotIndex] = dataUrl;

            const nextEmpty = capturedPhotos.findIndex(p => p === null);
            if (nextEmpty !== -1) {
                activeSlotIndex = nextEmpty;
            } else if (activeSlotIndex < capturedPhotos.length - 1) {
                activeSlotIndex++;
            }

            renderSlotsUI();
            renderFinalStrip();
        }

        function runCountdown(seconds) {
            return new Promise(resolve => {
                if (seconds <= 0) return resolve();
                const overlay = document.getElementById('countdown-overlay');
                const numEl = document.getElementById('countdown-number');
                overlay.classList.remove('hidden');
                let counter = seconds;
                numEl.innerText = counter;

                const interval = setInterval(() => {
                    counter--;
                    if (counter > 0) {
                        numEl.innerText = counter;
                    } else {
                        clearInterval(interval);
                        overlay.classList.add('hidden');
                        resolve();
                    }
                }, 1000);
            });
        }

        async function captureSinglePhoto() {
            const timerSec = parseInt(document.getElementById('timer-select').value);
            await runCountdown(timerSec);
            triggerShutterEffect();
        }

        async function startAutoSession() {
            if (isAutoShooting) return;
            isAutoShooting = true;
            const btn = document.getElementById('btn-auto-shoot');
            btn.innerText = '⏳ Sedang Memotret...';

            const timerSec = parseInt(document.getElementById('timer-select').value) || 3;
            const total = capturedPhotos.length;

            for (let i = 0; i < total; i++) {
                if (capturedPhotos[i] !== null) continue;
                activeSlotIndex = i;
                renderSlotsUI();
                await runCountdown(timerSec);
                triggerShutterEffect();
                await new Promise(r => setTimeout(r, 600));
            }

            btn.innerText = '🎬 Mulai Sesi Otomatis';
            isAutoShooting = false;
        }

        // 5. UNGGAH DARI GALERI (DENGAN FILTER OTOMATIS)
        function handleGalleryUpload(event) {
            const files = Array.from(event.target.files);
            if (!files.length) return;

            files.forEach((file, idx) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = new Image();
                    img.onload = function() {
                        const tempCanvas = document.createElement('canvas');
                        tempCanvas.width = 640;
                        tempCanvas.height = 480;
                        const tCtx = tempCanvas.getContext('2d');

                        const scale = Math.max(640 / img.width, 480 / img.height);
                        const x = (640 - img.width * scale) / 2;
                        const y = (480 - img.height * scale) / 2;

                        tCtx.filter = getCanvasFilterString(currentFilter);
                        tCtx.drawImage(img, x, y, img.width * scale, img.height * scale);

                        if (currentFilter === 'fisheye' || currentFilter === 'glowing_fisheye') {
                            applyConvexMirrorEffect(tCtx, 640, 480, 0.55);
                        }

                        const targetSlot = capturedPhotos.findIndex(p => p === null);
                        const slotToFill = targetSlot !== -1 ? targetSlot : (idx % capturedPhotos.length);
                        capturedPhotos[slotToFill] = tempCanvas.toDataURL('image/png');

                        renderSlotsUI();
                        renderFinalStrip();
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });
        }

        // 6. LUXURY RENDERER HASIL PHOTOSTRIP (4, 6, 8 STRIP)
        function selectSticker(id, emoji, btn) {
            selectedStickerId = id;
            selectedStickerEmoji = emoji;
            document.querySelectorAll('.sticker-btn').forEach(b => {
                b.classList.remove('bg-[#4A0404]', 'text-[#F3E5AB]', 'border-[#D4AF37]');
                b.classList.add('bg-stone-50', 'text-stone-700', 'border-stone-200');
            });
            btn.classList.remove('bg-stone-50', 'text-stone-700', 'border-stone-200');
            btn.classList.add('bg-[#4A0404]', 'text-[#F3E5AB]', 'border-[#D4AF37]');
            renderFinalStrip();
        }

        async function renderFinalStrip() {
            const layout = currentTemplate.layout_type; // 1x4, 2x2, 2x3, 2x4
            const bgColor = currentTemplate.bg_color;
            const borderColor = currentTemplate.border_color;
            const category = currentTemplate.category;

            let cols = 1, rows = 4;
            if (layout === '2x2') { cols = 2; rows = 2; }
            else if (layout === '2x3') { cols = 2; rows = 3; }
            else if (layout === '2x4') { cols = 2; rows = 4; }

            const photoW = 340;
            const photoH = 255;
            const padding = 34;
            const gap = 20;
            const headerH = 56;
            const footerH = 88;

            const canvasW = (padding * 2) + (cols * photoW) + ((cols - 1) * gap);
            const canvasH = headerH + (rows * photoH) + ((rows - 1) * gap) + footerH;

            finalCanvas.width = canvasW;
            finalCanvas.height = canvasH;

            // Background Dasar + Gradien Beludru Halus
            finalCtx.fillStyle = bgColor;
            finalCtx.fillRect(0, 0, canvasW, canvasH);

            const grad = finalCtx.createLinearGradient(0, 0, canvasW, canvasH);
            grad.addColorStop(0, 'rgba(255,255,255,0.06)');
            grad.addColorStop(0.5, 'rgba(0,0,0,0)');
            grad.addColorStop(1, 'rgba(0,0,0,0.18)');
            finalCtx.fillStyle = grad;
            finalCtx.fillRect(0, 0, canvasW, canvasH);

            // Bingkai Tepi & Ornamen Sesuai Kategori
            finalCtx.strokeStyle = borderColor;
            if (category === 'Luxury Maroon') {
                finalCtx.lineWidth = 4;
                finalCtx.strokeRect(12, 12, canvasW - 24, canvasH - 24);
                finalCtx.lineWidth = 1;
                finalCtx.strokeRect(18, 18, canvasW - 36, canvasH - 36);

                finalCtx.fillStyle = borderColor;
                finalCtx.font = '14px serif';
                finalCtx.textAlign = 'left';
                finalCtx.fillText('❖', 22, 34);
                finalCtx.textAlign = 'right';
                finalCtx.fillText('❖', canvasW - 22, 34);
            } else if (category === 'Lucu & Cute') {
                finalCtx.setLineDash([8, 6]);
                finalCtx.lineWidth = 3;
                finalCtx.strokeRect(14, 14, canvasW - 28, canvasH - 28);
                finalCtx.setLineDash([]);

                finalCtx.font = '22px serif';
                finalCtx.textAlign = 'left';
                finalCtx.fillText('🎀', 22, 38);
                finalCtx.textAlign = 'right';
                finalCtx.fillText('🧸', canvasW - 22, 38);
            } else {
                finalCtx.lineWidth = 2;
                finalCtx.strokeRect(14, 14, canvasW - 28, canvasH - 28);
            }

            // Header Studio
            finalCtx.fillStyle = borderColor;
            finalCtx.font = 'bold 14px "Playfair Display", Georgia, serif';
            finalCtx.textAlign = 'center';
            finalCtx.fillText('✦ VELVET MAROON STUDIO ✦', canvasW / 2, 37);

            // Gambar Setiap Slot Foto
            for (let i = 0; i < cols * rows; i++) {
                const r = Math.floor(i / cols);
                const c = i % cols;
                const x = padding + c * (photoW + gap);
                const y = headerH + r * (photoH + gap);

                finalCtx.strokeStyle = borderColor;
                finalCtx.lineWidth = 1.5;
                finalCtx.strokeRect(x - 2, y - 2, photoW + 4, photoH + 4);

                if (capturedPhotos[i]) {
                    await drawImageAsync(capturedPhotos[i], x, y, photoW, photoH);
                } else {
                    finalCtx.fillStyle = 'rgba(0,0,0,0.35)';
                    finalCtx.fillRect(x, y, photoW, photoH);
                    finalCtx.fillStyle = borderColor;
                    finalCtx.font = 'italic 14px "Playfair Display", serif';
                    finalCtx.textAlign = 'center';
                    finalCtx.fillText(`Pose #${i + 1}`, x + photoW / 2, y + photoH / 2);
                }

                // Nomor Roll Film Analog
                finalCtx.fillStyle = borderColor;
                finalCtx.font = 'bold 9px monospace';
                finalCtx.textAlign = 'left';
                finalCtx.fillText(`0${i + 1}A`, x, y - 5);

                // Stiker Pilihan
                if (selectedStickerEmoji) {
                    finalCtx.font = '34px sans-serif';
                    finalCtx.textAlign = 'right';
                    finalCtx.fillText(selectedStickerEmoji, x + photoW - 10, y + photoH - 12);
                }
            }

            // Garis Pemisah Footer & Teks Kenangan
            const footerLineY = canvasH - footerH + 16;
            finalCtx.strokeStyle = borderColor;
            finalCtx.lineWidth = 1;
            finalCtx.beginPath();
            finalCtx.moveTo(padding, footerLineY);
            finalCtx.lineTo(canvasW - padding, footerLineY);
            finalCtx.stroke();

            const customCaption = document.getElementById('strip-caption').value.trim();
            const dateStr = new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }).toUpperCase();
            const footerText = customCaption || `MEMORIES • ${dateStr}`;

            finalCtx.fillStyle = borderColor;
            finalCtx.font = 'bold 18px "Playfair Display", Georgia, serif';
            finalCtx.textAlign = 'center';
            finalCtx.fillText(footerText, canvasW / 2, canvasH - 40);

            finalCtx.font = '10px "Plus Jakarta Sans", sans-serif';
            finalCtx.fillText(`${currentTemplate.name.toUpperCase()}  •  FILTER: ${currentFilter.toUpperCase()}`, canvasW / 2, canvasH - 20);
        }

        function drawImageAsync(src, x, y, w, h) {
            return new Promise(resolve => {
                const img = new Image();
                img.onload = () => {
                    finalCtx.drawImage(img, x, y, w, h);
                    resolve();
                };
                img.src = src;
            });
        }

        // 7. DOWNLOAD & SIMPAN KE DATABASE LARAVEL
        function downloadStrip() {
            const link = document.createElement('a');
            link.download = `velvet-photobox-${Date.now()}.png`;
            link.href = finalCanvas.toDataURL('image/png', 1.0);
            link.click();
        }

        async function saveStripToDatabase() {
            const filledCount = capturedPhotos.filter(p => p !== null).length;
            if (filledCount === 0) {
                alert('Ambil atau unggah minimal 1 foto terlebih dahulu sebelum menyimpan!');
                return;
            }

            const btn = document.getElementById('btn-save-db');
            btn.disabled = true;
            btn.innerText = '⏳ Menyimpan...';

            try {
                const response = await fetch("{{ route('photobox.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        image_data: finalCanvas.toDataURL('image/png'),
                        frame_template_id: currentTemplate.id,
                        sticker_id: selectedStickerId,
                        title: document.getElementById('photo-title').value,
                        caption_text: document.getElementById('strip-caption').value,
                        filter_used: currentFilter
                    })
                });

                const result = await response.json();
                if (result.success) {
                    alert(result.message);
                    window.location.href = result.redirect_url;
                } else {
                    alert('Gagal menyimpan foto.');
                }
            } catch (error) {
                console.error(error);
                alert('Terjadi kesalahan saat menyimpan ke server.');
            } finally {
                btn.disabled = false;
                btn.innerText = '💾 Simpan ke Galeri';
            }
        }
    </script>
</x-app-layout>