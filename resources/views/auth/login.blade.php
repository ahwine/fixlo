<x-guest-layout>
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-sm space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Masuk ke Fixlo</h1>
            <p class="text-sm text-slate-600 mt-1">Gunakan akun Fixlo kamu untuk melanjutkan.</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-slate-800 mb-1">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-500"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-xs font-bold text-slate-800">Kata sandi</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-700 hover:underline py-1">
                            Lupa kata sandi?
                        </a>
                    @endif
                </div>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Masukkan kata sandi"
                    required
                    autocomplete="current-password"
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-500"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-400 text-blue-600 focus:ring-blue-500 h-4 w-4">
                <label for="remember_me" class="ml-2 text-xs text-slate-700 py-1">Ingat saya</label>
            </div>

            <div>
                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold py-2.5 min-h-[44px] px-4 rounded-lg text-sm transition-colors">
                    Masuk
                </button>
            </div>
        </form>

        <div class="text-center pt-4 border-t border-slate-200">
            <p class="text-xs text-slate-700">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-blue-700 hover:underline">Daftar sekarang</a>
            </p>
        </div>

    </div>
</x-guest-layout>
