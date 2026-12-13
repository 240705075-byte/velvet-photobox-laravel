<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Velvet Booth — Luxury Photobox Studio</title>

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
    <body class="antialiased bg-[#FAF6F0] text-stone-800 selection:bg-[#4A0404] selection:text-[#F3E5AB]">
        <div class="min-h-screen flex flex-col justify-between">
            <div>
                @include('layouts.navigation')

                @isset($header)
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main>
                    {{ $slot }}
                </main>
            </div>

            <!-- Footer Mewah -->
            <footer class="bg-[#240105] text-rose-200/70 border-t border-[#D4AF37]/30 py-6 mt-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs">
                    <div class="font-serif text-sm text-[#F3E5AB] tracking-wider">
                        ✦ VELVET MAROON STUDIO ✦
                    </div>
                    <div>
                        Abadikan momen terbaikmu dengan filter glowing & frame eksklusif.
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>