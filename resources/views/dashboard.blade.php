@extends('layouts.public')

@section('title', 'Akun Saya - Fixlo')

@section('content')
@php
    $currentUser = Auth::user();
    $isAdminUser = $currentUser->role === 'admin';
@endphp

<!-- Sub-Header Ruang Akun Tegas 0px -->
<div class="bg-[#f2f4f8] border-b border-[#d8dee8]">
    <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-10 py-6 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-[1.4px] text-[#526075]">
                Ruang Akun Fixlo
            </p>
            <h1 class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] tracking-tight mt-0.5">
                Akun Saya
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a
                href="{{ route('dashboard') }}"
                class="min-h-[40px] px-4 py-2 inline-flex items-center bg-[#11161d] text-white border border-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none"
            >
                Ringkasan Akun
            </a>
            <a
                href="{{ route('profile.edit') }}"
                class="min-h-[40px] px-4 py-2 inline-flex items-center bg-white hover:bg-[#eef1f6] text-[#101a2c] border border-[#cfd6e0] hover:border-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors"
            >
                Pengaturan Profil
            </a>
            @if($isAdminUser)
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="min-h-[40px] px-4 py-2 inline-flex items-center bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] border border-[#e0930c] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors"
                >
                    Buka Panel Admin
                </a>
            @endif
        </div>
    </div>
</div>

