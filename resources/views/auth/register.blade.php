<x-guest-layout>
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-sm space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Akun Fixlo</h1>
            <p class="text-sm text-slate-600 mt-1">Buat akun untuk menyimpan panduan favorit dan berkontribusi menulis panduan servis.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold text-slate-800 mb-1">Nama lengkap</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nama kamu"
                    required
                    autofocus
                    autocomplete="name"
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-500"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-slate-800 mb-1">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required
                    autocomplete="username"
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-500"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-800 mb-1">Kata sandi</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                    autocomplete="new-password"
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-500"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-slate-800 mb-1">Konfirmasi kata sandi</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi"
                    required
                    autocomplete="new-password"
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-500"
                />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>

            <div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 min-h-[44px] px-4 rounded-lg text-sm transition-colors">
                    Buat akun
                </button>
            </div>

            <p class="text-xs text-slate-600 text-center leading-relaxed">
                Akun digunakan untuk menyimpan panduan, mencatat riwayat diagnosa, dan mengirim panduan komunitas.
            </p>
        </form>

        <div class="text-center pt-4 border-t border-slate-200">
            <p class="text-xs text-slate-700">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-blue-700 hover:underline">Masuk</a>
            </p>
        </div>

    </div>
</x-guest-layout>
