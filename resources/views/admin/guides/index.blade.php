@extends('layouts.admin')
@section('title', 'Panduan Servis &amp; Moderasi - Admin Fixlo')
@section('breadcrumb', 'Panduan Servis')

@section('content')
<!-- Baris Filter Status Tegas 0px -->
<div class="flex flex-wrap items-center gap-2 mb-8 text-xs font-extrabold">
    <a
        href="{{ route('admin.guides.index') }}"
        class="min-h-[38px] px-3.5 py-2 inline-flex items-center border rounded-none transition-colors {{ !$statusFilter ? 'bg-[#11161d] text-white border-[#11161d]' : 'bg-white text-[#3e4a5c] border-[#cfd6e0] hover:border-[#11161d] hover:text-[#101a2c]' }}"
    >
        Semua Status
    </a>
    <a
        href="{{ route('admin.guides.index', ['status' => 'pending']) }}"
        data-tip-title="Antrean Moderasi"
        data-tip-swatch="{{ $pendingCount > 0 ? '#ffad20' : '#047857' }}"
        data-tip-text="Pending: {{ $pendingCount }} kiriman komunitas"
        data-tip-pos="top"
        class="min-h-[38px] px-3.5 py-2 inline-flex items-center gap-1.5 border rounded-none transition-colors {{ $statusFilter === 'pending' ? 'bg-[#ffad20] text-[#11161d] border-[#e0930c]' : 'bg-white text-[#3e4a5c] border-[#cfd6e0] hover:border-[#11161d] hover:text-[#101a2c]' }}"
    >
        <span>Menunggu Persetujuan</span>
        <span class="px-1.5 py-0.5 font-mono text-[11px] {{ $statusFilter === 'pending' ? 'bg-[#11161d] text-white' : 'bg-[#f2f4f8] text-[#101a2c]' }}">{{ $pendingCount }}</span>
    </a>
    <a
        href="{{ route('admin.guides.index', ['status' => 'published']) }}"
        class="min-h-[38px] px-3.5 py-2 inline-flex items-center border rounded-none transition-colors {{ $statusFilter === 'published' ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-white text-[#3e4a5c] border-[#cfd6e0] hover:border-[#11161d] hover:text-[#101a2c]' }}"
    >
        Terbit
    </a>
    <a
        href="{{ route('admin.guides.index', ['status' => 'rejected']) }}"
        class="min-h-[38px] px-3.5 py-2 inline-flex items-center border rounded-none transition-colors {{ $statusFilter === 'rejected' ? 'bg-rose-700 text-white border-rose-700' : 'bg-white text-[#3e4a5c] border-[#cfd6e0] hover:border-[#11161d] hover:text-[#101a2c]' }}"
    >
        Perlu Revisi
    </a>
    <a
        href="{{ route('admin.guides.index', ['status' => 'draft']) }}"
        class="min-h-[38px] px-3.5 py-2 inline-flex items-center border rounded-none transition-colors {{ $statusFilter === 'draft' ? 'bg-[#3e4a5c] text-white border-[#3e4a5c]' : 'bg-white text-[#3e4a5c] border-[#cfd6e0] hover:border-[#11161d] hover:text-[#101a2c]' }}"
    >
        Draf
    </a>
</div>

