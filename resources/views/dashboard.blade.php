<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-900 leading-tight">
            Akun Saya
        </h2>
    </x-slot>

    <div class="py-10 bg-[#f8fafc] flex-grow min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-1 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xl font-bold uppercase">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-base font-bold text-slate-900">{{ Auth::user()->name }}</h3>
                                    <p class="text-xs text-slate-500">{{ Auth::user()->email }}</p>
                                </div>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100">
                                <a href="{{ route('profile.edit') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors">
                                    Ubah Profil & Sandi &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    @if(Auth::user()->role === 'admin')
                    <div class="bg-[#0c1527] overflow-hidden shadow-sm rounded-2xl border border-slate-800 text-white">
                        <div class="p-6">
                            <h3 class="text-base font-bold mb-1">Akses Administrator</h3>
                            <p class="text-slate-400 text-xs mb-4">Kamu memiliki hak akses untuk mengelola master data Fixlo.</p>
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 text-xs font-bold rounded-lg text-slate-950 bg-amber-500 hover:bg-amber-600 transition-colors">
                                Buka Panel Admin &rarr;
                            </a>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200">
                        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                            <h3 class="text-base font-bold text-slate-900">Panduan Favorit Tersimpan</h3>
                            <a href="/repair-guides" class="text-xs font-bold text-blue-600 hover:text-blue-800">Jelajahi panduan &rarr;</a>
                        </div>
                        <div class="p-8 text-center text-slate-400 text-sm">
                            Belum ada panduan servis yang kamu simpan.
                        </div>
                    </div>
                    
                    <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200">
                        <div class="p-6 border-b border-slate-100">
                            <h3 class="text-base font-bold text-slate-900">Riwayat Diagnosa Terakhir</h3>
                        </div>
                        <div class="p-8 text-center text-slate-400 text-sm space-y-3">
                            <p>Riwayat sesi tanya-jawab diagnosa kamu akan tercatat di sini.</p>
                            <div>
                                <a href="/troubleshoot" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-lg text-xs transition-colors">
                                    Mulai Diagnosa Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
