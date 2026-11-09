<x-guest-layout>
    <div class="bg-white border border-slate-200 rounded-2xl p-8 sm:p-10 shadow-sm space-y-6">
        
        <div>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar</h2>
            <p class="text-xs text-slate-500 mt-1">Buat akun untuk menyimpan riwayat diagnosa dan panduan.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Nama Lengkap -->
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 mb-1">Nama</label>
                <input 
                    id="name" 
                    type="text" 
                    name="name" 
                    value="{{ old('name') }}" 
                    placeholder="Nama lengkap" 
                    required 
                    autofocus 
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-slate-400"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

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
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-slate-400"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <!-- Kata Sandi -->
            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1">Kata sandi</label>
                <input 
                    id="password" 
                    type="password" 
                    name="password" 
                    placeholder="Minimal 8 karakter" 
                    required 
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-slate-400"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <!-- Konfirmasi Kata Sandi -->
            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Kata sandi</label>
                <input 
                    id="password_confirmation" 
                    type="password" 
                    name="password_confirmation" 
                    placeholder="Ulangi kata sandi" 
                    required 
                    class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-slate-400"
                />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>

            <!-- Tombol Buat Akun (Solid Blue) -->
            <div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-4 rounded-lg text-sm transition-all shadow-sm">
                    Buat akun
                </button>
            </div>

            <!-- Persyaratan -->
            <p class="text-[11px] text-slate-400 text-center leading-relaxed">
                Dengan mendaftar kamu menyetujui Syarat dan Kebijakan Privasi.
            </p>
        </form>

        <div class="text-center pt-2 border-t border-slate-100">
            <p class="text-xs text-slate-600">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-700">Masuk</a>
            </p>
        </div>

    </div>
</x-guest-layout>
