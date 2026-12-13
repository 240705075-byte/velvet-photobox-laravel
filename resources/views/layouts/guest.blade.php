<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Velvet Booth — Luxury Digital Photobox</title>

        <!-- Luxury Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .font-serif { font-family: 'Playfair Display', serif; }
        </style>
    </head>
    <body class="antialiased bg-[#240105] text-[#FAF6F0] selection:bg-[#D4AF37] selection:text-[#240105]">
        <div class="min-h-screen flex flex-col sm:justify-center items-center p-6 relative overflow-hidden">
            <!-- Efek Cahaya Latar Belakang Mewah -->
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-[#6B0F1A]/40 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-[#D4AF37]/15 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Brand Header -->
            <div class="text-center z-10 mb-6">
                <a href="/" class="inline-flex flex-col items-center group">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#5C0A14] to-[#3B0208] border border-[#D4AF37]/60 shadow-[0_0_25px_rgba(212,175,55,0.25)] flex items-center justify-center text-3xl mb-3 group-hover:scale-105 transition">
                        📸
                    </div>
                    <span class="font-serif text-3xl font-bold tracking-widest text-[#F3E5AB]">
                        VELVET<span class="text-[#D4AF37]">BOOTH</span>
                    </span>
                    <span class="text-[11px] uppercase tracking-[0.25em] text-rose-200/80 mt-1">
                        Private Luxury Photobox Studio
                    </span>
                </a>
            </div>

            <!-- Kartu Form Login / Register -->
            <div class="w-full sm:max-w-md z-10 px-8 py-8 bg-[#FAF6F0] text-stone-800 shadow-[0_20px_50px_rgba(0,0,0,0.6)] border-2 border-[#D4AF37]/70 rounded-3xl relative">
                <!-- Garis Bingkai Dalam Tipis -->
                <div class="absolute inset-2 border border-[#4A0404]/15 rounded-2xl pointer-events-none"></div>
                <div class="relative z-10">
                    {{ $slot }}
                </div>
            </div>

            <p class="mt-6 text-center text-xs tracking-wider text-rose-200/75 z-10">
                &copy; {{ date('Y') }} <span class="text-[#D4AF37] font-semibold">Velvet Maroon Studio</span> • Made by <span class="text-[#FAF6F0] font-semibold">Muhammad Naufal</span>
            </p>
        </div>
    </body>
</html>