<div class="bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Panduan Servis & Moderasi Komunitas</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Kelola dokumentasi perbaikan resmi dan tinjau kiriman komunitas sebelum tayang ke publik.</p>
        </div>
        <a
            href="{{ route('admin.guides.create') }}"
            class="min-h-[38px] px-4 py-2 inline-flex items-center justify-center bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors self-start sm:self-auto"
        >
            Tambah Panduan Resmi
        </a>
    </div>

    <div class="overflow-x-auto mt-3">
        <table class="min-w-full divide-y divide-[#e5e9f0] text-sm">
            <thead>
                <tr>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Judul & Penulis</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Perangkat</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Langkah</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Status</th>
                    <th class="px-6 py-3.5 text-right text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eef1f6]">
                @forelse($items as $item)
                    @php
                        $stepPct = min(100, (int) round(($item->steps_count / 6) * 100));
                        $stepHex = $item->steps_count >= 3 ? '#047857' : '#ffad20';
                        $statusMeta = match ($item->status) {
                            'published' => ['Terbit', 'bg-emerald-700 text-white', '#047857'],
                            'pending' => ['Pending', 'bg-[#ffad20] text-[#11161d]', '#ffad20'],
                            'rejected' => ['Revisi', 'bg-rose-700 text-white', '#be123c'],
                            default => [ucfirst($item->status), 'bg-[#eef1f6] text-[#3e4a5c]', '#64748b'],
                        };
                    @endphp
                    <tr class="hover:bg-[#f8fafc]">
                        <td class="px-6 py-4">
                            <p class="font-extrabold text-[#101a2c]">{{ $item->title }}</p>
                            <div class="flex flex-wrap items-center gap-2 text-xs text-[#526075] mt-1">
                                <span>{{ $item->author?->name ?? 'Tim Fixlo' }}</span>
                                @if($item->is_community)
                                    <span class="px-2 py-0.5 bg-[#11161d] text-[#ffad20] text-[10.5px] font-extrabold uppercase tracking-wider rounded-none">
                                        Kontribusi Komunitas
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs font-bold text-[#101a2c]">
                            {{ $item->device?->name ?? 'Umum' }}
                        </td>
                        <td class="px-6 py-4">
                            <div
                                tabindex="0"
                                data-tip-title="{{ \Illuminate\Support\Str::limit($item->title, 32) }}"
                                data-tip-swatch="{{ $stepHex }}"
                                data-tip-text="Langkah: {{ $item->steps_count }} tahap"
                                data-tip-sub="Perkakas: {{ $item->tools_count ?? 0 }} · Suku cadang: {{ $item->parts_count ?? 0 }}{{ $item->estimated_minutes ? ' · '.$item->estimated_minutes.' mnt' : '' }}"
                                data-tip-pos="top"
                                class="w-28 cursor-help py-0.5"
                            >
                                <span class="block font-mono text-xs font-bold text-[#101a2c] mb-1">{{ $item->steps_count }} langkah</span>
                                <div class="w-full h-1.5 bg-[#e5e9f0] rounded-none overflow-hidden">
                                    <div class="h-full rounded-none {{ $item->steps_count >= 3 ? 'bg-emerald-700' : 'bg-[#ffad20]' }}" style="width: {{ $item->steps_count > 0 ? max(16, $stepPct) : 0 }}%;"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                tabindex="0"
                                data-tip-title="Status Moderasi"
                                data-tip-swatch="{{ $statusMeta[2] }}"
                                data-tip-text="Status: {{ $statusMeta[0] }}"
                                data-tip-sub="Kesulitan: {{ $item->difficulty }} · Risiko: {{ $item->risk_level }}"
                                data-tip-pos="top"
                                class="inline-block cursor-help px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-wider rounded-none {{ $statusMeta[1] }}"
                            >
                                {{ $statusMeta[0] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap space-x-2.5">
                            @if($item->status === 'pending' || $item->status === 'rejected')
                                <form action="{{ route('admin.guides.approve', $item->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-extrabold rounded-none transition-colors">
                                        Setujui
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('admin.guides.edit', $item->id) }}" class="text-xs font-extrabold text-[#101a2c] hover:text-[#245cd7] hover:underline">
                                Kelola
                            </a>
                            <form action="{{ route('admin.guides.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus panduan ini beserta langkah-langkahnya?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-extrabold text-rose-700 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-[#526075]">
                            Tidak ada panduan servis pada filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($items->hasPages())
        <div class="px-6 py-4 border-t border-[#e5e9f0]">{{ $items->links() }}</div>
    @endif
</div>
@endsection
