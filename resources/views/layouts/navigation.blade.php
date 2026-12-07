<nav x-data="{ open: false }" @keydown.escape.window="open = false" class="bg-[#0c1527] border-b border-slate-800 text-white" aria-label="Navigasi akun">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 md:h-20">
            <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center hover:opacity-90 transition-opacity py-1">
                        <img src="{{ asset('images/fixlo-logo-white.png') }}" alt="Fixlo" width="120" height="36" class="h-8 md:h-9 w-auto">
                    </a>
                </div>

                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex text-sm font-semibold">
                    <a href="{{ route('home') }}" class="text-slate-200 hover:text-amber-400 transition-colors inline-flex items-center px-1 pt-1">
                        Beranda
                    </a>
                    <a href="{{ route('devices.index') }}" class="text-slate-200 hover:text-amber-400 transition-colors inline-flex items-center px-1 pt-1">
                        Guide
                    </a>
                    <a href="{{ route('troubleshoot.index') }}" class="text-slate-200 hover:text-amber-400 transition-colors inline-flex items-center px-1 pt-1">
                        Cek Gejala
                    </a>
                    <a href="{{ route('service-centers.index') }}" class="text-slate-200 hover:text-amber-400 transition-colors inline-flex items-center px-1 pt-1">
                        Service Center
                    </a>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-amber-400 font-bold hover:text-amber-300 transition-colors inline-flex items-center px-1 pt-1">
                            Panel Admin
                        </a>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex items-center px-3.5 py-2 min-h-[44px] border border-slate-700 text-sm leading-4 font-semibold rounded-lg text-slate-100 bg-slate-800 hover:text-white hover:bg-slate-700 transition-colors">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="ms-1.5 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('dashboard')">
                            Dashboard Saya
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('profile.edit')">
                            Pengaturan Profil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button
                    type="button"
                    @click="open = ! open"
                    :aria-expanded="open.toString()"
                    aria-controls="account-mobile-nav"
                    aria-label="Buka atau tutup menu navigasi"
                    class="inline-flex items-center gap-2 px-3 py-2 min-h-[44px] rounded-lg border border-slate-700 text-slate-200 hover:text-white hover:bg-slate-800 text-sm font-semibold transition-colors"
                >
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Menu</span>
                </button>
            </div>
        </div>
    </div>

    <div id="account-mobile-nav" x-show="open" style="display: none;" class="sm:hidden bg-[#0f1b33] border-t border-slate-800 px-4 py-4 space-y-1.5 text-sm font-semibold">
        <a href="{{ route('home') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg text-slate-200 hover:bg-slate-800">Beranda</a>
        <a href="{{ route('devices.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg text-slate-200 hover:bg-slate-800">Guide</a>
        <a href="{{ route('troubleshoot.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg text-slate-200 hover:bg-slate-800">Cek Gejala</a>
        <a href="{{ route('service-centers.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg text-slate-200 hover:bg-slate-800">Service Center</a>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg text-amber-400 font-bold hover:bg-slate-800">Panel Admin</a>
        @endif

        <div class="pt-3 mt-2 border-t border-slate-800 space-y-1.5">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg text-slate-200 hover:bg-slate-800">Dashboard Saya</a>
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg text-slate-200 hover:bg-slate-800">Pengaturan Profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2.5 min-h-[44px] rounded-lg text-rose-300 font-bold hover:bg-slate-800">Keluar</button>
            </form>
        </div>
    </div>
</nav>
