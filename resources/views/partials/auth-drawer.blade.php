@guest
    @php
        $isRegisterOld = old('auth_mode') === 'register';
        $isLoginOld = ! $isRegisterOld && ! request()->routeIs('password.*');
    @endphp

    <div
        id="auth-drawer"
        x-show="authDrawerOpen"
        x-transition:enter="transition-none duration-200"
        x-transition:leave="transition-none duration-150"
        style="display: none;"
        class="fixed inset-0 z-50 overflow-hidden"
        role="dialog"
        aria-modal="true"
        :aria-labelledby="authMode === 'register' ? 'auth-drawer-register-title' : 'auth-drawer-login-title'"
    >
        <!-- Lapisan Gelap Latar Belakang -->
        <div
            x-show="authDrawerOpen"
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="closeAuthDrawer()"
            aria-hidden="true"
            class="absolute inset-0 bg-[#0b111e]/60"
        ></div>

        <!-- Panel Geser Kanan (Authentication Drawer) -->
        <div class="absolute inset-y-0 right-0 flex max-w-full pl-8 sm:pl-12 pointer-events-none overflow-hidden">
            <div
                x-ref="authDrawerPanel"
                x-show="authDrawerOpen"
                x-transition:enter="transform transition ease-out duration-200"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in duration-150"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                @keydown.tab="trapAuthFocus($event)"
                class="pointer-events-auto w-screen max-w-[400px] bg-white text-[#101a2c] border-l border-[#dfe4ec] shadow-2xl flex flex-col justify-between overflow-y-auto"
            >
                <div class="p-6 sm:p-8">
                    <!-- Baris Atas: Logo Fixlo & Tombol Tutup -->
                    <div class="flex items-center justify-between pb-5">
                        <x-fixlo-logo variant="dark" class="h-6 w-auto" />
                        <button
                            type="button"
                            @click="closeAuthDrawer()"
                            aria-label="Tutup panel autentikasi"
                            class="w-11 h-11 -mr-2.5 inline-flex items-center justify-center rounded-none text-[#4b5668] hover:text-[#101a2c] hover:bg-[#f4f6f9] active:bg-[#e8ecf2] transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#101a2c]"
                        >
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M6 6l12 12M18 6L6 18" />
                            </svg>
                        </button>
                    </div>

                    @if(! request()->routeIs('password.*') && session('status'))
                        <x-auth-session-status class="mb-4" :status="session('status')" />
                    @endif

                    <!-- Mode Masuk (Login) -->
                    <div x-show="authMode === 'login'">
                        <h2 id="auth-drawer-login-title" class="text-2xl font-extrabold text-[#101a2c] tracking-tight">
                            Selamat datang kembali
                        </h2>
                        <p class="mt-1 text-[13.5px] text-[#4b5668]">
                            Masuk tanpa meninggalkan halaman yang sedang dibuka.
                        </p>

                        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                            @csrf
                            <input type="hidden" name="auth_mode" value="login">
                            <input type="hidden" name="redirect_to" value="{{ request()->getRequestUri() }}">

                            <div>
                                <label for="drawer-login-email" class="block text-[13px] font-extrabold text-[#101a2c] mb-1.5">
                                    Email
                                </label>
                                <input
                                    id="drawer-login-email"
                                    x-ref="loginEmailInput"
                                    type="email"
                                    name="email"
                                    value="{{ $isLoginOld ? old('email') : '' }}"
                                    placeholder="nama@email.com"
                                    required
                                    autocomplete="username"
                                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] focus:border-[#101a2c] focus:ring-0 rounded-[3px] bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                                >
                                @if($isLoginOld)
                                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                                @endif
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="drawer-login-password" class="block text-[13px] font-extrabold text-[#101a2c]">
                                        Kata sandi
                                    </label>
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" class="text-xs font-extrabold text-[#245cd7] hover:underline py-0.5">
                                            Lupa kata sandi?
                                        </a>
                                    @endif
                                </div>
                                <input
                                    id="drawer-login-password"
                                    type="password"
                                    name="password"
                                    placeholder="Masukkan kata sandi"
                                    required
                                    autocomplete="current-password"
                                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] focus:border-[#101a2c] focus:ring-0 rounded-[3px] bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                                >
                                @if($isLoginOld)
                                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                                @endif
                            </div>

                            <div class="flex items-center">
                                <input
                                    id="drawer-remember-me"
                                    type="checkbox"
                                    name="remember"
                                    class="rounded-[2px] border-[#94a3b8] text-[#101a2c] focus:ring-[#101a2c] h-4 w-4"
                                >
                                <label for="drawer-remember-me" class="ml-2 text-xs font-semibold text-[#4b5668] py-1">
                                    Ingat saya
                                </label>
                            </div>

                            <div class="pt-1 space-y-2.5">
                                <button
                                    type="submit"
                                    class="w-full py-3 min-h-[44px] px-4 rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] active:bg-[#e09109] text-[#101a2c] font-extrabold text-sm transition-colors"
                                >
                                    Masuk
                                </button>
                                <button
                                    type="button"
                                    @click="switchAuthMode('register')"
                                    class="w-full py-2.5 min-h-[44px] px-4 rounded-[3px] border border-[#cfd6e0] bg-white hover:bg-[#f4f6f9] active:bg-[#e8ecf2] text-[#101a2c] font-bold text-sm transition-colors"
                                >
                                    Buat akun baru
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Mode Daftar (Register) -->
                    <div x-show="authMode === 'register'" style="display: none;">
                        <h2 id="auth-drawer-register-title" class="text-2xl font-extrabold text-[#101a2c] tracking-tight">
                            Buat akun Fixlo
                        </h2>
                        <p class="mt-1 text-[13.5px] text-[#4b5668]">
                            Daftar untuk menyimpan panduan favorit dan mengirim kontribusi servis.
                        </p>

                        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
                            @csrf
                            <input type="hidden" name="auth_mode" value="register">
                            <input type="hidden" name="redirect_to" value="{{ request()->getRequestUri() }}">

                            <div>
                                <label for="drawer-register-name" class="block text-[13px] font-extrabold text-[#101a2c] mb-1.5">
                                    Nama lengkap
                                </label>
                                <input
                                    id="drawer-register-name"
                                    x-ref="registerNameInput"
                                    type="text"
                                    name="name"
                                    value="{{ $isRegisterOld ? old('name') : '' }}"
                                    placeholder="Nama lengkap"
                                    required
                                    autocomplete="name"
                                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] focus:border-[#101a2c] focus:ring-0 rounded-[3px] bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                                >
                                @if($isRegisterOld)
                                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                                @endif
                            </div>

                            <div>
                                <label for="drawer-register-email" class="block text-[13px] font-extrabold text-[#101a2c] mb-1.5">
                                    Email
                                </label>
                                <input
                                    id="drawer-register-email"
                                    type="email"
                                    name="email"
                                    value="{{ $isRegisterOld ? old('email') : '' }}"
                                    placeholder="nama@email.com"
                                    required
                                    autocomplete="username"
                                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] focus:border-[#101a2c] focus:ring-0 rounded-[3px] bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                                >
                                @if($isRegisterOld)
                                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                                @endif
                            </div>

                            <div>
                                <label for="drawer-register-password" class="block text-[13px] font-extrabold text-[#101a2c] mb-1.5">
                                    Kata sandi
                                </label>
                                <input
                                    id="drawer-register-password"
                                    type="password"
                                    name="password"
                                    placeholder="Minimal 8 karakter"
                                    required
                                    autocomplete="new-password"
                                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] focus:border-[#101a2c] focus:ring-0 rounded-[3px] bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                                >
                                @if($isRegisterOld)
                                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                                @endif
                            </div>

                            <div>
                                <label for="drawer-register-password-confirmation" class="block text-[13px] font-extrabold text-[#101a2c] mb-1.5">
                                    Konfirmasi kata sandi
                                </label>
                                <input
                                    id="drawer-register-password-confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    placeholder="Ulangi kata sandi"
                                    required
                                    autocomplete="new-password"
                                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] focus:border-[#101a2c] focus:ring-0 rounded-[3px] bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                                >
                                @if($isRegisterOld)
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                                @endif
                            </div>

                            <div class="pt-1 space-y-2.5">
                                <button
                                    type="submit"
                                    class="w-full py-3 min-h-[44px] px-4 rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] active:bg-[#e09109] text-[#101a2c] font-extrabold text-sm transition-colors"
                                >
                                    Daftar
                                </button>
                                <button
                                    type="button"
                                    @click="switchAuthMode('login')"
                                    class="w-full py-2.5 min-h-[44px] px-4 rounded-[3px] border border-[#cfd6e0] bg-white hover:bg-[#f4f6f9] active:bg-[#e8ecf2] text-[#101a2c] font-bold text-sm transition-colors"
                                >
                                    Sudah punya akun? Masuk
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Catatan Bawah Panel -->
                <div class="px-6 sm:px-8 py-4 bg-[#f4f6f9] border-t border-[#dfe4ec] text-xs text-[#4b5668]">
                    Akses membaca panduan, pemeriksaan gejala, dan peta service center tetap terbuka tanpa akun.
                </div>
            </div>
        </div>
    </div>
@endguest
