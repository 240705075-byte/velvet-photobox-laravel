<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="font-serif text-2xl font-bold text-[#3B0208]">Selamat Datang Kembali</h2>
        <p class="text-xs text-stone-500 mt-1">Masuk untuk mengakses studio & galeri pribadimu</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#3B0208] mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="admin@photobox.com"
                   class="w-full rounded-xl border-stone-300 bg-white text-sm focus:border-[#4A0404] focus:ring-[#4A0404]">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#3B0208] mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-xl border-stone-300 bg-white text-sm focus:border-[#4A0404] focus:ring-[#4A0404]">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="flex items-center justify-between text-xs">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-stone-300 text-[#4A0404] focus:ring-[#4A0404]">
                <span class="ms-2 text-stone-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-[#6B0F1A] hover:underline font-semibold" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <button type="submit"
                class="w-full py-3 px-4 rounded-xl font-bold text-sm tracking-wide bg-gradient-to-r from-[#4A0404] via-[#6B0F1A] to-[#4A0404] text-[#F3E5AB] border border-[#D4AF37] shadow-lg hover:brightness-110 transition">
            MASUK KE STUDIO ✦
        </button>

        <div class="text-center pt-3 border-t border-stone-200/80 text-xs text-stone-600">
            Belum punya akun studio?
            <a href="{{ route('register') }}" class="font-bold text-[#4A0404] hover:text-[#D4AF37] underline">
                Daftar Sekarang
            </a>
        </div>
    </form>
</x-guest-layout>