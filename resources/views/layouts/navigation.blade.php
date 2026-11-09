<nav x-data="{ open: false }" class="bg-[#0c1527] border-b border-slate-800 text-white">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 md:h-20">
            <div class="flex items-center">
                <!-- Logo Official Fixlo -->
                <div class="shrink-0 flex items-center">
                    <a href="/" class="flex items-center hover:opacity-90 transition-opacity">
                        <img src="{{ asset('images/fixlo-logo-white.png') }}" alt="Fixlo" class="h-8 md:h-9 w-auto">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex text-sm font-medium">
                    <a href="/" class="text-slate-300 hover:text-amber-400 transition-colors inline-flex items-center px-1 pt-1">
                        Beranda
                    </a>
                    <a href="/devices" class="text-slate-300 hover:text-amber-400 transition-colors inline-flex items-center px-1 pt-1">
                        Perangkat
                    </a>
                    <a href="/troubleshoot" class="text-slate-300 hover:text-amber-400 transition-colors inline-flex items-center px-1 pt-1">
                        Diagnosa
                    </a>
                    <a href="/repair-guides" class="text-slate-300 hover:text-amber-400 transition-colors inline-flex items-center px-1 pt-1">
                        Panduan
                    </a>
                    <a href="/service-centers" class="text-slate-300 hover:text-amber-400 transition-colors inline-flex items-center px-1 pt-1">
                        Service Center
                    </a>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-amber-400 font-bold hover:text-amber-300 transition-colors inline-flex items-center px-1 pt-1">
                            Panel Admin
                        </a>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-slate-700 text-sm leading-4 font-semibold rounded-lg text-slate-200 bg-slate-800 hover:text-white hover:bg-slate-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('dashboard')">
                            Dashboard Saya
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('profile.edit')">
                            Pengaturan Profil
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-white hover:bg-slate-800 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-900 border-t border-slate-800 px-4 py-3 space-y-2 text-sm">
        <a href="/" class="block py-1 text-slate-300 hover:text-amber-400">Beranda</a>
        <a href="/devices" class="block py-1 text-slate-300 hover:text-amber-400">Perangkat</a>
        <a href="/troubleshoot" class="block py-1 text-slate-300 hover:text-amber-400">Diagnosa</a>
        <a href="/repair-guides" class="block py-1 text-slate-300 hover:text-amber-400">Panduan</a>
        <a href="/service-centers" class="block py-1 text-slate-300 hover:text-amber-400">Service Center</a>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="block py-1 text-amber-400 font-bold">Panel Admin</a>
        @endif

        <div class="pt-3 border-t border-slate-800 space-y-1">
            <a href="{{ route('profile.edit') }}" class="block py-1 text-slate-300">Pengaturan Profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block py-1 text-xs text-rose-400 font-bold">Keluar</button>
            </form>
        </div>
    </div>
</nav>
