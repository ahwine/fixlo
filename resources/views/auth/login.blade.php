<x-guest-layout>
    <div class="bg-white border border-slate-200 rounded-2xl p-8 sm:p-10 shadow-sm space-y-6">
        
        <div>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Masuk</h2>
            <p class="text-xs text-slate-500 mt-1">Gunakan akun Fixlo kamu untuk melanjutkan.</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                <input 
                    id="email" 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    placeholder="nama@email.com" 
                    required 
                    autofocus 
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none placeholder-slate-400"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <!-- Kata Sandi -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-xs font-bold text-slate-700">Kata sandi</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                            Lupa kata sandi?
                        </a>
                    @endif
                </div>
                <input 
                    id="password" 
                    type="password" 
                    name="password" 
                    placeholder="Kata sandi" 
                    required 
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none placeholder-slate-400"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <!-- Ingat Saya -->
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-amber-500 focus:ring-amber-400 h-4 w-4">
                <label for="remember_me" class="ml-2 text-xs text-slate-600">Ingat saya</label>
            </div>

            <!-- Tombol Masuk (Orange) -->
            <div>
                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-2.5 px-4 rounded-lg text-sm transition-all shadow-sm">
                    Masuk
                </button>
            </div>

            <!-- Tombol Lanjut dengan Google -->
            <div>
                <button type="button" class="w-full bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold py-2.5 px-4 rounded-lg text-sm transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.65v3h3.86c2.26-2.09 3.685-5.17 3.685-9.09z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.28v3.09C3.26 21.3 7.37 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.28C.46 8.24 0 10.06 0 12s.46 3.76 1.28 5.38l3.99-3.09z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.37 0 3.26 2.7 1.28 6.62l3.99 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
                    </svg>
                    Lanjut dengan Google
                </button>
            </div>
        </form>

        <div class="text-center pt-2 border-t border-slate-100">
            <p class="text-xs text-slate-600">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-700">Daftar sekarang</a>
            </p>
        </div>

    </div>
</x-guest-layout>
