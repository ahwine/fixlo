<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="font-bold text-xl text-slate-900 leading-tight">
                Akun Saya
            </h1>
            <a href="{{ route('community.guides.create') }}" class="inline-flex items-center px-4 py-2 min-h-[44px] rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition-colors">
                + Tulis Panduan Komunitas
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-[#f8fafc] flex-grow min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-xl px-4 py-3 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="md:col-span-1 space-y-6">
                    <div class="bg-white overflow-hidden rounded-2xl border border-slate-200 p-6">
                        <div class="flex items-center">
                            <div class="w-14 h-14 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center text-xl font-bold uppercase flex-shrink-0">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="ml-4 min-w-0">
                                <h2 class="text-base font-bold text-slate-900 truncate">{{ Auth::user()->name }}</h2>
                                <p class="text-xs text-slate-600 truncate">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-100">
                            <a href="{{ route('profile.edit') }}" class="text-xs font-bold text-blue-700 hover:underline">
                                Ubah Profil & Kata Sandi
                            </a>
                        </div>
                    </div>

                    @if(Auth::user()->role === 'admin')
                    <div class="bg-[#0c1527] overflow-hidden rounded-2xl border border-slate-800 text-white p-6">
                        <h2 class="text-base font-bold mb-1">Akses Administrator</h2>
                        <p class="text-slate-300 text-xs mb-4">Kelola master perangkat, tinjau panduan komunitas yang menunggu persetujuan, dan atur service center.</p>
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2.5 min-h-[44px] text-xs font-bold rounded-lg text-slate-950 bg-amber-500 hover:bg-amber-400 transition-colors">
                            Buka Panel Admin
                        </a>
                    </div>
                    @endif
                </div>

                <div class="md:col-span-2 space-y-6">
                    <!-- Panduan Kontribusi Komunitas Saya -->
                    <section class="bg-white overflow-hidden rounded-2xl border border-slate-200">
                        <div class="p-6 border-b border-slate-100 flex flex-wrap justify-between items-center gap-2">
                            <h2 class="text-base font-bold text-slate-900">Panduan Kontribusi Saya ({{ $authoredGuides->count() }})</h2>
                            <a href="{{ route('community.guides.create') }}" class="text-xs font-bold text-blue-700 hover:underline">+ Tulis baru</a>
                        </div>
                        @if($authoredGuides->isNotEmpty())
                            <div class="divide-y divide-slate-100">
                                @foreach($authoredGuides as $ag)
                                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div class="space-y-1">
                                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                                <span class="font-bold text-blue-700">{{ $ag->device?->name ?? 'Gadget' }}</span>
                                                @if($ag->status === 'published')
                                                    <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-900 font-bold">Terbit</span>
                                                @elseif($ag->status === 'pending')
                                                    <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-900 font-bold">Menunggu Persetujuan Admin</span>
                                                @elseif($ag->status === 'rejected')
                                                    <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-900 font-bold">Perlu Revisi</span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-bold">{{ ucfirst($ag->status) }}</span>
                                                @endif
                                                <span class="text-slate-600">{{ $ag->steps_count }} langkah</span>
                                            </div>
                                            <a href="{{ route('repair-guides.show', $ag->slug) }}" class="block font-bold text-slate-900 hover:text-blue-600 text-sm">
                                                {{ $ag->title }}
                                            </a>
                                            @if($ag->moderation_notes)
                                                <p class="text-xs text-rose-800 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded">Catatan Admin: {{ $ag->moderation_notes }}</p>
                                            @endif
                                        </div>
                                        <a href="{{ route('community.guides.edit', $ag->id) }}" class="px-3.5 py-2 rounded-lg border border-slate-300 text-xs font-bold text-slate-800 hover:bg-slate-50 self-start sm:self-center flex-shrink-0">
                                            Edit Panduan
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-8 text-center text-slate-600 text-sm space-y-3">
                                <p>Kamu belum menulis panduan servis. Bagikan langkah perbaikanmu agar bisa membantu pemilik gadget lainnya.</p>
                                <a href="{{ route('community.guides.create') }}" class="inline-flex items-center px-4 py-2.5 min-h-[44px] rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs">
                                    Tulis Panduan Pertama
                                </a>
                            </div>
                        @endif
                    </section>

                    <!-- Panduan Favorit Tersimpan -->
                    <section class="bg-white overflow-hidden rounded-2xl border border-slate-200">
                        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                            <h2 class="text-base font-bold text-slate-900">Panduan Favorit Tersimpan ({{ $savedGuides->count() }})</h2>
                            <a href="{{ route('guides.index') }}" class="text-xs font-bold text-blue-700 hover:underline">Jelajahi Guide</a>
                        </div>
                        @if($savedGuides->isNotEmpty())
                            <div class="divide-y divide-slate-100">
                                @foreach($savedGuides as $guide)
                                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div>
                                            <span class="text-xs font-bold text-blue-700">{{ $guide->device?->name ?? 'Umum' }}</span>
                                            <a href="{{ route('repair-guides.show', $guide->slug) }}" class="block font-bold text-slate-900 hover:text-blue-600 text-sm mt-0.5">
                                                {{ $guide->title }}
                                            </a>
                                        </div>
                                        <form action="{{ route('repair-guides.save', $guide->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-8 text-center text-slate-600 text-sm">
                                Belum ada panduan servis yang kamu simpan. Buka salah satu panduan lalu klik Simpan Panduan.
                            </div>
                        @endif
                    </section>

                    <!-- Riwayat Cek Gejala & Servis -->
                    <section class="bg-white overflow-hidden rounded-2xl border border-slate-200">
                        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                            <h2 class="text-base font-bold text-slate-900">Riwayat Cek Gejala & Servis ({{ $repairHistories->count() }})</h2>
                            <a href="{{ route('troubleshoot.index') }}" class="text-xs font-bold text-blue-700 hover:underline">Cek gejala</a>
                        </div>
                        @if($repairHistories->isNotEmpty())
                            <div class="divide-y divide-slate-100">
                                @foreach($repairHistories as $history)
                                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
                                        <div>
                                            <p class="font-bold text-slate-900">
                                                {{ $history->troubleshootingResult?->name ?? $history->repairGuide?->title ?? 'Aktivitas Servis' }}
                                            </p>
                                            <p class="text-xs text-slate-600 mt-0.5">
                                                {{ $history->device?->name ?? 'Perangkat Umum' }} / {{ $history->created_at->translatedFormat('d M Y, H:i') }}
                                            </p>
                                        </div>
                                        @if($history->repairGuide)
                                            <a href="{{ route('repair-guides.show', $history->repairGuide->slug) }}" class="text-xs font-bold text-blue-700 hover:underline">Buka panduan</a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-8 text-center text-slate-600 text-sm space-y-3">
                                <p>Riwayat cek gejala dan panduan yang selesai dikerjakan akan tercatat di sini.</p>
                                <div>
                                    <a href="{{ route('troubleshoot.index') }}" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2.5 min-h-[44px] rounded-lg text-xs transition-colors">
                                        Mulai Cek Gejala
                                    </a>
                                </div>
                            </div>
                        @endif
                    </section>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
