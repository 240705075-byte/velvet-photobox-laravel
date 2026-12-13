<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="font-serif text-2xl font-bold text-[#3B0208]">Buat Akun Studio</h2>
        <p class="text-xs text-stone-500 mt-1">Simpan semua hasil photostrip estetikmu secara gratis</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#3B0208] mb-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="w-full rounded-xl border-stone-300 bg-white text-sm focus:border-[#4A0404] focus:ring-[#4A0404]">
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#3B0208] mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="w-full rounded-xl border-stone-300 bg-white text-sm focus:border-[#4A0404] focus:ring-[#4A0404]">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#3B0208] mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="w-full rounded-xl border-stone-300 bg-white text-sm focus:border-[#4A0404] focus:ring-[#4A0404]">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#3B0208] mb-1">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="w-full rounded-xl border-stone-300 bg-white text-sm focus:border-[#4A0404] focus:ring-[#4A0404]">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <button type="submit"
                class="w-full py-3 px-4 rounded-xl font-bold text-sm tracking-wide bg-gradient-to-r from-[#4A0404] via-[#6B0F1A] to-[#4A0404] text-[#F3E5AB] border border-[#D4AF37] shadow-lg hover:brightness-110 transition">
            DAFTAR & MULAI FOTO ✦
        </button>

        <div class="text-center pt-3 border-t border-stone-200/80 text-xs text-stone-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-[#4A0404] hover:text-[#D4AF37] underline">
                Masuk di sini
            </a>
        </div>
    </form>
</x-guest-layout>