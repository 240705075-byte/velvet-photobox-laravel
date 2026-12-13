<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="text-center mb-6">
        <h2 class="font-serif text-2xl font-bold text-[#4A0404]">Selamat Datang Kembali</h2>
        <p class="text-xs text-stone-500 mt-1">Masuk untuk mulai mengabadikan momen di Velvet Booth</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#4A0404] mb-1.5">
                Alamat Email
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="masukkan gmail"
                   class="w-full rounded-xl border border-[#4A0404]/30 bg-white px-4 py-3 text-sm text-stone-800 placeholder-stone-400 focus:border-[#D4AF37] focus:ring-[#D4AF37]">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#4A0404] mb-1.5">
                Password
            </label>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="Masukkan password Anda"
                   class="w-full rounded-xl border border-[#4A0404]/30 bg-white px-4 py-3 text-sm text-stone-800 placeholder-stone-400 focus:border-[#D4AF37] focus:ring-[#D4AF37]">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded border-stone-300 text-[#4A0404] shadow-sm focus:ring-[#D4AF37]">
                <span class="ms-2 text-xs text-stone-600">Ingat sesi saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs font-medium text-[#6B0F1A] hover:text-[#4A0404] underline"
                   href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <!-- Tombol Login Besar dengan Tulisan Terang -->
        <div class="pt-3">
            <button type="submit"
                    class="w-full py-4 sm:py-5 px-6 rounded-2xl font-extrabold text-sm sm:text-base uppercase tracking-widest bg-gradient-to-r from-[#5A070B] via-[#8E1626] to-[#5A070B] text-white border-2 border-[#D4AF37] shadow-[0_10px_25px_rgba(74,4,4,0.45)] hover:brightness-110 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2.5">
                <span>📸</span>
                <span class="text-white">Masuk ke Studio</span>
            </button>
        </div>

        <!-- Link Daftar Akun Baru -->
        @if (Route::has('register'))
            <p class="text-center text-xs text-stone-600 pt-3 border-t border-stone-200">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-[#6B0F1A] hover:text-[#4A0404] underline">
                    Daftar Sekarang
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>