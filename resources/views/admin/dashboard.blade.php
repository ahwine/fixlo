@extends('layouts.admin')

@section('title', 'Ringkasan Admin - Fixlo')
@section('breadcrumb', 'Ringkasan')

@section('content')
@php
    $maxCategoryDevices = max(1, (int) $categoriesBreakdown->max('devices_count'));
    $totalGuidesCount = max(1, (int) $stats['guides']);
@endphp

<!-- Judul Halaman & Pintasan Operasi Utama -->
<div class="mb-6 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-[26px] font-extrabold text-[#101a2c] tracking-tight">
            Ringkasan Data Fixlo
        </h1>
        <p class="text-sm text-[#526075] mt-0.5">
            Pantau cakupan model perangkat, antrean moderasi panduan komunitas, alur diagnosa gejala, dan jaringan pusat servis resmi.
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
        <a
            href="{{ route('admin.guides.index', ['status' => 'pending']) }}"
            class="min-h-[40px] px-4 py-2 inline-flex items-center gap-2 bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors"
        >
            <span>Tinjau Pending ({{ $stats['pending_guides'] }})</span>
        </a>
        <a
            href="{{ route('admin.devices.create') }}"
            class="min-h-[40px] px-4 py-2 inline-flex items-center gap-2 bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors"
        >
            <span>Tambah Model Perangkat</span>
        </a>
    </div>
</div>

<!-- Baris 1: 4 Kartu Metrik Utama (Gaya Referensi Material Dashboard + Siku Tajam 0px Fixlo) -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <!-- Kartu 1: Model Perangkat -->
    <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm flex flex-col justify-between">
        <div class="p-4 flex items-start justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.9px] text-[#526075]">Model Perangkat</p>
                <p class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] mt-1 leading-none">{{ $stats['devices'] }}</p>
            </div>
            <div class="w-12 h-12 bg-[#11161d] text-white grid place-items-center flex-shrink-0 rounded-none">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <rect x="6" y="3" width="12" height="18" stroke-width="1.9" />
                    <path stroke-linecap="square" stroke-width="1.9" d="M10 17.5h4" />
                </svg>
            </div>
        </div>
        <div class="px-4 py-2.5 border-t border-[#eef1f6] text-xs text-[#526075] flex items-center justify-between">
            <span><strong class="text-[#101a2c]">{{ $stats['categories'] }}</strong> kategori · <strong class="text-[#101a2c]">{{ $stats['brands'] }}</strong> merek</span>
            <a href="{{ route('admin.devices.index') }}" class="font-extrabold text-[#101a2c] hover:underline">Kelola</a>
        </div>
    </div>

    <!-- Kartu 2: Panduan Servis -->
    <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm flex flex-col justify-between">
        <div class="p-4 flex items-start justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.9px] text-[#526075]">Panduan Servis</p>
                <p class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] mt-1 leading-none">{{ $stats['guides'] }}</p>
            </div>
            <div class="w-12 h-12 bg-[#11161d] text-white grid place-items-center flex-shrink-0 rounded-none">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M5 4h14v16H5V4zm4 4h6m-6 4h6m-6 4h4" />
                </svg>
            </div>
        </div>
        <div class="px-4 py-2.5 border-t border-[#eef1f6] text-xs text-[#526075] flex items-center justify-between">
            <span><strong class="text-emerald-800">{{ $stats['published_guides'] }}</strong> terbit · <strong class="text-[#101a2c]">{{ $stats['community_guides'] }}</strong> komunitas</span>
            <a href="{{ route('admin.guides.index') }}" class="font-extrabold text-[#101a2c] hover:underline">Kelola</a>
        </div>
    </div>

    <!-- Kartu 3: Antrean Moderasi Komunitas -->
    <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm flex flex-col justify-between">
        <div class="p-4 flex items-start justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.9px] text-[#526075]">Antrean Moderasi</p>
                <p class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] mt-1 leading-none">{{ $stats['pending_guides'] }}</p>
            </div>
            <div class="w-12 h-12 {{ $stats['pending_guides'] > 0 ? 'bg-[#ffad20] text-[#11161d]' : 'bg-[#11161d] text-white' }} grid place-items-center flex-shrink-0 rounded-none">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M12 6v6l4 2M4 4h16v16H4V4z" />
                </svg>
            </div>
        </div>
        <div class="px-4 py-2.5 border-t border-[#eef1f6] text-xs text-[#526075] flex items-center justify-between">
            <span>{{ $stats['pending_guides'] > 0 ? 'Kiriman menunggu persetujuan' : 'Tidak ada antrean tertunda' }}</span>
            <a href="{{ route('admin.guides.index', ['status' => 'pending']) }}" class="font-extrabold text-[#101a2c] hover:underline">Buka</a>
        </div>
    </div>

    <!-- Kartu 4: Jaringan Servis & Diagnosa -->
    <div class="bg-white border border-[#d8dee8] rounded-none shadow-sm flex flex-col justify-between">
        <div class="p-4 flex items-start justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.9px] text-[#526075]">Service Center Resmi</p>
                <p class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] mt-1 leading-none">{{ $stats['service_centers'] }}</p>
            </div>
            <div class="w-12 h-12 bg-[#11161d] text-white grid place-items-center flex-shrink-0 rounded-none">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M12 21s-6-5.4-6-10a6 6 0 1 1 12 0c0 4.6-6 10-6 10z" />
                    <circle cx="12" cy="11" r="2" stroke-width="1.9" />
                </svg>
            </div>
        </div>
        <div class="px-4 py-2.5 border-t border-[#eef1f6] text-xs text-[#526075] flex items-center justify-between">
            <span><strong class="text-[#101a2c]">{{ $stats['flows'] }}</strong> alur gejala · <strong class="text-[#101a2c]">{{ $stats['users'] }}</strong> akun</span>
            <a href="{{ route('admin.service-centers.index') }}" class="font-extrabold text-[#101a2c] hover:underline">Kelola</a>
        </div>
    </div>
