@extends('layouts.admin')
@section('title', 'Service Center - Admin Fixlo')
@section('breadcrumb', 'Service Center')

@section('content')
<div class="mt-5 bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Service Center Resmi &amp; Authorized</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Titik lokasi pusat servis terverifikasi lengkap dengan koordinat peta interaktif publik.</p>
        </div>
        <a
            href="{{ route('admin.service-centers.create') }}"
            class="min-h-[38px] px-4 py-2 inline-flex items-center justify-center bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors self-start sm:self-auto"
        >
            Tambah Service Center
        </a>
    </div>

    <div class="overflow-x-auto mt-3">
        <table class="min-w-full divide-y divide-[#e5e9f0] text-sm">
            <thead>
                <tr>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Lokasi Servis</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Merek & Status</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Kota</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Koordinat</th>
                    <th class="px-6 py-3.5 text-right text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eef1f6]">
                @forelse($items as $item)
                    <tr class="hover:bg-[#f8fafc]">
                        <td class="px-6 py-4">
                            <p class="font-extrabold text-[#101a2c]">{{ $item->name }}</p>
                            <p class="text-xs text-[#526075] mt-0.5">{{ \Illuminate\Support\Str::limit($item->address, 65) }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-xs font-extrabold text-[#101a2c] mb-1">{{ $item->brand?->name ?? '-' }}</p>
                            <span
                                tabindex="0"
                                data-tip-title="{{ \Illuminate\Support\Str::limit($item->name, 30) }}"
                                data-tip-swatch="{{ $item->type === 'official' ? '#ffad20' : '#047857' }}"
                                data-tip-text="Status: {{ $item->type === 'official' ? 'Pusat Servis Resmi' : 'Mitra Authorized' }}"
                                data-tip-sub="Telepon: {{ $item->phone ?: 'Belum dicantumkan' }}"
                                data-tip-pos="top"
                                class="inline-block cursor-help px-2 py-0.5 text-[10.5px] font-extrabold uppercase tracking-wider rounded-none {{ $item->type === 'official' ? 'bg-[#11161d] text-[#ffad20]' : 'bg-[#eef1f6] text-[#3e4a5c]' }}"
                            >
                                {{ $item->type === 'official' ? 'Resmi (Official)' : 'Authorized' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs font-bold text-[#101a2c]">
                            {{ $item->city }}{{ $item->province ? ', '.$item->province : '' }}
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-[#3e4a5c]">
                            @if($item->latitude && $item->longitude)
                                <span
                                    tabindex="0"
                                    data-tip-title="Titik Peta Publik"
                                    data-tip-swatch="#047857"
                                    data-tip-text="{{ number_format((float) $item->latitude, 5) }}, {{ number_format((float) $item->longitude, 5) }}"
                                    data-tip-sub="Terpetakan aktif di halaman Service Center"
                                    data-tip-pos="top"
                                    class="inline-block cursor-help border-b border-dotted border-[#526075]"
                                >
                                    {{ number_format((float) $item->latitude, 4) }}, {{ number_format((float) $item->longitude, 4) }}
                                </span>
                            @else
                                <span class="text-[#526075]">Belum diisi</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.service-centers.edit', $item->id) }}" class="text-xs font-extrabold text-[#101a2c] hover:text-[#245cd7] hover:underline">
                                Ubah
                            </a>
                            <form action="{{ route('admin.service-centers.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus service center ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-extrabold text-rose-700 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-[#526075]">
                            Belum ada data service center terdaftar.
                            <a href="{{ route('admin.service-centers.create') }}" class="font-extrabold text-[#101a2c] underline ml-1">Tambah lokasi</a>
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
