<x-guest-layout title="Masuk - Fixlo">
    <div class="space-y-5 max-w-md">

        <div>
            <h1 class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] tracking-tight">
                Masuk ke Fixlo
            </h1>
            <p class="text-sm text-[#4b5668] mt-1">
                Masukkan kredensial akunmu untuk melanjutkan.
            </p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-[13px] font-extrabold text-[#101a2c] mb-1.5">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-none bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-[13px] font-extrabold text-[#101a2c]">Kata sandi</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-extrabold text-[#245cd7] hover:underline py-0.5">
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
                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-none bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="rounded-none border-slate-400 text-[#245cd7] focus:ring-[#245cd7] h-4 w-4">
                <label for="remember_me" class="ml-2 text-xs font-semibold text-[#4b5668] py-1">Ingat saya</label>
            </div>

            <div>
                <button type="submit" class="w-full py-3 min-h-[44px] px-4 rounded-none bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
                    Masuk
                </button>
            </div>
        </form>

        <p class="text-sm text-[#4b5668] pt-2">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-extrabold text-[#245cd7] hover:underline">Daftar sekarang</a>
        </p>

    </div>
</x-guest-layout>