</div>

<!-- Baris 2: 3 Kartu Analitik Real-Time dari Database Fixlo -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <!-- Grafik 1: Distribusi Model per Kategori (Vertical Column Bar Chart) -->
    <section class="bg-white border border-[#d8dee8] rounded-none shadow-sm flex flex-col justify-between">
        <div class="p-5">
            <h2 class="text-[15px] font-extrabold text-[#101a2c]">Model per Kategori Perangkat</h2>
            <p class="text-xs text-[#526075] mt-0.5">Kategori mana yang memiliki cakupan model terbanyak?</p>

            @if($categoriesBreakdown->isNotEmpty())
                <div class="mt-5 pt-2 h-40 flex items-end justify-between gap-2.5 border-b border-[#e5e9f0] px-1">
                    @foreach($categoriesBreakdown as $cat)
                        @php
                            $pct = $cat->devices_count > 0
                                ? max(14, (int) round(($cat->devices_count / $maxCategoryDevices) * 100))
                                : 4;
                        @endphp
                        <div class="flex-1 flex flex-col items-center justify-end h-full min-w-0">
                            <span class="text-[11px] font-mono font-extrabold text-[#101a2c] mb-1">{{ $cat->devices_count }}</span>
                            <div
                                class="w-full max-w-[34px] rounded-none {{ $cat->devices_count === $maxCategoryDevices && $cat->devices_count > 0 ? 'bg-[#ffad20]' : 'bg-[#11161d]' }}"
                                style="height: {{ $pct }}%;"
                                title="{{ $cat->name }}: {{ $cat->devices_count }} model"
                            ></div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2 flex items-start justify-between gap-2 px-1">
                    @foreach($categoriesBreakdown as $cat)
                        <span class="flex-1 text-center text-[10.5px] font-bold text-[#3e4a5c] truncate" title="{{ $cat->name }}">
                            {{ $cat->name }}
                        </span>
                    @endforeach
                </div>
            @else
                <div class="mt-5 h-40 grid place-items-center border border-dashed border-[#cfd6e0] text-xs text-[#526075]">
                    Belum ada kategori perangkat terdaftar.
                </div>
            @endif
        </div>
        <div class="px-5 py-3 border-t border-[#eef1f6] text-xs text-[#526075] flex items-center justify-between">
            <span>Total {{ $stats['devices'] }} model aktif terpetakan</span>
            <a href="{{ route('admin.categories.index') }}" class="font-extrabold text-[#101a2c] hover:underline">Atur Kategori</a>
        </div>
    </section>

    <!-- Grafik 2: Status Publikasi Panduan Servis -->
    <section class="bg-white border border-[#d8dee8] rounded-none shadow-sm flex flex-col justify-between">
        <div class="p-5">
            <h2 class="text-[15px] font-extrabold text-[#101a2c]">Status Publikasi Panduan</h2>
            <p class="text-xs text-[#526075] mt-0.5">Perbandingan panduan tayang terhadap antrean moderasi.</p>

            <div class="mt-5 space-y-3.5">
                @foreach($guideStatusBreakdown as $row)
                    @php
                        $widthPct = $stats['guides'] > 0
                            ? (int) round(($row['count'] / $totalGuidesCount) * 100)
                            : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-bold text-[#101a2c]">{{ $row['label'] }}</span>
                            <span class="font-mono font-extrabold text-[#3e4a5c]">{{ $row['count'] }} ({{ $widthPct }}%)</span>
                        </div>
                        <div class="w-full h-2.5 bg-[#eef1f6] rounded-none overflow-hidden">
                            <div class="h-full {{ $row['bar'] }} rounded-none" style="width: {{ $row['count'] > 0 ? max(5, $widthPct) : 0 }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="px-5 py-3 border-t border-[#eef1f6] text-xs text-[#526075] flex items-center justify-between">
            <span>{{ $stats['tools'] }} perkakas · {{ $stats['parts'] }} suku cadang terdata</span>
            <a href="{{ route('admin.guides.index') }}" class="font-extrabold text-[#101a2c] hover:underline">Semua Panduan</a>
        </div>
    </section>

    <!-- Grafik 3: Komposisi Tingkat Kesulitan Prosedur -->
    <section class="bg-white border border-[#d8dee8] rounded-none shadow-sm flex flex-col justify-between">
        <div class="p-5">
            <h2 class="text-[15px] font-extrabold text-[#101a2c]">Tingkat Kesulitan Prosedur</h2>
            <p class="text-xs text-[#526075] mt-0.5">Sebaran beban teknis panduan perbaikan di katalog Fixlo.</p>

            <div class="mt-5 space-y-4">
                @foreach($guideDifficultyBreakdown as $diff)
                    @php
                        $diffPct = $stats['guides'] > 0
                            ? (int) round(($diff['count'] / $totalGuidesCount) * 100)
                            : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-bold text-[#101a2c]">{{ $diff['label'] }}</span>
                            <span class="font-mono font-extrabold text-[#3e4a5c]">{{ $diff['count'] }} prosedur ({{ $diffPct }}%)</span>
                        </div>
                        <div class="w-full h-3 bg-[#eef1f6] rounded-none overflow-hidden">
                            <div class="h-full {{ $diff['bar'] }} rounded-none" style="width: {{ $diff['count'] > 0 ? max(6, $diffPct) : 0 }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 pt-3 border-t border-[#eef1f6] flex items-center justify-between text-xs">
                <span class="text-[#526075]">Rata-rata estimasi pengerjaan</span>
                <span class="font-mono font-extrabold text-[#101a2c]">{{ $stats['avg_guide_minutes'] > 0 ? $stats['avg_guide_minutes'].' menit' : '-' }}</span>
            </div>
        </div>
        <div class="px-5 py-3 border-t border-[#eef1f6] text-xs text-[#526075] flex items-center justify-between">
            <span>{{ $stats['flows'] }} alur pemeriksaan gejala aktif</span>
            <a href="{{ route('admin.troubleshoot.index') }}" class="font-extrabold text-[#101a2c] hover:underline">Alur Diagnosa</a>
        </div>
    </section>
</div>

<!-- Antrean Moderasi Mendesak (Muncul di Atas Saat Ada Kiriman Pending) -->
@if($pendingGuides->isNotEmpty())
    <section class="bg-white border-2 border-[#ffad20] rounded-none shadow-sm mb-6">
        <div class="px-5 py-3.5 bg-[#11161d] text-white flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="px-2 py-0.5 bg-[#ffad20] text-[#11161d] text-[11px] font-extrabold uppercase tracking-wider rounded-none">
                    Butuh Tinjauan
                </span>
                <h2 class="text-sm font-extrabold">Panduan Komunitas Menunggu Persetujuan ({{ $stats['pending_guides'] }})</h2>
            </div>
            <a href="{{ route('admin.guides.index', ['status' => 'pending']) }}" class="text-xs font-extrabold text-[#ffad20] hover:underline">
                Buka seluruh antrean
            </a>
        </div>
        <div class="divide-y divide-[#e5e9f0]">
            @foreach($pendingGuides as $pg)
                <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                    <div>
                        <p class="font-extrabold text-[#101a2c]">{{ $pg->title }}</p>
                        <p class="text-xs text-[#526075] mt-0.5">
                            Model: <strong class="text-[#101a2c]">{{ $pg->device?->name ?? 'Umum' }}</strong> · Penulis: {{ $pg->author?->name ?? 'Kontributor' }} · {{ $pg->steps_count }} langkah · {{ $pg->tools_count }} alat
                        </p>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <a
                            href="{{ route('admin.guides.edit', $pg->id) }}"
                            class="min-h-[38px] px-3.5 py-1.5 inline-flex items-center border border-[#cfd6e0] hover:border-[#11161d] bg-white text-xs font-extrabold text-[#101a2c] rounded-none transition-colors"
                        >
                            Periksa
                        </a>
                        <form action="{{ route('admin.guides.approve', $pg->id) }}" method="POST">
                            @csrf
                            <button
                                type="submit"
                                class="min-h-[38px] px-3.5 py-1.5 inline-flex items-center bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-extrabold rounded-none transition-colors"
                            >
                                Setujui & Terbitkan
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif

<!-- Baris 3: Tabel Panduan Servis (8 Kolom) + Linimasa Pembaruan Katalog (4 Kolom) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <!-- Kiri: Tabel Prosedur Servis Terbaru -->
    <section class="lg:col-span-8 bg-white border border-[#d8dee8] rounded-none shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-[#e5e9f0] flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold text-[#101a2c]">Prosedur Servis Terbaru</h2>
                <p class="text-xs text-[#526075] mt-0.5">
                    <strong class="text-[#101a2c]">{{ $stats['published_guides'] }} terbit</strong> dari total {{ $stats['guides'] }} dokumentasi perbaikan.
                </p>
            </div>
            <a
                href="{{ route('admin.guides.create') }}"
                class="min-h-[38px] px-3.5 py-1.5 inline-flex items-center bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.7px] rounded-none transition-colors"
            >
                Buat Panduan
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#e5e9f0] text-sm">
                <thead class="bg-[#f8fafc]">
                    <tr>
                        <th class="px-5 py-3 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Prosedur</th>
                        <th class="px-5 py-3 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Perangkat</th>
                        <th class="px-5 py-3 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Kelengkapan</th>
                        <th class="px-5 py-3 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Status</th>
                        <th class="px-5 py-3 text-right text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef1f6]">
                    @forelse($recentGuides as $guide)
                        @php
                            $stepMeterPct = min(100, (int) round(($guide->steps_count / 6) * 100));
                        @endphp
                        <tr class="hover:bg-[#f8fafc]">
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-[#101a2c]">{{ $guide->title }}</p>
                                <p class="text-xs text-[#526075] mt-0.5">
                                    {{ $guide->author?->name ?? 'Tim Fixlo' }} · {{ $guide->is_community ? 'Komunitas' : 'Resmi' }}
                                </p>
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold text-[#3e4a5c]">
                                {{ $guide->device?->name ?? 'Umum' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="w-28">
                                    <span class="block text-xs font-mono font-bold text-[#101a2c] mb-1">
                                        {{ $guide->steps_count }} langkah
                                    </span>
                                    <div class="w-full h-1.5 bg-[#e5e9f0] rounded-none overflow-hidden">
                                        <div
                                            class="h-full rounded-none {{ $guide->steps_count >= 3 ? 'bg-emerald-700' : 'bg-[#ffad20]' }}"
                                            style="width: {{ $guide->steps_count > 0 ? max(16, $stepMeterPct) : 0 }}%;"
                                        ></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                @if($guide->status === 'published')
                                    <span class="px-2 py-0.5 text-[11px] font-extrabold uppercase bg-emerald-100 text-emerald-900 rounded-none">Terbit</span>
                                @elseif($guide->status === 'pending')
                                    <span class="px-2 py-0.5 text-[11px] font-extrabold uppercase bg-[#fff0cc] text-[#7a4b00] rounded-none">Pending</span>
                                @elseif($guide->status === 'rejected')
                                    <span class="px-2 py-0.5 text-[11px] font-extrabold uppercase bg-rose-100 text-rose-900 rounded-none">Revisi</span>
                                @else
                                    <span class="px-2 py-0.5 text-[11px] font-extrabold uppercase bg-[#eef1f6] text-[#3e4a5c] rounded-none">{{ $guide->status }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.guides.edit', $guide->id) }}" class="text-xs font-extrabold text-[#101a2c] hover:text-[#245cd7] hover:underline">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-[#526075]">
                                Belum ada panduan servis terdaftar.
                                <a href="{{ route('admin.guides.create') }}" class="font-extrabold text-[#101a2c] underline ml-1">Tambah panduan pertama</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Kanan: Linimasa Jejak Pembaruan Katalog (Gaya Referensi Orders Overview Timeline) -->
    <section class="lg:col-span-4 bg-white border border-[#d8dee8] rounded-none shadow-sm p-5 flex flex-col justify-between">
        <div>
            <h2 class="text-base font-extrabold text-[#101a2c]">Jejak Pembaruan Katalog</h2>
            <p class="text-xs text-[#526075] mt-0.5">Rekaman entitas terbaru yang masuk atau diperbarui di database.</p>

            @if($timelineEvents->isNotEmpty())
                <ol class="mt-5 relative border-l-2 border-[#dfe4ec] ml-2.5 space-y-5">
                    @foreach($timelineEvents as $ev)
                        <li class="pl-5 relative">
                            <span
                                class="absolute -left-[7px] top-1 w-3 h-3 rounded-none border-2 border-white {{ $ev['type'] === 'guide' ? 'bg-[#ffad20]' : ($ev['type'] === 'device' ? 'bg-[#11161d]' : 'bg-emerald-700') }}"
                                aria-hidden="true"
                            ></span>
                            <span class="block text-[10.5px] font-extrabold uppercase tracking-[1px] text-[#526075]">
                                {{ $ev['badge'] }}
                            </span>
                            <a href="{{ $ev['url'] }}" class="block text-sm font-bold text-[#101a2c] hover:text-[#245cd7] hover:underline mt-0.5">
                                {{ $ev['title'] }}
                            </a>
                            <p class="text-xs text-[#526075] mt-0.5">{{ $ev['meta'] }}</p>
                            @if($ev['timestamp'])
                                <time class="block text-[11px] font-mono text-[#526075] mt-1">
                                    {{ $ev['timestamp']->format('d M Y · H:i') }}
                                </time>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @else
                <div class="mt-5 p-6 border border-dashed border-[#cfd6e0] text-center text-xs text-[#526075]">
                    Belum ada aktivitas pembaruan data.
                </div>
            @endif
        </div>

        <div class="mt-6 pt-3.5 border-t border-[#eef1f6] flex items-center justify-between text-xs">
            <span class="text-[#526075]">Model terbaru: <strong class="text-[#101a2c]">{{ $recentDevices->first()?->name ?? '-' }}</strong></span>
            <a href="{{ route('admin.devices.index') }}" class="font-extrabold text-[#101a2c] hover:underline">Semua Model</a>
        </div>
    </section>
</div>
@endsection
