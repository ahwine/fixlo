@extends('layouts.admin')
@section('title', 'Perangkat - Admin Fixlo')
@section('breadcrumb', 'Perangkat')

@section('content')
<div class="mt-5 bg-white border border-[#d8dee8] rounded-none shadow-sm">
    <div class="mx-4 sm:mx-5 -mt-5 px-5 py-4 bg-[#11161d] text-white border-l-4 border-[#ffad20] shadow-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">Perangkat Gadget</h1>
            <p class="text-xs text-[#bac7da] mt-0.5">Master model perangkat resmi beserta nomor model, spesifikasi, dan skor kemudahan perbaikan.</p>
        </div>
        <a
            href="{{ route('admin.devices.create') }}"
            class="min-h-[38px] px-4 py-2 inline-flex items-center justify-center bg-[#ffad20] hover:bg-[#f2a012] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors self-start sm:self-auto"
        >
            Tambah Perangkat
        </a>
    </div>

    <div class="overflow-x-auto mt-3">
        <table class="min-w-full divide-y divide-[#e5e9f0] text-sm">
            <thead>
                <tr>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Model Perangkat</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Kategori & Merek</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Nomor Model</th>
                    <th class="px-6 py-3.5 text-left text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Status</th>
                    <th class="px-6 py-3.5 text-right text-[11px] font-extrabold text-[#526075] uppercase tracking-[1px]">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#eef1f6]">
                @forelse($items as $item)
                    @php
                        $avgScore = $item->overallRepairabilityScore();
                    @endphp
                    <tr class="hover:bg-[#f8fafc]">
                        <td class="px-6 py-4">
                            <p class="font-extrabold text-[#101a2c]">{{ $item->name }}</p>
                            <p class="text-xs font-mono text-[#526075] mt-0.5">{{ $item->slug }}{{ $item->release_year ? ' · '.$item->release_year : '' }}</p>
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-[#3e4a5c]">
                            <span class="text-[#101a2c] font-bold">{{ $item->brand?->name ?? '-' }}</span> · {{ $item->category?->name ?? '-' }}
                            @if($item->series)
                                <span class="block text-[11px] font-bold text-[#7c4a00] mt-0.5">Seri: {{ $item->series }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-[#3e4a5c]">
                            {{ $item->model_number ?: '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <span
                                tabindex="0"
                                data-tip-title="{{ $item->name }}"
                                data-tip-swatch="{{ $item->is_active ? '#047857' : '#64748b' }}"
                                data-tip-text="Panduan: {{ $item->repair_guides_count ?? 0 }} · Gejala: {{ $item->problems_count ?? 0 }}"
                                data-tip-sub="{{ $avgScore !== null ? 'Rata-rata skor servis: '.number_format($avgScore, 1).' / 10' : 'Skor kemudahan servis belum diisi' }}"
                                data-tip-pos="top"
                                class="inline-block cursor-help px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-wider rounded-none {{ $item->is_active ? 'bg-emerald-700 text-white' : 'bg-[#eef1f6] text-[#3e4a5c]' }}"
                            >
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.devices.edit', $item->id) }}" class="text-xs font-extrabold text-[#101a2c] hover:text-[#245cd7] hover:underline">
                                Kelola & Ubah
                            </a>
                            <form action="{{ route('admin.devices.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus perangkat ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-extrabold text-rose-700 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-[#526075]">
                            Belum ada data perangkat terdaftar.
                            <a href="{{ route('admin.devices.create') }}" class="font-extrabold text-[#101a2c] underline ml-1">Tambah perangkat</a>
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
