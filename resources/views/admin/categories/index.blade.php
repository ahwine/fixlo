@extends('layouts.admin')
@section('title', 'Kategori Perangkat - Admin Fixlo')
@section('breadcrumb', 'Kategori Perangkat')

@section('content')
<div class="mt-5 bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <!-- Header Tabel Mengambang Tegas (Gaya Referensi Tables + Siku 0px Fixlo) -->
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Kategori Perangkat</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Kelompok utama perangkat keras yang ditampilkan pada katalog dan mega-menu publik.</p>
        </div>
        <a
            href="{{ route('admin.categories.create') }}"
            class="min-h-[38px] px-4 py-2 inline-flex items-center justify-center bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors self-start sm:self-auto"
        >
            Tambah Kategori
        </a>
    </div>

    <div class="overflow-x-auto mt-3">
        <table class="min-w-full divide-y divide-[#e5e9f0] text-sm">
            <thead>
                <tr>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Nama Kategori</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Slug URL</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Cakupan Model</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Status</th>
                    <th class="px-6 py-3.5 text-right text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eef1f6]">
                @php
                    $maxCategoryDevicesOnPage = max(1, (int) $items->max('devices_count'));
                @endphp
                @forelse($items as $item)
                    @php
                        $covPct = $item->devices_count > 0
                            ? max(16, (int) round(($item->devices_count / $maxCategoryDevicesOnPage) * 100))
                            : 0;
                    @endphp
                    <tr class="hover:bg-[#f8fafc]">
                        <td class="px-6 py-4">
                            <p class="font-extrabold text-[#101a2c]">{{ $item->name }}</p>
                            @if($item->description)
                                <p class="text-xs text-[#526075] mt-0.5">{{ \Illuminate\Support\Str::limit($item->description, 70) }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-[#3e4a5c]">{{ $item->slug }}</td>
                        <td class="px-6 py-4">
                            <div
                                tabindex="0"
                                data-tip-title="{{ $item->name }}"
                                data-tip-swatch="{{ $item->devices_count > 0 ? '#047857' : '#64748b' }}"
                                data-tip-text="Cakupan: {{ $item->devices_count }} perangkat"
                                data-tip-sub="Status katalog: {{ $item->is_active ? 'Aktif di mega-menu' : 'Nonaktif' }}"
                                data-tip-pos="top"
                                class="w-28 cursor-help py-0.5"
                            >
                                <span class="block text-xs font-bold text-[#101a2c] mb-1">{{ $item->devices_count }} perangkat</span>
                                <div class="w-full h-1.5 bg-[#e5e9f0] rounded-none overflow-hidden">
                                    <div class="h-full rounded-none bg-emerald-700" style="width: {{ $covPct }}%;"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-wider rounded-none {{ $item->is_active ? 'bg-emerald-700 text-white' : 'bg-[#eef1f6] text-[#3e4a5c]' }}">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.categories.edit', $item->id) }}" class="text-xs font-extrabold text-[#101a2c] hover:text-[#245cd7] hover:underline">
                                Ubah
                            </a>
                            <form action="{{ route('admin.categories.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus kategori ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-extrabold text-rose-700 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-[#526075]">
                            Belum ada kategori perangkat terdaftar.
                            <a href="{{ route('admin.categories.create') }}" class="font-extrabold text-[#101a2c] underline ml-1">Tambah kategori</a>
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