<!-- Konten Utama Akun Saya (Menyebar Proporsional & Sudut 0px) -->
<div class="bg-[#f2f4f8]">
    <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-10 py-8 sm:py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Kolom Kiri: Identitas Akun & Akses Cepat -->
            <aside class="lg:col-span-4 space-y-5">
                <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm">
                    <div class="p-6">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-14 h-14 bg-[#11161d] text-[#ffad20] border-l-4 border-[#ffad20] font-extrabold text-xl grid place-items-center uppercase flex-shrink-0 rounded-none"
                                aria-hidden="true"
                            >
                                {{ substr($currentUser->name, 0, 1) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <span class="inline-block px-2 py-0.5 text-[10.5px] font-extrabold uppercase tracking-[1px] rounded-none {{ $isAdminUser ? 'bg-[#11161d] text-[#ffad20]' : 'bg-[#eef1f6] text-[#3e4a5c]' }}">
                                    {{ $isAdminUser ? 'Administrator' : 'Kontributor' }}
                                </span>
                                <h2 class="text-lg font-extrabold text-[#101a2c] truncate mt-1.5">
                                    {{ $currentUser->name }}
                                </h2>
                                <p class="text-xs font-mono text-[#526075] truncate mt-0.5">
                                    {{ $currentUser->email }}
                                </p>
                            </div>
                        </div>

                        <dl class="mt-6 pt-5 border-t border-[#e5e9f0] grid grid-cols-3 divide-x divide-[#e5e9f0] text-center">
                            <div class="px-2">
                                <dt class="text-[10.5px] font-extrabold uppercase tracking-[0.8px] text-[#526075]">Kontribusi</dt>
                                <dd class="mt-1 text-lg font-mono font-extrabold text-[#101a2c]">{{ $authoredGuides->count() }}</dd>
                            </div>
                            <div class="px-2">
                                <dt class="text-[10.5px] font-extrabold uppercase tracking-[0.8px] text-[#526075]">Tersimpan</dt>
                                <dd class="mt-1 text-lg font-mono font-extrabold text-[#101a2c]">{{ $savedGuides->count() }}</dd>
                            </div>
                            <div class="px-2">
                                <dt class="text-[10.5px] font-extrabold uppercase tracking-[0.8px] text-[#526075]">Riwayat</dt>
                                <dd class="mt-1 text-lg font-mono font-extrabold text-[#101a2c]">{{ $repairHistories->count() }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="px-6 py-4 bg-[#f8fafc] border-t border-[#e5e9f0] flex flex-col gap-2.5">
                        <a
                            href="{{ route('profile.edit') }}"
                            class="w-full min-h-[40px] px-4 py-2 inline-flex items-center justify-center bg-white hover:bg-[#11161d] text-[#101a2c] hover:text-white border border-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors"
                        >
                            Ubah Profil &amp; Kata Sandi
                        </a>
                        <a
                            href="{{ route('community.guides.create') }}"
                            class="w-full min-h-[40px] px-4 py-2 inline-flex items-center justify-center bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors"
                        >
                            Tulis Panduan Komunitas
                        </a>
                    </div>
                </div>

                @if($isAdminUser)
                    <div class="bg-[#11161d] text-white border-l-4 border-[#ffad20] rounded-none p-6 shadow-sm">
                        <p class="text-[10.5px] font-extrabold uppercase tracking-[1.3px] text-[#ffad20]">
                            Otoritas Pengelola
                        </p>
                        <h2 class="text-base font-extrabold mt-1">
                            Akses Administrator
                        </h2>
                        <p class="text-xs text-[#bac7da] leading-relaxed mt-1.5 mb-5">
                            Kelola master kategori, merek, model perangkat, tinjau panduan komunitas yang menunggu persetujuan, dan atur titik service center resmi.
                        </p>
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="w-full min-h-[42px] px-4 py-2.5 inline-flex items-center justify-center bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors"
                        >
                            Buka Panel Admin
                        </a>
                    </div>
                @endif
            </aside>

            <!-- Kolom Kanan: Kontribusi, Favorit, & Riwayat Servis -->
            <div class="lg:col-span-8 space-y-6">
                <!-- 1. Panduan Kontribusi Komunitas Saya -->
                <section class="bg-white border border-[#d8dee8] rounded-none shadow-sm">
                    <div class="px-6 py-4 bg-[#f8fafc] border-b border-[#e5e9f0] flex flex-wrap justify-between items-center gap-2">
                        <h2 class="text-sm sm:text-base font-extrabold text-[#101a2c] uppercase tracking-[0.5px]">
                            Panduan Kontribusi Saya ({{ $authoredGuides->count() }})
                        </h2>
                        <a
                            href="{{ route('community.guides.create') }}"
                            class="text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c] hover:text-[#245cd7] hover:underline"
                        >
                            Tulis panduan baru
                        </a>
                    </div>

                    @if($authoredGuides->isNotEmpty())
                        <div class="divide-y divide-[#eef1f6]">
                            @foreach($authoredGuides as $ag)
                                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-[#f8fafc] transition-colors">
                                    <div class="space-y-1.5 min-w-0">
                                        <div class="flex flex-wrap items-center gap-2 text-xs">
                                            <span class="font-extrabold text-[#245cd7]">{{ $ag->device?->name ?? 'Perangkat Umum' }}</span>
                                            @if($ag->status === 'published')
                                                <span class="px-2 py-0.5 rounded-none bg-emerald-700 text-white text-[10.5px] font-extrabold uppercase tracking-wider">Terbit</span>
                                            @elseif($ag->status === 'pending')
                                                <span class="px-2 py-0.5 rounded-none bg-[#ffad20] text-[#11161d] text-[10.5px] font-extrabold uppercase tracking-wider">Menunggu Persetujuan Admin</span>
                                            @elseif($ag->status === 'rejected')
                                                <span class="px-2 py-0.5 rounded-none bg-rose-700 text-white text-[10.5px] font-extrabold uppercase tracking-wider">Perlu Revisi</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-none bg-[#eef1f6] text-[#3e4a5c] text-[10.5px] font-extrabold uppercase tracking-wider">{{ ucfirst($ag->status) }}</span>
                                            @endif
                                            <span class="font-mono text-[#526075]">{{ $ag->steps_count }} langkah</span>
                                        </div>

                                        <a href="{{ route('repair-guides.show', $ag->slug) }}" class="block font-extrabold text-[#101a2c] hover:text-[#245cd7] text-sm">
                                            {{ $ag->title }}
                                        </a>

                                        @if($ag->moderation_notes)
                                            <p class="text-xs text-rose-950 bg-rose-50 border-l-4 border-rose-700 border-y border-r border-rose-200 px-3 py-1.5 rounded-none">
                                                <strong>Catatan Admin:</strong> {{ $ag->moderation_notes }}
                                            </p>
                                        @endif
                                    </div>

                                    <a
                                        href="{{ route('community.guides.edit', $ag->id) }}"
                                        class="min-h-[38px] px-4 py-2 inline-flex items-center justify-center rounded-none border border-[#cfd6e0] hover:border-[#11161d] bg-white hover:bg-[#11161d] text-xs font-extrabold uppercase tracking-[0.7px] text-[#101a2c] hover:text-white self-start sm:self-center flex-shrink-0 transition-colors"
                                    >
                                        Edit Panduan
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-8 text-center text-[#526075] text-sm space-y-3">
                            <p>Kamu belum menulis panduan servis. Bagikan langkah perbaikanmu agar membantu pemilik perangkat lainnya.</p>
                            <a
                                href="{{ route('community.guides.create') }}"
                                class="inline-flex items-center px-5 py-2.5 min-h-[42px] rounded-none bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] font-extrabold text-xs uppercase tracking-[0.8px] transition-colors"
                            >
                                Tulis Panduan Pertama
                            </a>
                        </div>
                    @endif
                </section>

                <!-- 2. Panduan Favorit Tersimpan -->
                <section class="bg-white border border-[#d8dee8] rounded-none shadow-sm">
                    <div class="px-6 py-4 bg-[#f8fafc] border-b border-[#e5e9f0] flex flex-wrap justify-between items-center gap-2">
                        <h2 class="text-sm sm:text-base font-extrabold text-[#101a2c] uppercase tracking-[0.5px]">
                            Panduan Favorit Tersimpan ({{ $savedGuides->count() }})
                        </h2>
                        <a
                            href="{{ route('guides.index') }}"
                            class="text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c] hover:text-[#245cd7] hover:underline"
                        >
                            Katalog Panduan
                        </a>
                    </div>

                    @if($savedGuides->isNotEmpty())
                        <div class="divide-y divide-[#eef1f6]">
                            @foreach($savedGuides as $guide)
                                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-[#f8fafc] transition-colors">
                                    <div>
                                        <span class="text-xs font-extrabold text-[#245cd7]">{{ $guide->device?->name ?? 'Perangkat Umum' }}</span>
                                        <a href="{{ route('repair-guides.show', $guide->slug) }}" class="block font-extrabold text-[#101a2c] hover:text-[#245cd7] text-sm mt-0.5">
                                            {{ $guide->title }}
                                        </a>
                                    </div>
                                    <form action="{{ route('repair-guides.save', $guide->id) }}" method="POST">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="min-h-[36px] px-3 py-1.5 border border-rose-200 hover:border-rose-700 text-xs font-extrabold uppercase tracking-[0.7px] text-rose-700 hover:bg-rose-50 rounded-none transition-colors"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-8 text-center text-[#526075] text-sm space-y-3">
                            <p>Belum ada panduan servis yang kamu simpan. Buka salah satu prosedur perbaikan lalu klik tombol Simpan Panduan.</p>
                            <a
                                href="{{ route('guides.index') }}"
                                class="inline-flex items-center px-5 py-2.5 min-h-[42px] rounded-none border border-[#11161d] bg-white hover:bg-[#11161d] text-[#101a2c] hover:text-white font-extrabold text-xs uppercase tracking-[0.8px] transition-colors"
                            >
                                Telusuri Panduan Servis
                            </a>
                        </div>
                    @endif
                </section>

                <!-- 3. Riwayat Cek Gejala & Servis -->
                <section class="bg-white border border-[#d8dee8] rounded-none shadow-sm">
                    <div class="px-6 py-4 bg-[#f8fafc] border-b border-[#e5e9f0] flex flex-wrap justify-between items-center gap-2">
                        <h2 class="text-sm sm:text-base font-extrabold text-[#101a2c] uppercase tracking-[0.5px]">
                            Riwayat Cek Gejala &amp; Servis ({{ $repairHistories->count() }})
                        </h2>
                        <a
                            href="{{ route('troubleshoot.index') }}"
                            class="text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c] hover:text-[#245cd7] hover:underline"
                        >
                            Cek Gejala
                        </a>
                    </div>

                    @if($repairHistories->isNotEmpty())
                        <div class="divide-y divide-[#eef1f6]">
                            @foreach($repairHistories as $history)
                                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm hover:bg-[#f8fafc] transition-colors">
                                    <div>
                                        <p class="font-extrabold text-[#101a2c]">
                                            {{ $history->troubleshootingResult?->name ?? $history->repairGuide?->title ?? 'Aktivitas Servis' }}
                                        </p>
                                        <p class="text-xs font-mono text-[#526075] mt-0.5">
                                            {{ $history->device?->name ?? 'Perangkat Umum' }} · {{ $history->created_at->translatedFormat('d M Y, H:i') }}
                                        </p>
                                    </div>
                                    @if($history->repairGuide)
                                        <a
                                            href="{{ route('repair-guides.show', $history->repairGuide->slug) }}"
                                            class="text-xs font-extrabold uppercase tracking-[0.7px] text-[#245cd7] hover:underline"
                                        >
                                            Buka Panduan
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-8 text-center text-[#526075] text-sm space-y-3">
                            <p>Riwayat cek gejala dan prosedur perbaikan yang selesai dikerjakan akan tercatat di sini.</p>
                            <div>
                                <a
                                    href="{{ route('troubleshoot.index') }}"
                                    class="inline-flex items-center bg-[#11161d] hover:bg-[#1f2937] text-white font-extrabold px-5 py-2.5 min-h-[42px] rounded-none text-xs uppercase tracking-[0.8px] transition-colors"
                                >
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
@endsection
