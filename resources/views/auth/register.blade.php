<x-guest-layout title="Daftar - Fixlo">
    <div class="space-y-5 max-w-md">

        <div>
            <h1 class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] tracking-tight">
                Buat akun Fixlo
            </h1>
            <p class="text-sm text-[#4b5668] mt-1">
                Daftar untuk menyimpan panduan dan berkontribusi menulis prosedur servis.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-[13px] font-extrabold text-[#101a2c] mb-1.5">Nama</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nama lengkap"
                    required
                    autofocus
                    autocomplete="name"
                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-none bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div>
                <label for="email" class="block text-[13px] font-extrabold text-[#101a2c] mb-1.5">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required
                    autocomplete="username"
                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-none bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <div>
                <label for="password" class="block text-[13px] font-extrabold text-[#101a2c] mb-1.5">Kata sandi</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                    autocomplete="new-password"
                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-none bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-[13px] font-extrabold text-[#101a2c] mb-1.5">Konfirmasi kata sandi</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi"
                    required
                    autocomplete="new-password"
                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-none bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>

            <div>
                <button type="submit" class="w-full py-3 min-h-[44px] px-4 rounded-none bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
                    Daftar
                </button>
            </div>
        </form>

        <p class="text-sm text-[#4b5668] pt-2">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-extrabold text-[#245cd7] hover:underline">Masuk</a>
        </p>

    </div>
</x-guest-layout>
