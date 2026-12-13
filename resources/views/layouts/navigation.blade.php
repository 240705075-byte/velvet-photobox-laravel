<nav x-data="{ open: false }" class="bg-[#3B0208] border-b border-[#D4AF37]/30 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo Brand -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <span class="text-2xl">📸</span>
                        <span class="font-serif text-xl font-bold tracking-wider text-[#F3E5AB]">
                            VELVET<span class="text-[#D4AF37]">BOOTH</span>
                        </span>
                    </a>
                </div>

                <!-- Menu Navigasi Desktop -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'border-[#D4AF37] text-[#F3E5AB]' : 'border-transparent text-rose-200 hover:text-white hover:border-rose-300' }}">
                        Studio Photobox
                    </a>

                    <a href="{{ route('gallery.index') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('gallery.*') ? 'border-[#D4AF37] text-[#F3E5AB]' : 'border-transparent text-rose-200 hover:text-white hover:border-rose-300' }}">
                        Galeri Saya
                    </a>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('templates.index') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('templates.*') ? 'border-[#D4AF37] text-[#F3E5AB]' : 'border-transparent text-amber-300 hover:text-white hover:border-amber-200' }}">
                            👑 Kelola Template (Admin)
                        </a>
                    @endif
                </div>
            </div>

            <!-- Dropdown User -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-[#D4AF37]/40 text-sm leading-4 font-medium rounded-full text-[#F3E5AB] bg-[#4A0404] hover:bg-[#5C0A14] focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Mobile -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-rose-200 hover:text-white hover:bg-[#5C0A14] focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#4A0404] border-t border-[#D4AF37]/20">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-rose-100">
                Studio Photobox
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('gallery.index')" :active="request()->routeIs('gallery.*')" class="text-rose-100">
                Galeri Saya
            </x-responsive-nav-link>
            @if(Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('templates.index')" :active="request()->routeIs('templates.*')" class="text-amber-300">
                    Kelola Template (Admin)
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-[#D4AF37]/20">
            <div class="px-4">
                <div class="font-medium text-base text-[#F3E5AB]">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-rose-300">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-rose-100">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" class="text-rose-100"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>